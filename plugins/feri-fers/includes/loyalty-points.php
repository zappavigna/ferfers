<?php
/**
 * Sistema Punti Fedeltà per Feri Fers
 * File: includes/loyalty-points.php
 */

// Crea la tabella per i punti fedeltà
function feri_fers_create_points_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feri_fers_loyalty_points';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        user_id bigint(20) NOT NULL,
        points int(11) NOT NULL DEFAULT 0,
        type varchar(50) NOT NULL,
        description text,
        order_id bigint(20) DEFAULT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY user_id (user_id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'feri_fers_create_points_table');

// Aggiungi punti per ogni ordine completato
function feri_fers_add_points_on_order_complete($order_id) {
    $order = wc_get_order($order_id);
    $user_id = $order->get_user_id();
    
    if (!$user_id) return;
    
    // Calcola punti: 1 punto per ogni euro speso
    $total = $order->get_total();
    $points = floor($total);
    
    // Bonus per livelli VIP
    $user_level = feri_fers_get_user_level($user_id);
    $bonus_multiplier = [
        'bronze' => 1,
        'silver' => 1.2,
        'gold' => 1.5,
        'platinum' => 2
    ];
    
    $points = floor($points * $bonus_multiplier[$user_level]);
    
    // Aggiungi i punti
    feri_fers_add_points($user_id, $points, 'purchase', 'Acquisto ordine #' . $order_id, $order_id);
    
    // Invia notifica email
    feri_fers_send_points_notification($user_id, $points, $order_id);
}
add_action('woocommerce_order_status_completed', 'feri_fers_add_points_on_order_complete');

// Funzione per aggiungere punti
function feri_fers_add_points($user_id, $points, $type, $description = '', $order_id = null) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feri_fers_loyalty_points';
    
    $wpdb->insert(
        $table_name,
        [
            'user_id' => $user_id,
            'points' => $points,
            'type' => $type,
            'description' => $description,
            'order_id' => $order_id
        ]
    );
    
    // Aggiorna il totale punti dell'utente
    $total_points = feri_fers_get_user_points($user_id);
    update_user_meta($user_id, 'feri_fers_loyalty_points', $total_points);
    
    // Controlla se l'utente ha raggiunto un nuovo livello
    feri_fers_check_user_level($user_id);
}

// Ottieni punti totali dell'utente
function feri_fers_get_user_points($user_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feri_fers_loyalty_points';
    
    $total = $wpdb->get_var($wpdb->prepare(
        "SELECT SUM(points) FROM $table_name WHERE user_id = %d",
        $user_id
    ));
    
    return $total ? $total : 0;
}

// Determina il livello dell'utente
function feri_fers_get_user_level($user_id) {
    $total_spent = feri_fers_get_user_total_spent($user_id);
    
    if ($total_spent >= 5000) return 'platinum';
    if ($total_spent >= 2000) return 'gold';
    if ($total_spent >= 500) return 'silver';
    return 'bronze';
}

// Ottieni totale speso dall'utente
function feri_fers_get_user_total_spent($user_id) {
    $customer = new WC_Customer($user_id);
    return $customer->get_total_spent();
}

// Converti punti in sconto
function feri_fers_convert_points_to_discount() {
    if (!is_user_logged_in()) return;
    
    if (isset($_POST['convert_points']) && isset($_POST['points_to_convert'])) {
        $user_id = get_current_user_id();
        $points_to_convert = intval($_POST['points_to_convert']);
        $user_points = feri_fers_get_user_points($user_id);
        
        // Verifica che l'utente abbia abbastanza punti
        if ($points_to_convert > $user_points || $points_to_convert < 100) {
            wc_add_notice('Punti insufficienti o importo non valido.', 'error');
            return;
        }
        
        // Calcola lo sconto: 100 punti = 5€
        $discount_amount = floor($points_to_convert / 100) * 5;
        
        // Crea un codice coupon
        $coupon_code = 'POINTS' . strtoupper(wp_generate_password(6, false)) . $user_id;
        
        $coupon = array(
            'post_title' => $coupon_code,
            'post_content' => '',
            'post_status' => 'publish',
            'post_author' => 1,
            'post_type' => 'shop_coupon'
        );
        
        $new_coupon_id = wp_insert_post($coupon);
        
        // Imposta i metadati del coupon
        update_post_meta($new_coupon_id, 'discount_type', 'fixed_cart');
        update_post_meta($new_coupon_id, 'coupon_amount', $discount_amount);
        update_post_meta($new_coupon_id, 'individual_use', 'yes');
        update_post_meta($new_coupon_id, 'usage_limit', 1);
        update_post_meta($new_coupon_id, 'customer_email', array(wp_get_current_user()->user_email));
        
        // Sottrai i punti
        feri_fers_add_points($user_id, -$points_to_convert, 'redemption', 'Conversione in buono sconto ' . $coupon_code);
        
        // Applica automaticamente al carrello
        WC()->cart->add_discount($coupon_code);
        
        wc_add_notice('Punti convertiti con successo! Sconto di €' . $discount_amount . ' applicato al carrello.', 'success');
    }
}
add_action('init', 'feri_fers_convert_points_to_discount');

// Widget punti per la dashboard account
function feri_fers_loyalty_points_dashboard() {
    if (!is_user_logged_in()) return;
    
    $user_id = get_current_user_id();
    $points = feri_fers_get_user_points($user_id);
    $level = feri_fers_get_user_level($user_id);
    $level_names = [
        'bronze' => '🥉 Bronze',
        'silver' => '🥈 Silver',
        'gold' => '🥇 Gold',
        'platinum' => '💎 Platinum'
    ];
    
    $next_level_threshold = [
        'bronze' => 500,
        'silver' => 2000,
        'gold' => 5000,
        'platinum' => null
    ];
    
    $total_spent = feri_fers_get_user_total_spent($user_id);
    $next_threshold = $next_level_threshold[$level];
    $progress_percentage = $next_threshold ? min(100, ($total_spent / $next_threshold) * 100) : 100;
    
    ?>
    <div class="feri-loyalty-widget">
        <div class="loyalty-header">
            <h3><i class="fas fa-gem"></i> Il Tuo Programma Fedeltà</h3>
            <span class="loyalty-level"><?php echo $level_names[$level]; ?></span>
        </div>
        
        <div class="loyalty-points">
            <div class="points-display">
                <span class="points-number"><?php echo number_format($points); ?></span>
                <span class="points-label">Punti Disponibili</span>
            </div>
        </div>
        
        <?php if ($next_threshold): ?>
        <div class="level-progress">
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo $progress_percentage; ?>%"></div>
            </div>
            <p class="progress-text">
                €<?php echo number_format($total_spent, 2); ?> / €<?php echo number_format($next_threshold, 2); ?> 
                per raggiungere il prossimo livello
            </p>
        </div>
        <?php endif; ?>
        
        <div class="points-actions">
            <button class="btn-convert-points" data-bs-toggle="modal" data-bs-target="#convertPointsModal">
                <i class="fas fa-exchange-alt"></i> Converti Punti in Sconto
            </button>
            <a href="<?php echo wc_get_account_endpoint_url('loyalty-history'); ?>" class="btn-view-history">
                <i class="fas fa-history"></i> Storico Punti
            </a>
        </div>
        
        <div class="loyalty-benefits">
            <h4>I tuoi vantaggi <?php echo $level_names[$level]; ?>:</h4>
            <ul>
                <?php
                $benefits = [
                    'bronze' => [
                        '1 punto per ogni € speso',
                        'Accesso alle vendite private',
                        'Newsletter esclusiva'
                    ],
                    'silver' => [
                        '1.2 punti per ogni € speso',
                        'Spedizione gratuita sopra i 50€',
                        'Anteprima nuove collezioni',
                        'Sconto compleanno 20%'
                    ],
                    'gold' => [
                        '1.5 punti per ogni € speso',
                        'Spedizione sempre gratuita',
                        'Personal shopper dedicato',
                        'Eventi VIP in negozio',
                        'Sconto compleanno 25%'
                    ],
                    'platinum' => [
                        '2 punti per ogni € speso',
                        'Servizio di consegna premium',
                        'Accesso collezioni limitate',
                        'Gioielli personalizzati',
                        'Sconto compleanno 30%',
                        'Regalo anniversario'
                    ]
                ];
                
                foreach ($benefits[$level] as $benefit):
                ?>
                    <li><i class="fas fa-check"></i> <?php echo $benefit; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    
    <!-- Modal Conversione Punti -->
    <div class="modal fade" id="convertPointsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Converti i tuoi Punti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Hai <strong><?php echo number_format($points); ?> punti</strong> disponibili.</p>
                    <p>Conversione: <strong>100 punti = €5 di sconto</strong></p>
                    
                    <form method="post" action="">
                        <div class="points-converter">
                            <label for="points_to_convert">Punti da convertire:</label>
                            <select name="points_to_convert" id="points_to_convert" class="form-select">
                                <?php
                                for ($i = 100; $i <= $points; $i += 100) {
                                    $discount = ($i / 100) * 5;
                                    echo "<option value='$i'>$i punti = €$discount di sconto</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                            <button type="submit" name="convert_points" class="btn btn-primary">
                                <i class="fas fa-check"></i> Converti Punti
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    .feri-loyalty-widget {
        background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
        border: 2px solid var(--feri-gold-light);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .loyalty-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    
    .loyalty-header h3 {
        color: var(--feri-primary);
        font-family: var(--feri-font-luxury);
        margin: 0;
    }
    
    .loyalty-level {
        background: linear-gradient(135deg, var(--feri-gold) 0%, var(--feri-gold-dark) 100%);
        color: white;
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 14px;
    }
    
    .loyalty-points {
        text-align: center;
        margin: 30px 0;
    }
    
    .points-display {
        display: inline-block;
        padding: 25px 40px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .points-number {
        display: block;
        font-size: 48px;
        font-weight: 700;
        color: var(--feri-primary);
        font-family: var(--feri-font-luxury);
    }
    
    .points-label {
        display: block;
        font-size: 14px;
        color: var(--feri-gray);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 5px;
    }
    
    .level-progress {
        margin: 30px 0;
    }
    
    .progress-bar {
        height: 10px;
        background: #e0e0e0;
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--feri-gold) 0%, var(--feri-primary) 100%);
        transition: width 0.5s ease;
    }
    
    .progress-text {
        font-size: 14px;
        color: var(--feri-gray);
        text-align: center;
    }
    
    .points-actions {
        display: flex;
        gap: 15px;
        margin: 25px 0;
    }
    
    .btn-convert-points, .btn-view-history {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .btn-convert-points {
        background: linear-gradient(135deg, var(--feri-primary) 0%, var(--feri-primary-dark) 100%);
        color: white;
    }
    
    .btn-view-history {
        background: white;
        color: var(--feri-primary);
        border: 2px solid var(--feri-primary);
    }
    
    .btn-convert-points:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(173, 23, 54, 0.3);
    }
    
    .btn-view-history:hover {
        background: var(--feri-primary);
        color: white;
    }
    
    .loyalty-benefits {
        background: white;
        padding: 20px;
        border-radius: 15px;
        margin-top: 25px;
    }
    
    .loyalty-benefits h4 {
        color: var(--feri-primary);
        font-size: 18px;
        margin-bottom: 15px;
        font-family: var(--feri-font-luxury);
    }
    
    .loyalty-benefits ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .loyalty-benefits li {
        padding: 8px 0;
        color: var(--feri-dark);
    }
    
    .loyalty-benefits li i {
        color: var(--feri-gold);
        margin-right: 10px;
    }
    
    .points-converter {
        margin: 20px 0;
    }
    
    .points-converter label {
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
        color: var(--feri-dark);
    }
    </style>
    <?php
}

// Aggiungi il widget alla dashboard WooCommerce
add_action('woocommerce_account_dashboard', 'feri_fers_loyalty_points_dashboard', 5);

// Crea endpoint per lo storico punti
function feri_fers_add_loyalty_endpoints() {
    add_rewrite_endpoint('loyalty-history', EP_ROOT | EP_PAGES);
}
add_action('init', 'feri_fers_add_loyalty_endpoints');

// Aggiungi voce menu nell'account
function feri_fers_loyalty_menu_items($items) {
    $items['loyalty-history'] = 'Storico Punti';
    return $items;
}
add_filter('woocommerce_account_menu_items', 'feri_fers_loyalty_menu_items');

// Contenuto pagina storico punti
function feri_fers_loyalty_history_content() {
    $user_id = get_current_user_id();
    global $wpdb;
    $table_name = $wpdb->prefix . 'feri_fers_loyalty_points';
    
    $history = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $table_name WHERE user_id = %d ORDER BY created_at DESC LIMIT 50",
        $user_id
    ));
    
    ?>
    <div class="loyalty-history">
        <h2><i class="fas fa-history"></i> Storico Punti Fedeltà</h2>
        
        <div class="current-balance">
            <span>Saldo attuale:</span>
            <strong><?php echo number_format(feri_fers_get_user_points($user_id)); ?> punti</strong>
        </div>
        
        <table class="shop_table shop_table_responsive">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Tipo</th>
                    <th>Descrizione</th>
                    <th>Punti</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $entry): ?>
                <tr>
                    <td><?php echo date_i18n('d/m/Y H:i', strtotime($entry->created_at)); ?></td>
                    <td>
                        <?php
                        $type_labels = [
                            'purchase' => '<span class="badge-purchase">Acquisto</span>',
                            'redemption' => '<span class="badge-redemption">Riscatto</span>',
                            'bonus' => '<span class="badge-bonus">Bonus</span>',
                            'birthday' => '<span class="badge-birthday">Compleanno</span>',
                            'referral' => '<span class="badge-referral">Referral</span>'
                        ];
                        echo $type_labels[$entry->type] ?? $entry->type;
                        ?>
                    </td>
                    <td><?php echo esc_html($entry->description); ?></td>
                    <td class="<?php echo $entry->points > 0 ? 'points-positive' : 'points-negative'; ?>">
                        <?php echo $entry->points > 0 ? '+' : ''; ?><?php echo number_format($entry->points); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <style>
    .loyalty-history {
        padding: 20px 0;
    }
    
    .loyalty-history h2 {
        color: var(--feri-primary);
        font-family: var(--feri-font-luxury);
        margin-bottom: 30px;
    }
    
    .current-balance {
        background: linear-gradient(135deg, var(--feri-gold-light) 0%, var(--feri-pearl) 100%);
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        text-align: center;
        font-size: 18px;
    }
    
    .current-balance strong {
        color: var(--feri-primary);
        font-size: 24px;
        margin-left: 10px;
    }
    
    .badge-purchase, .badge-redemption, .badge-bonus, .badge-birthday, .badge-referral {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .badge-purchase { background: #4CAF50; color: white; }
    .badge-redemption { background: #FF5722; color: white; }
    .badge-bonus { background: var(--feri-gold); color: white; }
    .badge-birthday { background: #E91E63; color: white; }
    .badge-referral { background: #2196F3; color: white; }
    
    .points-positive { color: #4CAF50; font-weight: 600; }
    .points-negative { color: #FF5722; font-weight: 600; }
    </style>
    <?php
}
add_action('woocommerce_account_loyalty-history_endpoint', 'feri_fers_loyalty_history_content');

// Notifica email per punti guadagnati
function feri_fers_send_points_notification($user_id, $points, $order_id) {
    $user = get_user_by('id', $user_id);
    $total_points = feri_fers_get_user_points($user_id);
    
    $subject = 'Hai guadagnato ' . $points . ' punti fedeltà!';
    
    $message = '
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <div style="background: linear-gradient(135deg, #AD1736 0%, #8a122b 100%); padding: 30px; text-align: center;">
            <h1 style="color: white; margin: 0;">💎 Punti Fedeltà Guadagnati!</h1>
        </div>
        <div style="padding: 30px; background: #f8f9fa;">
            <p style="font-size: 18px;">Ciao ' . $user->display_name . ',</p>
            <p>Grazie per il tuo acquisto! Hai guadagnato:</p>
            <div style="background: white; padding: 20px; border-radius: 10px; text-align: center; margin: 20px 0;">
                <span style="font-size: 48px; color: #AD1736; font-weight: bold;">+' . $points . '</span>
                <span style="display: block; color: #666; margin-top: 10px;">PUNTI FEDELTÀ</span>
            </div>
            <p><strong>Saldo totale:</strong> ' . number_format($total_points) . ' punti</p>
            <p>Ricorda che puoi convertire i tuoi punti in buoni sconto dal tuo account!</p>
            <div style="text-align: center; margin-top: 30px;">
                <a href="' . wc_get_account_endpoint_url('dashboard') . '" style="background: #AD1736; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">Vai al tuo Account</a>
            </div>
        </div>
    </div>
    ';
    
    $headers = array('Content-Type: text/html; charset=UTF-8');
    wp_mail($user->user_email, $subject, $message, $headers);
}

// Aggiungi punti bonus per il compleanno
function feri_fers_birthday_bonus_points($user_id) {
    $birthday = get_user_meta($user_id, 'billing_birth_date', true);
    
    if ($birthday && date('m-d') === date('m-d', strtotime($birthday))) {
        $last_birthday_bonus = get_user_meta($user_id, 'feri_fers_last_birthday_bonus_year', true);
        
        if ($last_birthday_bonus != date('Y')) {
            $bonus_points = 100; // Punti bonus compleanno
            feri_fers_add_points($user_id, $bonus_points, 'birthday', 'Bonus compleanno 🎂');
            update_user_meta($user_id, 'feri_fers_last_birthday_bonus_year', date('Y'));
        }
    }
}
// Hook questa funzione al daily check dei compleanni già esistente