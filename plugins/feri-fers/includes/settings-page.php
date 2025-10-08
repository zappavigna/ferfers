<?php
// Aggiungi la voce di menu principale.
function feri_fers_add_top_level_menu() {
    add_menu_page(
        'Feri Fers Settings',
        'Feri Fers',
        'manage_options',
        'feri_fers_options',
        'feri_fers_options_page', // Ora questa funzione non sarà più duplicata
        'dashicons-admin-generic',
        6
    );

    // Aggiungi il sottomenu per gli sconti.
    add_submenu_page(
        'feri_fers_options',
        'Sconti',
        'Sconti',
        'manage_options',
        'feri_fers_discounts',
        'feri_fers_discounts_page'
    );
}
add_action( 'admin_menu', 'feri_fers_add_top_level_menu' );

// Funzione che gestisce la visualizzazione della pagina principale del plugin.
function feri_fers_options_page() {
    ?>
    <div class="wrap">
        <h2><i class="fa-solid fa-gear"></i> Impostazioni Feri Fers</h2>
        <form method="post" action="options.php">
            <?php
            settings_fields( 'feri_fers_options_group' );
            do_meta_boxes('feri_fers_options', 'normal', null);
            ?>
            <button type="submit" name="submit" class="btn btn-primary mt-3">Salva Impostazioni</button>
        </form>
    </div>
    <?php
}


// Pagina di gestione degli sconti.
function feri_fers_discounts_page() {
    // Gestione del salvataggio
    if ( isset( $_POST['submit_discount'] ) ) {
        check_admin_referer( 'feri_fers_discount_settings' );

        // Impostazioni Sconto Benvenuto
        update_option( 'feri_fers_welcome_discount_enabled', isset($_POST['welcome_discount_enabled']) ? 'yes' : 'no' );
        update_option( 'feri_fers_welcome_discount_percentage', sanitize_text_field( $_POST['welcome_discount_percentage'] ) );
        update_option( 'feri_fers_welcome_email_html', $_POST['welcome_email_html'] );

        // Impostazioni Sconto Compleanno
        update_option( 'feri_fers_birthday_discount_enabled', isset($_POST['birthday_discount_enabled']) ? 'yes' : 'no' );
        update_option( 'feri_fers_birthday_discount_percentage', sanitize_text_field( $_POST['birthday_discount_percentage'] ) );
        update_option( 'feri_fers_birthday_email_html', $_POST['birthday_email_html'] );

        ?>
        <div class="updated"><p>Impostazioni salvate con successo!</p></div>
        <?php
    }

    // Valori attuali
    $welcome_enabled = get_option( 'feri_fers_welcome_discount_enabled', 'no' );
    $welcome_percentage = get_option( 'feri_fers_welcome_discount_percentage', 10 );
    $welcome_email_html = get_option( 'feri_fers_welcome_email_html', '<h1>Ciao {user_name},</h1><p>Grazie per esserti registrato! Ecco il tuo codice sconto del {discount_percentage}% da utilizzare sul tuo primo acquisto: <strong>{discount_code}</strong></p>' );

    $birthday_enabled = get_option( 'feri_fers_birthday_discount_enabled', 'no' );
    $birthday_percentage = get_option( 'feri_fers_birthday_discount_percentage', 15 );
    $birthday_email_html = get_option( 'feri_fers_birthday_email_html', '<h1>Buon Compleanno {user_name}!</h1><p>Per festeggiare, ti offriamo uno sconto del {discount_percentage}% da usare sul tuo prossimo ordine: <strong>{discount_code}</strong></p>' );

    ?>
    <div class="wrap container">
        <h2><i class="fa-solid fa-gift"></i> Gestione Sconti</h2>
        <p>Configura lo sconto di benvenuto e di compleanno per i tuoi clienti.</p>

        <form method="post" action="" class="row">
            <?php wp_nonce_field( 'feri_fers_discount_settings' ); ?>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    Sconto Benvenuto
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="welcome_discount_enabled" name="welcome_discount_enabled" <?php checked( $welcome_enabled, 'yes' ); ?>>
                        <label class="form-check-label" for="welcome_discount_enabled">Abilita Sconto Benvenuto</label>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="welcome_discount_percentage" class="form-label">Percentuale di Sconto (%)</label>
                                <input type="number" name="welcome_discount_percentage" id="welcome_discount_percentage" class="form-control" value="<?php echo esc_attr( $welcome_percentage ); ?>" min="1" max="100">
                            </div>
                            <div class="mb-3">
                                <label for="welcome_email_html" class="form-label">Codice HTML per l'email di benvenuto</label>
                                <textarea name="welcome_email_html" id="welcome_email_html" class="form-control" rows="10"><?php echo esc_textarea( $welcome_email_html ); ?></textarea>
                                <small class="form-text text-muted">Usa i placeholder <code>{user_name}</code>, <code>{discount_percentage}</code> e <code>{discount_code}</code>.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">Anteprima Email</div>
                                <div class="card-body">
                                    <?php echo html_entity_decode( str_replace( ['{user_name}', '{discount_percentage}', '{discount_code}'], ['Mario Rossi', $welcome_percentage, 'WELCOME10'], $welcome_email_html ) ); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- Impostazioni Popup Benvenuto -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-window-restore"></i> Popup Benvenuto
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="popup_delay" class="form-label">Ritardo apertura popup (secondi)</label>
                            <input type="number" name="popup_delay" id="popup_delay" 
                                class="form-control" value="<?php echo get_option('feri_fers_popup_delay', 3); ?>" 
                                min="0" max="60">
                            <small class="form-text text-muted">0 = mostra immediatamente</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="popup_pages" class="form-label">Mostra popup su</label>
                            <select name="popup_pages" id="popup_pages" class="form-select">
                                <option value="all" <?php selected(get_option('feri_fers_popup_pages', 'all'), 'all'); ?>>
                                    Tutte le pagine
                                </option>
                                <option value="home" <?php selected(get_option('feri_fers_popup_pages'), 'home'); ?>>
                                    Solo homepage
                                </option>
                                <option value="shop" <?php selected(get_option('feri_fers_popup_pages'), 'shop'); ?>>
                                    Solo pagine shop
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    Sconto Compleanno
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="birthday_discount_enabled" name="birthday_discount_enabled" <?php checked( $birthday_enabled, 'yes' ); ?>>
                        <label class="form-check-label" for="birthday_discount_enabled">Abilita Sconto Compleanno</label>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="birthday_discount_percentage" class="form-label">Percentuale di Sconto (%)</label>
                                <input type="number" name="birthday_discount_percentage" id="birthday_discount_percentage" class="form-control" value="<?php echo esc_attr( $birthday_percentage ); ?>" min="1" max="100">
                            </div>
                            <div class="mb-3">
                                <label for="birthday_email_html" class="form-label">Codice HTML per l'email di compleanno</label>
                                <textarea name="birthday_email_html" id="birthday_email_html" class="form-control" rows="10"><?php echo esc_textarea( $birthday_email_html ); ?></textarea>
                                <small class="form-text text-muted">Usa i placeholder <code>{user_name}</code>, <code>{discount_percentage}</code> e <code>{discount_code}</code>.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">Anteprima Email</div>
                                <div class="card-body">
                                    <?php echo html_entity_decode( str_replace( ['{user_name}', '{discount_percentage}', '{discount_code}'], ['Mario Rossi', $birthday_percentage, 'BIRTHDAY15'], $birthday_email_html ) ); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" name="submit_discount" class="btn btn-primary mt-3">Salva Impostazioni</button>
        </form>
    </div>
    <?php
}