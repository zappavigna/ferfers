<?php
/**
 * Plugin Name:       Feri Fers
 * Description:       Un plugin personalizzato per la gestione delle informazioni aziendali e social.
 * Version:           1.0.0
 * Author:            Il Tuo Nome
 */

// Se questo file viene chiamato direttamente, interrompi.
if ( ! defined( 'WPINC' ) ) {
    die;
}

// Definisci il percorso del plugin.
define( 'FERI_FERS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'FERI_FERS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Includi i file delle funzioni.
require_once( FERI_FERS_PLUGIN_PATH . 'includes/custom-metabox.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/shortcodes.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/settings-page.php' ); // Gestisce il menu principale
require_once( FERI_FERS_PLUGIN_PATH . 'includes/welcome-discount.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/birthday-discount.php' ); // Logica dello sconto compleanno 
require_once( FERI_FERS_PLUGIN_PATH . 'includes/welcome-popup.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/loyalty-points.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/wishlist-advanced.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/email-templates.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/prodotto/attributi.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/prodotto/customize.php' );
require_once( FERI_FERS_PLUGIN_PATH . 'includes/login-modal.php' ); 

// Carica stili e script per il backend.
function feri_fers_enqueue_admin_assets( $hook ) {
    if ( strpos($hook, 'feri_fers') === false ) {
        return;
    } 
    // CSS del tuo plugin
    wp_enqueue_style( 'feri-fers-admin-styles', FERI_FERS_PLUGIN_URL . 'assets/css/admin-styles.css', array(), time() );
    wp_enqueue_script('ferifers-fontawesome', FERI_FERS_PLUGIN_URL . '/assets/fontawesome/js/all.min.js', array(), '6.5.2', true);
    wp_enqueue_style( 'bootstrap-css', FERI_FERS_PLUGIN_URL . '/assets/css/bootstrap.min.css' );
    wp_enqueue_style( 'owl-carousel-css', FERI_FERS_PLUGIN_URL . '/assets/css/owl.carousel.min.css' ); 

    // Bootstrap JS via CDN
    wp_enqueue_script( 'bootstrap-js', FERI_FERS_PLUGIN_URL. '/assets/js/bootstrap.bundle.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'owl-carousel-js', FERI_FERS_PLUGIN_URL. '/assets/js/owl.carousel.min.js', array('jquery'), null, true );
 

}
add_action( 'admin_enqueue_scripts', 'feri_fers_enqueue_admin_assets' );


//Enqueue script per il media uploader
function carica_media_script_collezioni() {
    wp_enqueue_media();
    wp_enqueue_script('admin-script',  FERI_FERS_PLUGIN_URL . 'assets/js/admin-scripts.js', array('jquery'), null, true);
}
add_action('admin_enqueue_scripts', 'carica_media_script_collezioni');

// Carica stili per il frontend
function feri_fers_enqueue_frontend_assets() {
    if (is_account_page() || is_shop() || is_product() || is_page('68') || is_page('212') ) {
        wp_enqueue_style('feri-fers-frontend-styles', FERI_FERS_PLUGIN_URL . 'assets/css/frontend-styles.css', array(), time()); 
        
        // Localizza script per AJAX
        wp_localize_script('feri-fers-frontend-scripts', 'feri_fers_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('feri_fers_nonce')
        ));
    }
}
add_action('wp_enqueue_scripts', 'feri_fers_enqueue_frontend_assets');