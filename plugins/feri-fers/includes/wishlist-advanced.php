<?php
/**
 * Sistema Wishlist Avanzata per Feri Fers
 * File: includes/wishlist-advanced.php
 */

// Crea tabella per le wishlist
function feri_fers_create_wishlist_tables() {
    global $wpdb;
    
    $charset_collate = $wpdb->get_charset_collate();
    
    // Tabella per le wishlist
    $table_wishlists = $wpdb->prefix . 'feri_fers_wishlists';
    $sql_wishlists = "CREATE TABLE $table_wishlists (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        user_id bigint(20) NOT NULL,
        name varchar(255) NOT NULL,
        slug varchar(255) NOT NULL,
        type varchar(50) DEFAULT 'personal',
        privacy varchar(20) DEFAULT 'private',
        token varchar(64) UNIQUE,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY user_id (user_id),
        KEY slug (slug)
    ) $charset_collate;";
    
    // Tabella per gli items nelle wishlist
    $table_items = $wpdb->prefix . 'feri_fers_wishlist_items';
    $sql_items = "CREATE TABLE $table_items (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        wishlist_id bigint(20) NOT NULL,
        product_id bigint(20) NOT NULL,
        variation_id bigint(20) DEFAULT 0,
        quantity int(11) DEFAULT 1,
        priority int(11) DEFAULT 0,
        notes text,
        added_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY wishlist_id (wishlist_id),
        KEY product_id (product_id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql_wishlists);
    dbDelta($sql_items);
}
register_activation_hook(__FILE__, 'feri_fers_create_wishlist_tables');

// Classe per gestire le wishlist
class Feri_Fers_Wishlist {
    
    // Crea una nuova wishlist
    public static function create_wishlist($user_id, $name, $type = 'personal', $privacy = 'private') {
        global $wpdb;
        $table_name = $wpdb->prefix . 'feri_fers_wishlists';
        
        $slug = sanitize_title($name) . '-' . uniqid();
        $token = wp_generate_password(32, false);
        
        $wpdb->insert(
            $table_name,
            [
                'user_id' => $user_id,
                'name' => $name,
                'slug' => $slug,
                'type' => $type,
                'privacy' => $privacy,
                'token' => $token
            ]
        );
        
        return $wpdb->insert_id;
    }
    
    // Aggiungi prodotto alla wishlist
    public static function add_item($wishlist_id, $product_id, $variation_id = 0, $notes = '') {
        global $wpdb;
        $table_name = $wpdb->prefix . 'feri_fers_wishlist_items';
        
        // Controlla se il prodotto è già nella wishlist
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM $table_name WHERE wishlist_id = %d AND product_id = %d AND variation_id = %d",
            $wishlist_id, $product_id, $variation_id
        ));
        
        if ($exists) {
            return false;
        }
        
        $wpdb->insert(
            $table_name,
            [
                'wishlist_id' => $wishlist_id,
                'product_id' => $product_id,
                'variation_id' => $variation_id,
                'notes' => $notes
            ]
        );
        
        // Invia notifica se il prodotto va in sconto
        self::setup_price_alert($wishlist_id, $product_id);
        
        return true;
    }
    
    // Ottieni wishlist dell'utente
    public static function get_user_wishlists($user_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'feri_fers_wishlists';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE user_id = %d ORDER BY created_at DESC",
            $user_id
        ));
    }
    
    // Ottieni items di una wishlist
    public static function get_wishlist_items($wishlist_id) {
        global $wpdb;
        $table_items = $wpdb->prefix . 'feri_fers_wishlist_items';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT wi.*, p.post_title as product_name 
             FROM $table_items wi 
             JOIN {$wpdb->posts} p ON wi.product_id = p.ID 
             WHERE wi.wishlist_id = %d 
             ORDER BY wi.priority DESC, wi.added_at DESC",
            $wishlist_id
        ));
    }
}

// Aggiungi bottone wishlist ai prodotti
function feri_fers_add_wishlist_button() {
    global $product;
    $user_id = get_current_user_id();
    
    if (!$user_id) {
        echo '<a href="' . wp_login_url(get_permalink()) . '" class="feri-wishlist-btn login-required">
                <i class="far fa-heart"></i> <span>Aggiungi alla Wishlist</span>
              </a>';
        return;
    }
    
    $wishlists = Feri_Fers_Wishlist::get_user_wishlists($user_id);
    
    ?>
    <div class="feri-wishlist-wrapper">
        <button class="feri-wishlist-btn" data-product-id="<?php echo $product->get_id(); ?>">
            <i class="far fa-heart"></i>
            <i class="fas fa-heart"></i>
            <span>Aggiungi alla Wishlist</span>
        </button>
        
        <div class="wishlist-dropdown" style="display: none;">
            <h4>Scegli una Wishlist</h4>
            <div class="wishlist-options">
                <?php foreach ($wishlists as $wishlist): ?>
                    <label class="wishlist-option">
                        <input type="checkbox" name="wishlist[]" value="<?php echo $wishlist->id; ?>">
                        <span class="wishlist-name"><?php echo esc_html($wishlist->name); ?></span>
                        <span class="wishlist-type"><?php echo $wishlist->type; ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="wishlist-actions">
                <button class="create-new-wishlist">
                    <i class="fas fa-plus"></i> Crea nuova wishlist
                </button>
                <textarea class="wishlist-notes" placeholder="Aggiungi una nota (opzionale)"></textarea>
                <button class="save-to-wishlist btn-primary">Salva</button>
            </div>
        </div>
    </div>
    
    <style>
    .feri-wishlist-wrapper {
        position: relative;
        display: inline-block;
        margin: 10px 0;
    }
    
    .feri-wishlist-btn {
        background: white;
        border: 2px solid var(--feri-primary);
        color: var(--feri-primary);
        padding: 12px 24px;
        border-radius: 30px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .feri-wishlist-btn:hover {
        background: var(--feri-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(173, 23, 54, 0.3);
    }
    
    .feri-wishlist-btn i {
        margin-right: 8px;
        transition: all 0.3s;
    }
    
    .feri-wishlist-btn .fas {
        position: absolute;
        opacity: 0;
    }
    
    .feri-wishlist-btn:hover .far {
        opacity: 0;
    }
    
    .feri-wishlist-btn:hover .fas {
        opacity: 1;
    }
    
    .feri-wishlist-btn.added {
        background: var(--feri-primary);
        color: white;
    }
    
    .feri-wishlist-btn.added .far {
        display: none;
    }
    
    .feri-wishlist-btn.added .fas {
        position: relative;
        opacity: 1;
        animation: heartbeat 0.5s;
    }
    
    @keyframes heartbeat {
        0% { transform: scale(1); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }
    
    .wishlist-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #ddd;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        padding: 20px;
        margin-top: 10px;
        z-index: 1000;
        min-width: 300px;
    }
    
    .wishlist-dropdown h4 {
        margin: 0 0 15px 0;
        color: var(--feri-primary);
        font-size: 18px;
    }
    
    .wishlist-options {
        max-height: 200px;
        overflow-y: auto;
        margin-bottom: 15px;
    }
    
    .wishlist-option {
        display: flex;
        align-items: center;
        padding: 10px;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .wishlist-option:hover {
        background: var(--feri-light-gray);
    }
    
    .wishlist-option input {
        margin-right: 10px;
    }
    
    .wishlist-name {
        flex: 1;
        font-weight: 500;
    }
    
    .wishlist-type {
        font-size: 12px;
        color: var(--feri-gray);
        background: var(--feri-light-gray);
        padding: 2px 8px;
        border-radius: 12px;
    }
    
    .create-new-wishlist {
        width: 100%;
        padding: 10px;
        background: var(--feri-light-gray);
        border: none;
        border-radius: 8px;
        color: var(--feri-primary);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-bottom: 10px;
    }
    
    .create-new-wishlist:hover {
        background: var(--feri-primary);
        color: white;
    }
    
    .wishlist-notes {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        resize: vertical;
        min-height: 60px;
        margin-bottom: 10px;
    }
    
    .save-to-wishlist {
        width: 100%;
        padding: 12px;
        background: var(--feri-primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .save-to-wishlist:hover {
        background: var(--feri-primary-dark);
        transform: translateY(-2px);
    }
    </style>
    
    <script>
    jQuery(document).ready(function($) {
        // Toggle wishlist dropdown
        $('.feri-wishlist-btn').on('click', function(e) {
            e.preventDefault();
            $(this).siblings('.wishlist-dropdown').toggle();
        });
        
        // Salva nella wishlist
        $('.save-to-wishlist').on('click', function() {
            var productId = $(this).closest('.feri-wishlist-wrapper').find('.feri-wishlist-btn').data('product-id');
            var selectedWishlists = [];
            var notes = $(this).siblings('.wishlist-notes').val();
            
            $(this).closest('.wishlist-dropdown').find('input[name="wishlist[]"]:checked').each(function() {
                selectedWishlists.push($(this).val());
            });
            
            if (selectedWishlists.length === 0) {
                alert('Seleziona almeno una wishlist');
                return;
            }
            
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'feri_add_to_wishlist',
                    product_id: productId,
                    wishlists: selectedWishlists,
                    notes: notes,
                    nonce: '<?php echo wp_create_nonce('feri_wishlist_nonce'); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        $('.feri-wishlist-btn').addClass('added');
                        $('.feri-wishlist-btn span').text('Aggiunto alla Wishlist');
                        $('.wishlist-dropdown').hide();
                        
                        // Mostra notifica
                        $('body').append('<div class="wishlist-notification">✨ Prodotto aggiunto alla wishlist!</div>');
                        setTimeout(function() {
                            $('.wishlist-notification').fadeOut(function() {
                                $(this).remove();
                            });
                        }, 3000);
                    }
                }
            });
        });
        
        // Crea nuova wishlist
        $('.create-new-wishlist').on('click', function() {
            var name = prompt('Nome della nuova wishlist:');
            if (name) {
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'feri_create_wishlist',
                        name: name,
                        nonce: '<?php echo wp_create_nonce('feri_wishlist_nonce'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    }
                });
            }
        });
        
        // Chiudi dropdown cliccando fuori
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.feri-wishlist-wrapper').length) {
                $('.wishlist-dropdown').hide();
            }
        });
    });
    </script>
    
    <style>
    .wishlist-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, var(--feri-primary) 0%, var(--feri-primary-dark) 100%);
        color: white;
        padding: 20px 30px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideInRight 0.5s ease-out;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    </style>
    <?php
}
add_action('woocommerce_single_product_summary', 'feri_fers_add_wishlist_button', 35);

// Ajax handlers
function feri_fers_ajax_add_to_wishlist() {
    check_ajax_referer('feri_wishlist_nonce', 'nonce');
    
    $product_id = intval($_POST['product_id']);
    $wishlists = array_map('intval', $_POST['wishlists']);
    $notes = sanitize_textarea_field($_POST['notes']);
    
    foreach ($wishlists as $wishlist_id) {
        Feri_Fers_Wishlist::add_item($wishlist_id, $product_id, 0, $notes);
    }
    
    wp_send_json_success();
}
add_action('wp_ajax_feri_add_to_wishlist', 'feri_fers_ajax_add_to_wishlist');

function feri_fers_ajax_create_wishlist() {
    check_ajax_referer('feri_wishlist_nonce', 'nonce');
    
    $user_id = get_current_user_id();
    $name = sanitize_text_field($_POST['name']);
    
    $wishlist_id = Feri_Fers_Wishlist::create_wishlist($user_id, $name);
    
    wp_send_json_success(['wishlist_id' => $wishlist_id]);
}
add_action('wp_ajax_feri_create_wishlist', 'feri_fers_ajax_create_wishlist');

// Pagina account per gestire le wishlist
function feri_fers_add_wishlist_endpoint() {
    add_rewrite_endpoint('wishlists', EP_ROOT | EP_PAGES);
}
add_action('init', 'feri_fers_add_wishlist_endpoint');

function feri_fers_wishlist_menu_item($items) {
    $items['wishlists'] = 'Le mie Wishlist';
    return $items;
}
add_filter('woocommerce_account_menu_items', 'feri_fers_wishlist_menu_item');

function feri_fers_wishlist_account_content() {
    $user_id = get_current_user_id();
    $wishlists = Feri_Fers_Wishlist::get_user_wishlists($user_id);
    
    ?>
    <div class="feri-wishlists-page">
        <div class="wishlists-header">
            <h2><i class="fas fa-heart"></i> Le mie Wishlist</h2>
            <button class="btn-create-wishlist">
                <i class="fas fa-plus"></i> Crea nuova wishlist
            </button>
        </div>
        
        <div class="wishlists-grid">
            <?php foreach ($wishlists as $wishlist): 
                $items = Feri_Fers_Wishlist::get_wishlist_items($wishlist->id);
                $items_count = count($items);
                $share_url = home_url('/wishlist/' . $wishlist->slug . '?token=' . $wishlist->token);
            ?>
            <div class="wishlist-card" data-wishlist-id="<?php echo $wishlist->id; ?>">
                <div class="wishlist-header">
                    <h3><?php echo esc_html($wishlist->name); ?></h3>
                    <div class="wishlist-actions">
                        <button class="btn-share" data-url="<?php echo $share_url; ?>">
                            <i class="fas fa-share"></i>
                        </button>
                        <button class="btn-edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <div class="wishlist-info">
                    <span class="items-count"><?php echo $items_count; ?> prodotti</span>
                    <span class="wishlist-type"><?php echo ucfirst($wishlist->type); ?></span>
                    <span class="wishlist-privacy">
                        <i class="fas fa-<?php echo $wishlist->privacy === 'public' ? 'globe' : 'lock'; ?>"></i>
                        <?php echo ucfirst($wishlist->privacy); ?>
                    </span>
                </div>
                
                <div class="wishlist-preview">
                    <?php 
                    $preview_items = array_slice($items, 0, 4);
                    foreach ($preview_items as $item):
                        $product = wc_get_product($item->product_id);
                        if ($product):
                    ?>
                        <div class="preview-item">
                            <?php echo $product->get_image('thumbnail'); ?>
                        </div>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
                
                <a href="<?php echo wc_get_account_endpoint_url('wishlists') . '/' . $wishlist->id; ?>" class="btn-view-wishlist">
                    Visualizza wishlist <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Modal per creare nuova wishlist -->
        <div class="modal fade" id="createWishlistModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Crea nuova Wishlist</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="create-wishlist-form">
                            <div class="mb-3">
                                <label for="wishlist-name" class="form-label">Nome della Wishlist</label>
                                <input type="text" class="form-control" id="wishlist-name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="wishlist-type" class="form-label">Tipo</label>
                                <select class="form-select" id="wishlist-type">
                                    <option value="personal">Personale</option>
                                    <option value="wedding">Lista Nozze</option>
                                    <option value="birthday">Compleanno</option>
                                    <option value="anniversary">Anniversario</option>
                                    <option value="other">Altro</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Privacy</label>
                                <div class="privacy-options">
                                    <label class="privacy-option">
                                        <input type="radio" name="privacy" value="private" checked>
                                        <span><i class="fas fa-lock"></i> Privata</span>
                                        <small>Solo tu puoi vederla</small>
                                    </label>
                                    <label class="privacy-option">
                                        <input type="radio" name="privacy" value="public">
                                        <span><i class="fas fa-globe"></i> Pubblica</span>
                                        <small>Chiunque con il link può vederla</small>
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-primary" id="save-wishlist">
                            <i class="fas fa-heart"></i> Crea Wishlist
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    .feri-wishlists-page {
        padding: 20px 0;
    }
    
    .wishlists-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .wishlists-header h2 {
        color: var(--feri-primary);
        font-family: var(--feri-font-luxury);
        margin: 0;
    }
    
    .btn-create-wishlist {
        background: linear-gradient(135deg, var(--feri-primary) 0%, var(--feri-primary-dark) 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-create-wishlist:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(173, 23, 54, 0.3);
    }
    
    .wishlists-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }
    
    .wishlist-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .wishlist-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--feri-gold) 0%, var(--feri-primary) 100%);
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .wishlist-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    
    .wishlist-card:hover::before {
        opacity: 1;
    }
    
    .wishlist-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .wishlist-header h3 {
        margin: 0;
        font-size: 20px;
        color: var(--feri-dark);
    }
    
    .wishlist-actions {
        display: flex;
        gap: 8px;
    }
    
    .wishlist-actions button {
        background: none;
        border: none;
        color: var(--feri-gray);
        cursor: pointer;
        padding: 5px;
        transition: color 0.3s;
    }
    
    .wishlist-actions button:hover {
        color: var(--feri-primary);
    }
    
    .wishlist-info {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        font-size: 14px;
        color: var(--feri-gray);
    }
    
    .wishlist-type {
        background: var(--feri-light-gray);
        padding: 3px 10px;
        border-radius: 15px;
    }
    
    .wishlist-preview {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    
    .preview-item {
        aspect-ratio: 1;
        overflow: hidden;
        border-radius: 8px;
        background: var(--feri-light-gray);
    }
    
    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .btn-view-wishlist {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px;
        background: var(--feri-light-gray);
        color: var(--feri-primary);
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-view-wishlist:hover {
        background: var(--feri-primary);
        color: white;
    }
    
    .privacy-options {
        display: grid;
        gap: 10px;
    }
    
    .privacy-option {
        display: block;
        padding: 15px;
        border: 2px solid var(--feri-light-gray);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .privacy-option:hover {
        border-color: var(--feri-primary);
    }
    
    .privacy-option input {
        margin-right: 10px;
    }
    
    .privacy-option span {
        font-weight: 600;
        color: var(--feri-dark);
    }
    
    .privacy-option small {
        display: block;
        margin-top: 5px;
        color: var(--feri-gray);
    }
    
    .privacy-option input:checked + span {
        color: var(--feri-primary);
    }
    </style>
    
    <script>
    jQuery(document).ready(function($) {
        $('.btn-create-wishlist').on('click', function() {
            $('#createWishlistModal').modal('show');
        });
        
        $('#save-wishlist').on('click', function() {
            var name = $('#wishlist-name').val();
            var type = $('#wishlist-type').val();
            var privacy = $('input[name="privacy"]:checked').val();
            
            if (!name) {
                alert('Inserisci un nome per la wishlist');
                return;
            }
            
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'feri_create_wishlist_full',
                    name: name,
                    type: type,
                    privacy: privacy,
                    nonce: '<?php echo wp_create_nonce('feri_wishlist_nonce'); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    }
                }
            });
        });
        
        $('.btn-share').on('click', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            
            // Copia negli appunti
            navigator.clipboard.writeText(url).then(function() {
                alert('Link copiato negli appunti!');
            });
        });
        
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            if (confirm('Sei sicuro di voler eliminare questa wishlist?')) {
                var wishlistId = $(this).closest('.wishlist-card').data('wishlist-id');
                // Implementa eliminazione via AJAX
            }
        });
    });
    </script>
    <?php
}
add_action('woocommerce_account_wishlists_endpoint', 'feri_fers_wishlist_account_content');

// Notifiche per sconti su prodotti in wishlist
function feri_fers_check_wishlist_discounts() {
    global $wpdb;
    $table_items = $wpdb->prefix . 'feri_fers_wishlist_items';
    $table_wishlists = $wpdb->prefix . 'feri_fers_wishlists';
    
    // Ottieni tutti i prodotti in wishlist
    $items = $wpdb->get_results("
        SELECT DISTINCT wi.product_id, wi.wishlist_id, w.user_id 
        FROM $table_items wi 
        JOIN $table_wishlists w ON wi.wishlist_id = w.id
    ");
    
    foreach ($items as $item) {
        $product = wc_get_product($item->product_id);
        
        if ($product && $product->is_on_sale()) {
            // Controlla se abbiamo già inviato notifica per questo sconto
            $notified = get_user_meta($item->user_id, 'feri_wishlist_sale_notified_' . $item->product_id, true);
            
            if (!$notified) {
                // Invia email di notifica
                $user = get_user_by('id', $item->user_id);
                $subject = '💎 Un prodotto della tua wishlist è in sconto!';
                
                $message = sprintf(
                    '<p>Ciao %s,</p>
                    <p>Il prodotto <strong>%s</strong> nella tua wishlist è ora in sconto!</p>
                    <p>Prezzo originale: €%s<br>
                    Prezzo scontato: €%s<br>
                    Risparmi: €%s (%s%%)</p>
                    <p><a href="%s">Acquista ora</a></p>',
                    $user->display_name,
                    $product->get_name(),
                    $product->get_regular_price(),
                    $product->get_sale_price(),
                    $product->get_regular_price() - $product->get_sale_price(),
                    round((($product->get_regular_price() - $product->get_sale_price()) / $product->get_regular_price()) * 100),
                    get_permalink($item->product_id)
                );
                
                wp_mail($user->user_email, $subject, $message, array('Content-Type: text/html; charset=UTF-8'));
                
                // Segna come notificato
                update_user_meta($item->user_id, 'feri_wishlist_sale_notified_' . $item->product_id, true);
            }
        } else {
            // Rimuovi flag di notifica se il prodotto non è più in sconto
            delete_user_meta($item->user_id, 'feri_wishlist_sale_notified_' . $item->product_id);
        }
    }
}
// Aggiungi al cron giornaliero
add_action('feri_fers_daily_birthday_check', 'feri_fers_check_wishlist_discounts');