<?php
/**
 * Orders
 * 
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$customer_orders = get_posts( array(
    'numberposts' => -1,
    'meta_key'    => '_customer_user',
    'meta_value'  => get_current_user_id(),
    'post_type'   => wc_get_order_types(),
    'post_status' => array_keys( wc_get_order_statuses() ),
) );

$has_orders = count( $customer_orders ) > 0;
?>

<div class="feri-account-orders">
    
    <!-- Page Header -->
    <div class="feri-page-header">
        <h1 class="page-title">
            <i class="bi bi-bag-check"></i>
            <?php _e( 'I Miei Ordini', 'textdomain' ); ?>
        </h1>
        <p class="page-subtitle">
            <?php _e( 'Visualizza e gestisci tutti i tuoi ordini passati e presenti.', 'textdomain' ); ?>
        </p>
    </div>

    <?php if ( $has_orders ) : ?>
        
        <!-- Filters -->
        <div class="feri-orders-filters">
            <div class="filter-group">
                <label><?php _e( 'Filtra per stato:', 'textdomain' ); ?></label>
                <select id="orderStatusFilter" class="filter-select">
                    <option value=""><?php _e( 'Tutti gli stati', 'textdomain' ); ?></option>
                    <?php foreach ( wc_get_order_statuses() as $status_key => $status_label ) : ?>
                        <option value="<?php echo esc_attr( $status_key ); ?>"><?php echo esc_html( $status_label ); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label><?php _e( 'Ordina per:', 'textdomain' ); ?></label>
                <select id="orderSortBy" class="filter-select">
                    <option value="date-desc"><?php _e( 'Data (più recenti)', 'textdomain' ); ?></option>
                    <option value="date-asc"><?php _e( 'Data (più vecchi)', 'textdomain' ); ?></option>
                    <option value="total-desc"><?php _e( 'Totale (più alto)', 'textdomain' ); ?></option>
                    <option value="total-asc"><?php _e( 'Totale (più basso)', 'textdomain' ); ?></option>
                </select>
            </div>
            
            <div class="filter-group search-group">
                <input type="text" id="orderSearch" class="filter-search" placeholder="<?php esc_attr_e( 'Cerca ordine...', 'textdomain' ); ?>">
                <i class="bi bi-search"></i>
            </div>
        </div>

        <!-- Orders List -->
        <div class="feri-orders-list" id="ordersList">
            <?php
            foreach ( $customer_orders as $customer_order ) :
                $order = wc_get_order( $customer_order );
                $order_id = $order->get_id();
                $item_count = $order->get_item_count() - $order->get_item_count_refunded();
            ?>
                <div class="order-item" data-status="<?php echo esc_attr( 'wc-' . $order->get_status() ); ?>" data-total="<?php echo esc_attr( $order->get_total() ); ?>" data-date="<?php echo esc_attr( $order->get_date_created()->date( 'Y-m-d' ) ); ?>">
                    
                    <!-- Order Header -->
                    <div class="order-item-header">
                        <div class="order-main-info">
                            <h3 class="order-number">
                                <?php echo _x( 'Ordine #', 'hash before order number', 'textdomain' ) . $order->get_order_number(); ?>
                            </h3>
                            <span class="order-date">
                                <i class="bi bi-calendar3"></i>
                                <?php echo wc_format_datetime( $order->get_date_created() ); ?>
                            </span>
                        </div>
                        <div class="order-status-badge status-<?php echo esc_attr( $order->get_status() ); ?>">
                            <?php echo wc_get_order_status_name( $order->get_status() ); ?>
                        </div>
                    </div>

                    <!-- Order Products -->
                    <div class="order-products">
                        <?php
                        $items = $order->get_items();
                        $visible_items = array_slice( $items, 0, 3 );
                        
                        foreach ( $visible_items as $item_id => $item ) :
                            $product = $item->get_product();
                            if ( $product ) :
                        ?>
                            <div class="order-product">
                                <div class="product-image">
                                    <?php echo $product->get_image( 'thumbnail' ); ?>
                                </div>
                                <div class="product-details">
                                    <h4 class="product-name"><?php echo $item->get_name(); ?></h4>
                                    <span class="product-quantity">Qtà: <?php echo $item->get_quantity(); ?></span>
                                </div>
                            </div>
                        <?php
                            endif;
                        endforeach;
                        
                        $remaining_items = count( $items ) - 3;
                        if ( $remaining_items > 0 ) :
                        ?>
                            <div class="order-product more-items">
                                <span>+<?php echo $remaining_items; ?> <?php echo _n( 'altro prodotto', 'altri prodotti', $remaining_items, 'textdomain' ); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Order Footer -->
                    <div class="order-item-footer">
                        <div class="order-summary">
                            <div class="summary-item">
                                <span class="summary-label"><?php _e( 'Prodotti:', 'textdomain' ); ?></span>
                                <span class="summary-value"><?php echo $item_count; ?></span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label"><?php _e( 'Spedizione:', 'textdomain' ); ?></span>
                                <span class="summary-value"><?php echo $order->get_shipping_to_display(); ?></span>
                            </div>
                            <div class="summary-item total">
                                <span class="summary-label"><?php _e( 'Totale:', 'textdomain' ); ?></span>
                                <span class="summary-value"><?php echo $order->get_formatted_order_total(); ?></span>
                            </div>
                        </div>
                        
                        <div class="order-actions">
                            <?php
                            $actions = wc_get_account_orders_actions( $order );
                            
                            if ( ! empty( $actions ) ) {
                                foreach ( $actions as $key => $action ) {
                                    $class = 'btn-order-action';
                                    if ( $key === 'view' ) {
                                        $class .= ' btn-primary';
                                    }
                                    echo '<a href="' . esc_url( $action['url'] ) . '" class="' . esc_attr( $class ) . '">' . esc_html( $action['name'] ) . '</a>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                    
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- No Results Message -->
        <div class="feri-no-results" id="noResultsMessage" style="display: none;">
            <i class="bi bi-search"></i>
            <h3><?php _e( 'Nessun ordine trovato', 'textdomain' ); ?></h3>
            <p><?php _e( 'Prova a modificare i filtri di ricerca.', 'textdomain' ); ?></p>
        </div>

    <?php else : ?>
        
        <!-- Empty State -->
        <div class="feri-empty-state">
            <i class="bi bi-bag-x empty-icon"></i>
            <h3><?php _e( 'Non hai ancora effettuato ordini', 'textdomain' ); ?></h3>
            <p><?php _e( 'Quando effettuerai il tuo primo ordine, apparirà qui.', 'textdomain' ); ?></p>
            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-primary">
                <?php _e( 'Inizia lo Shopping', 'textdomain' ); ?>
            </a>
        </div>
        
    <?php endif; ?>
    
</div>