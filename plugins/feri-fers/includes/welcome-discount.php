<?php 
// Modifica alla funzione esistente in welcome-discount.php
function feri_fers_create_and_send_welcome_discount( $user_id, $send_credentials = false ) {
    $enabled = get_option( 'feri_fers_welcome_discount_enabled', 'no' );
    if ( $enabled !== 'yes' ) {
        return;
    }
    
    // Controlla se WooCommerce è attivo.
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }

    $user = get_user_by( 'id', $user_id );
    $discount_percentage = get_option( 'feri_fers_welcome_discount_percentage', 10 );
    $email_html = get_option( 'feri_fers_welcome_email_html', '<h1>Ciao {user_name},</h1><p>Grazie per esserti registrato! Ecco il tuo codice sconto del {discount_percentage}% da utilizzare sul tuo primo acquisto: <strong>{discount_code}</strong></p>' );

    // Genera un codice sconto unico e lo associa all'utente.
    $coupon_code = 'WELCOME' . strtoupper( wp_generate_password( 6, false ) ) . $user_id;

    $coupon = array(
        'post_title'    => $coupon_code,
        'post_content'  => '',
        'post_status'   => 'publish',
        'post_author'   => 1,
        'post_type'     => 'shop_coupon',
    );
    $new_coupon_id = wp_insert_post( $coupon );

    // Imposta i metadati del coupon.
    update_post_meta( $new_coupon_id, 'discount_type', 'percent' );
    update_post_meta( $new_coupon_id, 'coupon_amount', $discount_percentage );
    update_post_meta( $new_coupon_id, 'individual_use', 'yes' );
    update_post_meta( $new_coupon_id, 'usage_limit', 1 );
    update_post_meta( $new_coupon_id, 'usage_limit_per_user', 1 );
    update_post_meta( $new_coupon_id, 'exclude_product_ids', '' );
    update_post_meta( $new_coupon_id, 'customer_email', array( $user->user_email ) );

    // Salva il codice sconto nell'anagrafica dell'utente.
    update_user_meta( $user_id, 'feri_fers_welcome_discount_code', $coupon_code );

    // Usa il template email centralizzato
    $email_template = Feri_Fers_Email_Templates::get_welcome_discount_email(
        $user->display_name ?: $user->user_login,
        $discount_percentage,
        $coupon_code
    );

    $headers = array('Content-Type: text/html; charset=UTF-8');
    wp_mail($user->user_email, 'Il tuo sconto di benvenuto ti aspetta!', $email_template, $headers);
    

}
// Mantieni l'hook esistente
add_action( 'user_register', 'feri_fers_create_and_send_welcome_discount', 10, 1 );

// Applica automaticamente il codice sconto al carrello.
function feri_fers_apply_welcome_discount_to_cart() {
    $enabled = get_option( 'feri_fers_welcome_discount_enabled', 'no' );
    if ( $enabled !== 'yes' ) {
        return;
    }

    if ( ! is_user_logged_in() || is_admin() || is_checkout() ) {
        return;
    }

    $user_id = get_current_user_id();
    $coupon_code = get_user_meta( $user_id, 'feri_fers_welcome_discount_code', true );

    // Controlla se esiste un codice sconto e se non è già nel carrello.
    if ( $coupon_code && ! WC()->cart->has_discount( $coupon_code ) ) {
        $coupon = new WC_Coupon( $coupon_code );
        if ( $coupon->is_valid() && $coupon->get_usage_count() == 0 ) {
            WC()->cart->add_discount( $coupon_code );
            // Rimuovi il codice dal meta dell'utente per evitare riapplicazioni automatiche.
            delete_user_meta( $user_id, 'feri_fers_welcome_discount_code' );
        }
    }
}
add_action( 'woocommerce_before_calculate_totals', 'feri_fers_apply_welcome_discount_to_cart' );