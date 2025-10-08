<?php
/**
 * My Addresses
 *
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
    $get_addresses = apply_filters(
        'woocommerce_my_account_get_addresses',
        array(
            'billing'  => __( 'Indirizzo di Fatturazione', 'textdomain' ),
            'shipping' => __( 'Indirizzo di Spedizione', 'textdomain' ),
        ),
        $customer_id
    );
} else {
    $get_addresses = apply_filters(
        'woocommerce_my_account_get_addresses',
        array(
            'billing' => __( 'Indirizzo di Fatturazione', 'textdomain' ),
        ),
        $customer_id
    );
}
?>

<div class="feri-account-addresses">
    
    <!-- Page Header -->
    <div class="feri-page-header">
        <h1 class="page-title">
            <i class="bi bi-geo-alt"></i>
            <?php _e( 'I Miei Indirizzi', 'textdomain' ); ?>
        </h1>
        <p class="page-subtitle">
            <?php _e( 'I seguenti indirizzi verranno utilizzati di default nella pagina di checkout.', 'textdomain' ); ?>
        </p>
    </div>

    <!-- Addresses Grid -->
    <div class="addresses-grid">
        <?php foreach ( $get_addresses as $name => $address_title ) :
            $address = wc_get_account_formatted_address( $name );
            $col_name = 'billing' === $name ? 'col-billing' : 'col-shipping';
            $icon = 'billing' === $name ? 'bi-credit-card' : 'bi-truck';
        ?>
            <div class="address-card <?php echo esc_attr( $col_name ); ?>">
                <div class="address-header">
                    <h3 class="address-title">
                        <i class="bi <?php echo esc_attr( $icon ); ?>"></i>
                        <?php echo esc_html( $address_title ); ?>
                    </h3>
                    <a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="btn-edit">
                        <i class="bi bi-pencil"></i>
                        <?php echo $address ? esc_html__( 'Modifica', 'textdomain' ) : esc_html__( 'Aggiungi', 'textdomain' ); ?>
                    </a>
                </div>
                
                <div class="address-content">
                    <?php if ( $address ) : ?>
                        <address>
                            <?php echo wp_kses_post( $address ); ?>
                        </address>
                        
                        <?php if ( 'billing' === $name ) : ?>
                            <?php 
                            $billing_phone = get_user_meta( $customer_id, 'billing_phone', true );
                            $billing_email = get_user_meta( $customer_id, 'billing_email', true );
                            ?>
                            <?php if ( $billing_phone ) : ?>
                                <div class="contact-info">
                                    <i class="bi bi-telephone"></i>
                                    <span><?php echo esc_html( $billing_phone ); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ( $billing_email ) : ?>
                                <div class="contact-info">
                                    <i class="bi bi-envelope"></i>
                                    <span><?php echo esc_html( $billing_email ); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else : ?>
                        <div class="no-address">
                            <i class="bi bi-geo"></i>
                            <p><?php esc_html_e( 'Non hai ancora configurato questo indirizzo.', 'textdomain' ); ?></p>
                            <a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="btn-add-address">
                                <?php esc_html_e( 'Aggiungi indirizzo', 'textdomain' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if ( 'shipping' === $name && $address ) : ?>
                    <div class="address-options">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" 
                                   name="default_shipping" 
                                   value="1" 
                                   checked
                                   disabled>
                            <span class="checkbox-custom"></span>
                            <span class="checkbox-label"><?php esc_html_e( 'Indirizzo di spedizione predefinito', 'textdomain' ); ?></span>
                        </label>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) : ?>
        <!-- Shipping Notice -->
        <div class="shipping-notice">
            <i class="bi bi-info-circle"></i>
            <p><?php esc_html_e( 'Puoi inserire un indirizzo di spedizione diverso da quello di fatturazione se desideri spedire ad una località differente.', 'textdomain' ); ?></p>
        </div>
    <?php endif; ?>

    <!-- Additional Info -->
    <div class="address-info-section">
        <h3 class="info-title">
            <i class="bi bi-shield-check"></i>
            <?php esc_html_e( 'Privacy e Sicurezza', 'textdomain' ); ?>
        </h3>
        <p><?php esc_html_e( 'I tuoi dati sono protetti e utilizzati solo per processare i tuoi ordini. Non condividiamo mai le tue informazioni con terze parti.', 'textdomain' ); ?></p>
    </div>

</div>