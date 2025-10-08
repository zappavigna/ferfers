<?php
// Aggiungi il campo data di nascita al form di registrazione di WooCommerce.
function feri_fers_add_birthday_field_to_registration() {
    ?>
    <p class="form-row form-row-wide">
        <label for="reg_billing_birth_date"><?php esc_html_e( 'Data di Nascita', 'woocommerce' ); ?> <span class="required">*</span></label>
        <input type="date" class="woocommerce-Input woocommerce-Input--text input-text" name="billing_birth_date" id="reg_billing_birth_date" value="<?php if ( ! empty( $_POST['billing_birth_date'] ) ) esc_attr_e( $_POST['billing_birth_date'] ); ?>" />
    </p>
    <?php
}
add_action( 'woocommerce_register_form', 'feri_fers_add_birthday_field_to_registration' );

// Valida il campo della data di nascita.
function feri_fers_validate_birthday_field( $errors, $username, $email ) {
    if ( empty( $_POST['billing_birth_date'] ) ) {
        $errors->add( 'billing_birth_date_error', '<strong>Errore</strong>: Devi inserire la tua data di nascita.' );
    }
    return $errors;
}
add_filter( 'woocommerce_registration_errors', 'feri_fers_validate_birthday_field', 10, 3 );

// Salva la data di nascita dopo la registrazione.
function feri_fers_save_birthday_field( $customer_id ) {
    if ( isset( $_POST['billing_birth_date'] ) ) {
        update_user_meta( $customer_id, 'billing_birth_date', sanitize_text_field( $_POST['billing_birth_date'] ) );
    }
}
add_action( 'woocommerce_created_customer', 'feri_fers_save_birthday_field' );


// Programma l'evento giornaliero per controllare i compleanni.
function feri_fers_schedule_birthday_check() {
    if ( ! wp_next_scheduled( 'feri_fers_daily_birthday_check' ) ) {
        wp_schedule_event( time(), 'daily', 'feri_fers_daily_birthday_check' );
    }
}
add_action( 'wp', 'feri_fers_schedule_birthday_check' );

// Funzione che esegue il controllo dei compleanni.
function feri_fers_daily_birthday_check() {
    $enabled = get_option( 'feri_fers_birthday_discount_enabled', 'no' );
    if ( $enabled !== 'yes' ) {
        return;
    }
    
    $today = date('m-d');
    $users = get_users();

    foreach ( $users as $user ) {
        $birthday = get_user_meta( $user->ID, 'billing_birth_date', true );
        
        if ( ! empty( $birthday ) ) {
            $user_birthday = date('m-d', strtotime($birthday));

            if ( $user_birthday === $today ) {
                // Utente compie gli anni, crea e invia lo sconto!
                feri_fers_create_and_send_birthday_discount( $user->ID );
            }
        }
    }
}
add_action( 'feri_fers_daily_birthday_check', 'feri_fers_daily_birthday_check' );


// Funzione per creare e inviare il codice sconto di compleanno.
function feri_fers_create_and_send_birthday_discount( $user_id ) {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }

    $user = get_user_by( 'id', $user_id );
    $discount_percentage = get_option( 'feri_fers_birthday_discount_percentage', 15 );
    $email_html = get_option( 'feri_fers_birthday_email_html', '<h1>Buon Compleanno {user_name}!</h1><p>Per festeggiare, ti offriamo uno sconto del {discount_percentage}% da usare sul tuo prossimo ordine: <strong>{discount_code}</strong></p>' );
    
    // Controlla se l'utente ha già ricevuto lo sconto di compleanno quest'anno.
    $last_birthday_coupon = get_user_meta($user_id, 'feri_fers_last_birthday_coupon_year', true);
    if ($last_birthday_coupon && $last_birthday_coupon == date('Y')) {
        return;
    }

    $coupon_code = 'BDAY' . strtoupper( wp_generate_password( 6, false ) ) . $user_id;

    $coupon = array(
        'post_title'    => $coupon_code,
        'post_content'  => '',
        'post_status'   => 'publish',
        'post_author'   => 1,
        'post_type'     => 'shop_coupon',
    );
    $new_coupon_id = wp_insert_post( $coupon );

    update_post_meta( $new_coupon_id, 'discount_type', 'percent' );
    update_post_meta( $new_coupon_id, 'coupon_amount', $discount_percentage );
    update_post_meta( $new_coupon_id, 'individual_use', 'yes' );
    update_post_meta( $new_coupon_id, 'usage_limit', 1 );
    update_post_meta( $new_coupon_id, 'usage_limit_per_user', 1 );
    update_post_meta( $new_coupon_id, 'customer_email', array( $user->user_email ) );
    
    // Salva il codice sconto nell'anagrafica dell'utente.
    update_user_meta( $user_id, 'feri_fers_birthday_discount_code', $coupon_code );
    update_user_meta( $user_id, 'feri_fers_last_birthday_coupon_year', date('Y') );

   // Usa il template email centralizzato
    $email_template = Feri_Fers_Email_Templates::get_birthday_discount_email(
        $user->display_name,
        $discount_percentage,
        $coupon_code
    );

    $headers = array('Content-Type: text/html; charset=UTF-8');
    wp_mail($user->user_email, 'Buon Compleanno da Feri Fers!', $email_template, $headers);
}

// Applica automaticamente lo sconto di compleanno al carrello.
function feri_fers_apply_birthday_discount_to_cart() {
    $enabled = get_option( 'feri_fers_birthday_discount_enabled', 'no' );
    if ( $enabled !== 'yes' ) {
        return;
    }

    if ( ! is_user_logged_in() || is_admin() || is_checkout() ) {
        return;
    }

    $user_id = get_current_user_id();
    $coupon_code = get_user_meta( $user_id, 'feri_fers_birthday_discount_code', true );

    if ( $coupon_code && ! WC()->cart->has_discount( $coupon_code ) ) {
        $coupon = new WC_Coupon( $coupon_code );
        if ( $coupon->is_valid() && $coupon->get_usage_count() == 0 ) {
            WC()->cart->add_discount( $coupon_code );
            delete_user_meta( $user_id, 'feri_fers_birthday_discount_code' );
        }
    }
}
add_action( 'woocommerce_before_calculate_totals', 'feri_fers_apply_birthday_discount_to_cart' );