<?php
// Se questo file viene chiamato direttamente, interrompi.
if ( ! defined( 'WPINC' ) ) {
    die;
}

/**
 * Accoda gli script e gli stili specifici per il modale di login/registrazione.
 *
 * @return void
 */
function feri_fers_enqueue_modal_assets() {
    // Carichiamo gli asset solo per gli utenti non loggati e fuori dall'area admin.
    if ( ! is_user_logged_in() && ! is_admin() ) {
        
        // Accoda il file CSS del modale
        wp_enqueue_style(
            'feri-fers-modal-style',
            FERI_FERS_PLUGIN_URL . 'assets/css/feri-fers-modal.css',
            [], // Nessuna dipendenza
            '1.0.1' // Ho incrementato la versione
        );

        // Accoda il file JavaScript del modale (dipende da jQuery)
        wp_enqueue_script(
            'feri-fers-modal-script',
            FERI_FERS_PLUGIN_URL . 'assets/js/feri-fers-modal.js',
            ['jquery'],
            '1.0.1', // Ho incrementato la versione
            true // Carica nel footer
        );
    }
}
add_action( 'wp_enqueue_scripts', 'feri_fers_enqueue_modal_assets' );

/**
 * Aggiunge l'HTML del modale nel footer del sito.
 *
 * @return void
 */
function feri_fers_add_modal_html_to_footer() {
    // Mostra il modale solo se l'utente non è loggato.
    if ( ! is_user_logged_in() && ! is_admin() ) {
        ?>
        <div id="ff-modal-container" class="ff-modal-container">
            <div class="ff-modal-overlay"></div>
            <div id="ff-modal-sidebar" class="ff-modal-sidebar">
                <a href="#" class="ff-modal-close">&times;</a>
                
                <div class="ff-modal-tabs">
                    <ul class="ff-tabs-nav">
                        <li><a href="#ff-login" class="active">Accedi</a></li>
                        <li><a href="#ff-register">Crea un account</a></li>
                    </ul>
                </div>

                <div class="ff-modal-content">
                    <div id="ff-login" class="ff-tab-content active"> 
                        <?php
                            // MODIFICA 1: Sostituito wp_login_form() con il tuo shortcode.
                            echo do_shortcode('[wppb-login]');
                        ?>
                    </div>

                    <div id="ff-register" class="ff-tab-content"> 
                        <?php
                            // MODIFICA 2: Sostituito il form manuale con il tuo shortcode.
                            echo do_shortcode('[wppb-register]');
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
add_action( 'wp_footer', 'feri_fers_add_modal_html_to_footer' );