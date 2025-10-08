<?php
/**
 * My Account Dashboard
 * 
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
$customer_orders = wc_get_orders( array(
    'customer' => get_current_user_id(),
    'limit' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
) );
?>

<div class="feri-account-dashboard"> 
    
    <!-- Welcome Section -->
    <div class="feri-welcome-section">
        <div class="welcome-content">
            <h1 class="welcome-title">
                <?php printf( __( 'Ciao %s!', 'textdomain' ), esc_html( $current_user->display_name ) ); ?>
            </h1>
            <p class="welcome-subtitle">
                <?php _e( 'Benvenuto nel tuo account. Da qui puoi gestire i tuoi ordini, indirizzi e dettagli account.', 'textdomain' ); ?>
            </p>
        </div> 
    </div>

    <!-- Quick Stats -->
    <div class="feri-quick-stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-bag-check"></i>
            </div>
            <div class="stat-content">
                <span class="stat-value"><?php echo count( wc_get_orders( array( 'customer' => get_current_user_id() ) ) ); ?></span>
                <span class="stat-label"><?php _e( 'Ordini Totali', 'textdomain' ); ?></span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-heart"></i>
            </div>
            <div class="stat-content">
                <span class="stat-value">
                    <?php 
                    $wishlist_count = 0;
                    if ( function_exists( 'YITH_WCWL' ) ) {
                        $wishlist_count = YITH_WCWL()->count_products();
                    }
                    echo $wishlist_count;
                    ?>
                </span>
                <span class="stat-label"><?php _e( 'Wishlist', 'textdomain' ); ?></span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-geo-alt"></i>
            </div>
            <div class="stat-content">
                <span class="stat-value">
                    <?php 
                    $addresses = 0;
                    if ( wc_get_account_formatted_address( 'billing' ) || wc_get_account_formatted_address( 'shipping' ) ) {
                        $addresses = wc_get_account_formatted_address( 'billing' ) ? 1 : 0;
                        $addresses += wc_get_account_formatted_address( 'shipping' ) ? 1 : 0;
                    }
                    echo $addresses;
                    ?>
                </span>
                <span class="stat-label"><?php _e( 'Indirizzi', 'textdomain' ); ?></span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-content">
                <span class="stat-value">
                    <?php 
                    $last_order = wc_get_orders( array(
                        'customer' => get_current_user_id(),
                        'limit' => 1,
                        'orderby' => 'date',
                        'order' => 'DESC',
                    ) );
                    echo $last_order ? human_time_diff( strtotime( $last_order[0]->get_date_created() ), current_time( 'timestamp' ) ) : __( 'Mai', 'textdomain' );
                    ?>
                </span>
                <span class="stat-label"><?php _e( 'Ultimo Ordine', 'textdomain' ); ?></span>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <?php if ( $customer_orders ) : ?>
        <div class="feri-dashboard-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-clock-history"></i>
                    <?php _e( 'Ordini Recenti', 'textdomain' ); ?>
                </h2>
                <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="section-link">
                    <?php _e( 'Vedi tutti', 'textdomain' ); ?>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="recent-orders-grid">
                <?php foreach ( $customer_orders as $customer_order ) : 
                    $order = wc_get_order( $customer_order );
                    $item_count = $order->get_item_count();
                ?>
                    <div class="order-card">
                        <div class="order-header">
                            <span class="order-number">#<?php echo $order->get_order_number(); ?></span>
                            <span class="order-status status-<?php echo esc_attr( $order->get_status() ); ?>">
                                <?php echo wc_get_order_status_name( $order->get_status() ); ?>
                            </span>
                        </div>
                        
                        <div class="order-details">
                            <div class="order-info">
                                <i class="bi bi-calendar3"></i>
                                <span><?php echo wc_format_datetime( $order->get_date_created() ); ?></span>
                            </div>
                            <div class="order-info">
                                <i class="bi bi-box"></i>
                                <span><?php echo sprintf( _n( '%s prodotto', '%s prodotti', $item_count, 'textdomain' ), $item_count ); ?></span>
                            </div>
                            <div class="order-info">
                                <i class="bi bi-credit-card"></i>
                                <span><?php echo $order->get_formatted_order_total(); ?></span>
                            </div>
                        </div>
                        
                        <div class="order-actions">
                            <a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="btn-view-order">
                                <?php _e( 'Dettagli', 'textdomain' ); ?>
                            </a>
                            <?php if ( $order->has_status( 'completed' ) && $order->is_download_permitted() ) : ?>
                                <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'downloads' ) ); ?>" class="btn-download">
                                    <i class="bi bi-download"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else : ?>
        <div class="feri-empty-state">
            <i class="bi bi-bag-x empty-icon"></i>
            <h3><?php _e( 'Nessun ordine ancora', 'textdomain' ); ?></h3>
            <p><?php _e( 'Quando effettuerai un ordine, apparirà qui.', 'textdomain' ); ?></p>
            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-primary">
                <?php _e( 'Vai allo Shop', 'textdomain' ); ?>
            </a>
        </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="feri-quick-actions">
        <h2 class="section-title">
            <i class="bi bi-lightning"></i>
            <?php _e( 'Azioni Rapide', 'textdomain' ); ?>
        </h2>
        
        <div class="actions-grid">
            <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>" class="action-card">
                <i class="bi bi-geo-alt"></i>
                <span><?php _e( 'Gestisci Indirizzi', 'textdomain' ); ?></span>
            </a>
            
            <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>" class="action-card">
                <i class="bi bi-person-gear"></i>
                <span><?php _e( 'Modifica Profilo', 'textdomain' ); ?></span>
            </a>
            
            <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'payment-methods' ) ); ?>" class="action-card">
                <i class="bi bi-credit-card-2-back"></i>
                <span><?php _e( 'Metodi di Pagamento', 'textdomain' ); ?></span>
            </a>
            
            <?php if ( function_exists( 'YITH_WCWL' ) ) : ?>
                <a href="<?php echo esc_url( YITH_WCWL()->get_wishlist_url() ); ?>" class="action-card">
                    <i class="bi bi-heart"></i>
                    <span><?php _e( 'La mia Wishlist', 'textdomain' ); ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>

</div>