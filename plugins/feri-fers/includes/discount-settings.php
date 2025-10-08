<?php
// Aggiungi la voce di menu principale.
function feri_fers_add_top_level_menu() {
    add_menu_page(
        'Feri Fers Settings',
        'Feri Fers',
        'manage_options',
        'feri_fers_options',
        'feri_fers_options_page',
        'dashicons-admin-generic',
        6
    );

    // Aggiungi il sottomenu per lo sconto di benvenuto.
    add_submenu_page(
        'feri_fers_options',
        'Sconto Benvenuto',
        'Sconto Benvenuto',
        'manage_options',
        'feri_fers_welcome_discount',
        'feri_fers_welcome_discount_page'
    );
}
add_action( 'admin_menu', 'feri_fers_add_top_level_menu' );

function feri_fers_welcome_discount_page() {
    // Gestione del salvataggio
    if ( isset( $_POST['submit_discount'] ) ) {
        check_admin_referer( 'feri_fers_discount_settings' );
        $discount_percentage = sanitize_text_field( $_POST['discount_percentage'] );
        $email_html = $_POST['email_html']; // Non sanitizziamo l'HTML, lo faremo prima dell'invio.
        update_option( 'feri_fers_welcome_discount_percentage', $discount_percentage );
        update_option( 'feri_fers_welcome_email_html', $email_html );
        ?>
        <div class="updated"><p>Impostazioni salvate con successo!</p></div>
        <?php
    }
    
    // Valori attuali
    $discount_percentage = get_option( 'feri_fers_welcome_discount_percentage', 10 );
    $email_html = get_option( 'feri_fers_welcome_email_html', '<h1>Ciao {user_name},</h1><p>Grazie per esserti registrato! Ecco il tuo codice sconto del {discount_percentage}% da utilizzare sul tuo primo acquisto: <strong>{discount_code}</strong></p>' );
    ?>
    <div class="wrap container">
        <h2><i class="fa-solid fa-gift"></i> Sconto Benvenuto</h2>
        <p>Configura lo sconto di benvenuto che verrà inviato automaticamente ai nuovi utenti iscritti.</p>

        <form method="post" action="">
            <?php wp_nonce_field( 'feri_fers_discount_settings' ); ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            Impostazioni Sconto
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="discount_percentage" class="form-label">Percentuale di Sconto (%)</label>
                                <input type="number" name="discount_percentage" id="discount_percentage" class="form-control" value="<?php echo esc_attr( $discount_percentage ); ?>" min="1" max="100">
                            </div>
                            <div class="mb-3">
                                <label for="email_html" class="form-label">Codice HTML per l'email di benvenuto</label>
                                <textarea name="email_html" id="email_html" class="form-control" rows="10"><?php echo esc_textarea( $email_html ); ?></textarea>
                                <small class="form-text text-muted">Usa i placeholder <code>{user_name}</code>, <code>{discount_percentage}</code> e <code>{discount_code}</code> per inserire dinamicamente i dati.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            Anteprima Email
                        </div>
                        <div class="card-body">
                            <div id="email-preview">
                                <?php echo html_entity_decode( str_replace( ['{user_name}', '{discount_percentage}', '{discount_code}'], ['Mario Rossi', $discount_percentage, 'WELCOME10'], $email_html ) ); ?>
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