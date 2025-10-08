<?php
/**
 * View Order
 * 
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$order_id = absint( $order_id );
$order = wc_get_order( $order_id );

if ( ! $order || ! current_user_can( 'view_order', $order_id ) ) {
    echo '<div class="woocommerce-error">' . __( 'Ordine non valido.', 'textdomain' ) . '</div>';
    return;
}

$order_items = $order->get_items();
$show_purchase_note = $order->has_status( apply_filters( 'woocommerce_purchase_note_order_statuses', array( 'completed', 'processing' ) ) );
?>

<div class="feri-view-order">
    
    <!-- Back Button -->
    <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="feri-back-link">
        <i class="bi bi-arrow-left"></i>
        <?php _e( 'Torna agli ordini', 'textdomain' ); ?>
    </a>
    
    <!-- Order Header -->
    <div class="feri-order-header">
        <div class="order-header-main">
            <h1 class="order-title">
                <?php printf( __( 'Ordine #%s', 'textdomain' ), $order->get_order_number() ); ?>
            </h1>
            <div class="order-meta">
                <span class="order-date">
                    <i class="bi bi-calendar3"></i>
                    <?php echo wc_format_datetime( $order->get_date_created() ); ?>
                </span>
                <span class="order-status status-<?php echo esc_attr( $order->get_status() ); ?>">
                    <?php echo wc_get_order_status_name( $order->get_status() ); ?>
                </span>
            </div>
        </div>
        <div class="order-header-actions">
            <button onclick="window.print()" class="btn-action print-order">
                <i class="bi bi-printer"></i>
                <?php _e( 'Stampa', 'textdomain' ); ?>
            </button>
            <?php if ( $order->get_billing_email() ) : ?>
                <a href="mailto:<?php echo esc_attr( $order->get_billing_email() ); ?>?subject=<?php echo esc_attr( sprintf( __( 'Ordine #%s', 'textdomain' ), $order->get_order_number() ) ); ?>" class="btn-action">
                    <i class="bi bi-envelope"></i>
                    <?php _e( 'Email', 'textdomain' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Order Details Grid -->
    <div class="feri-order-details-grid">
        
        <!-- Products Section -->
        <div class="order-section order-products-section">
            <h2 class="section-title">
                <i class="bi bi-box"></i>
                <?php _e( 'Prodotti Ordinati', 'textdomain' ); ?>
            </h2>
            
            <div class="order-products-list">
                <?php foreach ( $order_items as $item_id => $item ) :
                    $product = $item->get_product();
                    $is_visible = $product && $product->is_visible();
                    $product_permalink = apply_filters( 'woocommerce_order_item_permalink', $is_visible ? $product->get_permalink( $item ) : '', $item, $order );
                ?>
                    <div class="order-product-item">
                        <div class="product-image">
                            <?php
                            $thumbnail = $product ? apply_filters( 'woocommerce_order_item_thumbnail', $product->get_image( 'thumbnail', array( 'class' => 'order-product-img' ) ), $item ) : '';
                            
                            if ( $is_visible && $product_permalink ) {
                                printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail );
                            } else {
                                echo $thumbnail;
                            }
                            ?>
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-name">
                                <?php
                                if ( $is_visible && $product_permalink ) {
                                    printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), esc_html( $item->get_name() ) );
                                } else {
                                    echo esc_html( $item->get_name() );
                                }
                                ?>
                            </h3>
                            
                            <?php
                            // Meta data
                            wc_display_item_meta( $item );
                            
                            // SKU
                            if ( $product && $product->get_sku() ) {
                                echo '<div class="product-sku">SKU: ' . esc_html( $product->get_sku() ) . '</div>';
                            }
                            ?>
                            
                            <div class="product-quantity">
                                <?php
                                $qty = $item->get_quantity();
                                $refunded_qty = $order->get_qty_refunded_for_item( $item_id );
                                
                                if ( $refunded_qty ) {
                                    $qty_display = '<del>' . esc_html( $qty ) . '</del> <ins>' . esc_html( $qty - ( $refunded_qty * -1 ) ) . '</ins>';
                                } else {
                                    $qty_display = esc_html( $qty );
                                }
                                
                                echo sprintf( __( 'Quantità: %s', 'textdomain' ), $qty_display );
                                ?>
                            </div>
                        </div>
                        
                        <div class="product-total">
                            <?php echo $order->get_formatted_line_subtotal( $item ); ?>
                        </div>
                    </div>
                    
                    <?php if ( $show_purchase_note && $purchase_note = $product->get_purchase_note() ) : ?>
                        <div class="product-purchase-note">
                            <i class="bi bi-info-circle"></i>
                            <?php echo wpautop( do_shortcode( wp_kses_post( $purchase_note ) ) ); ?>
                        </div>
                    <?php endif; ?>
                    
                <?php endforeach; ?>
            </div>
            
            <!-- Order Totals -->
            <div class="order-totals">
                <table>
                    <tbody>
                        <tr class="subtotal">
                            <th><?php _e( 'Subtotale:', 'textdomain' ); ?></th>
                            <td><?php echo $order->get_subtotal_to_display(); ?></td>
                        </tr>
                        
                        <?php if ( $order->get_shipping_total() > 0 ) : ?>
                            <tr class="shipping">
                                <th><?php _e( 'Spedizione:', 'textdomain' ); ?></th>
                                <td><?php echo $order->get_shipping_to_display(); ?></td>
                            </tr>
                        <?php endif; ?>
                        
                        <?php foreach ( $order->get_tax_totals() as $code => $tax ) : ?>
                            <tr class="tax">
                                <th><?php echo esc_html( $tax->label ); ?>:</th>
                                <td><?php echo wp_kses_post( $tax->formatted_amount ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if ( $order->get_discount_total() > 0 ) : ?>
                            <tr class="discount">
                                <th><?php _e( 'Sconto:', 'textdomain' ); ?></th>
                                <td>-<?php echo $order->get_discount_to_display(); ?></td>
                            </tr>
                        <?php endif; ?>
                        
                        <tr class="total">
                            <th><?php _e( 'Totale:', 'textdomain' ); ?></th>
                            <td><?php echo $order->get_formatted_order_total(); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="order-section order-customer-section">
            <h2 class="section-title">
                <i class="bi bi-person"></i>
                <?php _e( 'Dettagli Cliente', 'textdomain' ); ?>
            </h2>
            
            <div class="customer-details">
                <!-- Billing Address -->
                <div class="address-block">
                    <h3><?php _e( 'Indirizzo di Fatturazione', 'textdomain' ); ?></h3>
                    <address>
                        <?php echo wp_kses_post( $order->get_formatted_billing_address( __( 'N/A', 'textdomain' ) ) ); ?>
                        
                        <?php if ( $order->get_billing_phone() ) : ?>
                            <div class="contact-info">
                                <i class="bi bi-telephone"></i>
                                <?php echo esc_html( $order->get_billing_phone() ); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ( $order->get_billing_email() ) : ?>
                            <div class="contact-info">
                                <i class="bi bi-envelope"></i>
                                <?php echo esc_html( $order->get_billing_email() ); ?>
                            </div>
                        <?php endif; ?>
                    </address>
                </div>
                
                <!-- Shipping Address -->
                <?php if ( $order->get_shipping_address_1() ) : ?>
                    <div class="address-block">
                        <h3><?php _e( 'Indirizzo di Spedizione', 'textdomain' ); ?></h3>
                        <address>
                            <?php echo wp_kses_post( $order->get_formatted_shipping_address( __( 'N/A', 'textdomain' ) ) ); ?>
                        </address>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Payment & Shipping Info -->
        <div class="order-section order-info-section">
            <h2 class="section-title">
                <i class="bi bi-truck"></i>
                <?php _e( 'Informazioni Ordine', 'textdomain' ); ?>
            </h2>
            
            <div class="order-info-details">
                <!-- Payment Method -->
                <div class="info-block">
                    <h3><?php _e( 'Metodo di Pagamento', 'textdomain' ); ?></h3>
                    <p>
                        <?php echo wp_kses_post( $order->get_payment_method_title() ); ?>
                        <?php if ( $order->get_transaction_id() ) : ?>
                            <br><small><?php _e( 'ID Transazione:', 'textdomain' ); ?> <?php echo esc_html( $order->get_transaction_id() ); ?></small>
                        <?php endif; ?>
                    </p>
                </div>
                
                <!-- Shipping Method -->
                <?php if ( $order->get_shipping_method() ) : ?>
                    <div class="info-block">
                        <h3><?php _e( 'Metodo di Spedizione', 'textdomain' ); ?></h3>
                        <p><?php echo wp_kses_post( $order->get_shipping_method() ); ?></p>
                    </div>
                <?php endif; ?>
                
                <!-- Order Notes -->
                <?php if ( $order->get_customer_note() ) : ?>
                    <div class="info-block full-width">
                        <h3><?php _e( 'Note Ordine', 'textdomain' ); ?></h3>
                        <p class="order-note"><?php echo wp_kses_post( nl2br( $order->get_customer_note() ) ); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
    </div>

    <!-- Order Actions -->
    <?php
    $actions = wc_get_account_orders_actions( $order );
    
    if ( ! empty( $actions ) ) : ?>
        <div class="feri-order-actions">
            <h2 class="section-title">
                <i class="bi bi-lightning"></i>
                <?php _e( 'Azioni Disponibili', 'textdomain' ); ?>
            </h2>
            <div class="actions-list">
                <?php foreach ( $actions as $key => $action ) : ?>
                    <a href="<?php echo esc_url( $action['url'] ); ?>" class="btn-order-action <?php echo sanitize_html_class( $key ); ?>">
                        <?php echo esc_html( $action['name'] ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<style>
/* Print Styles */
@media print {
    .feri-back-link,
    .order-header-actions,
    .feri-order-actions,
    .feri-account-navigation,
    .feri-breadcrumb {
        display: none !important;
    }
    
    .feri-view-order {
        padding: 0;
    }
    
    .order-section {
        break-inside: avoid;
    }
}
</style>