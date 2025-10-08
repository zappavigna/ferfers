<?php
/**
 * Template personalizzato per il pulsante Aggiungi al Carrello delle Variazioni.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

global $product;
?>
<div class="woocommerce-variation-add-to-cart variations_button">
	<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

    <div class="quantity-wrapper">
        <?php
        // Rimuoviamo la funzione di default per creare la nostra struttura
        // do_action( 'woocommerce_before_add_to_cart_quantity' );
        ?>
        <button type="button" class="qty-btn minus" aria-label="Riduci quantità">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 12H17" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
        <?php
        woocommerce_quantity_input(
            array(
                'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
                'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
                'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(),
            )
        );
        ?>
        <button type="button" class="qty-btn plus" aria-label="Aumenta quantità">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 4V20M4 12H20" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </button>
        <?php
        // do_action( 'woocommerce_after_add_to_cart_quantity' );
        ?>
    </div>

	<button type="submit" class="single_add_to_cart_button w-100 button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button>
    
    <button type="submit" name="buy_now" value="true" class="single_add_to_cart_button w-100 bg_full button alt">Acquista Subito</button>
    <div class="d-block text-center w-100 mb-4">
        <small class="text-center">Tasse incluse. <a href="/spedizione" class="colorPrimary">Spese di spedizione</a> calcolata nel checkout.</small>
    </div>
	<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>

	<input type="hidden" name="add-to-cart" value="<?php echo absint( $product->get_id() ); ?>" />
	<input type="hidden" name="product_id" value="<?php echo absint( $product->get_id() ); ?>" />
	<input type="hidden" name="variation_id" class="variation_id" value="0" />
</div>