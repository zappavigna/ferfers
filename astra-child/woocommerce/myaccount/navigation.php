<?php
/**
 * My Account Navigation
 * 
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_navigation' );

$current_user = wp_get_current_user();
/*
?>

<nav class="feri-account-navigation">
    
    <!-- User Profile Section -->
    <div class="feri-nav-profile"> 
        <div class="profile-info">
            <h3 class="profile-name"><?php echo esc_html( $current_user->display_name ); ?></h3>
            <p class="profile-email"><?php echo esc_html( $current_user->user_email ); ?></p>
        </div>
        <button class="mobile-nav-toggle" id="mobileNavToggle">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Navigation Menu -->
    <ul class="feri-nav-menu" id="accountNavMenu">
        <?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
            <li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); ?>">
                <a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" class="nav-link">
                    <span class="nav-icon">
                        <?php
                        // Icone personalizzate per ogni voce di menu
                        switch ( $endpoint ) {
                            case 'dashboard':
                                echo '<i class="bi bi-speedometer2"></i>';
                                break;
                            case 'orders':
                                echo '<i class="bi bi-bag-check"></i>';
                                break;
                            case 'downloads':
                                echo '<i class="bi bi-download"></i>';
                                break;
                            case 'edit-address':
                                echo '<i class="bi bi-geo-alt"></i>';
                                break;
                            case 'edit-account':
                                echo '<i class="bi bi-person-gear"></i>';
                                break;
                            case 'customer-logout':
                                echo '<i class="bi bi-box-arrow-right"></i>';
                                break;
                            case 'payment-methods':
                                echo '<i class="bi bi-credit-card"></i>';
                                break;
                            case 'subscriptions':
                                echo '<i class="bi bi-arrow-repeat"></i>';
                                break;
                            default:
                                echo '<i class="bi bi-circle"></i>';
                                break;
                        }
                        ?>
                    </span>
                    <span class="nav-label"><?php echo esc_html( $label ); ?></span>
                    
                    <?php 
                    // Badge per notifiche (es. ordini in sospeso)
                    if ( $endpoint === 'orders' ) {
                        $pending_orders = wc_get_orders( array(
                            'customer' => get_current_user_id(),
                            'status' => array( 'wc-pending', 'wc-processing' ),
                            'limit' => -1,
                            'return' => 'ids'
                        ) );
                        
                        if ( count( $pending_orders ) > 0 ) {
                            echo '<span class="nav-badge">' . count( $pending_orders ) . '</span>';
                        }
                    }
                    ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Additional Links -->
    <div class="feri-nav-extras">
        <div class="nav-divider"></div>
        
        <ul class="feri-nav-menu nav-menu-secondary">
            <li>
                <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="nav-link">
                    <span class="nav-icon"><i class="bi bi-shop"></i></span>
                    <span class="nav-label"><?php _e( 'Torna allo Shop', 'textdomain' ); ?></span>
                </a>
            </li>
            
            <?php if ( function_exists( 'YITH_WCWL' ) ) : ?>
                <li>
                    <a href="<?php echo esc_url( YITH_WCWL()->get_wishlist_url() ); ?>" class="nav-link">
                        <span class="nav-icon"><i class="bi bi-heart"></i></span>
                        <span class="nav-label"><?php _e( 'Wishlist', 'textdomain' ); ?></span>
                        <?php 
                        $wishlist_count = YITH_WCWL()->count_products();
                        if ( $wishlist_count > 0 ) {
                            echo '<span class="nav-badge">' . $wishlist_count . '</span>';
                        }
                        ?>
                    </a>
                </li>
            <?php endif; ?>
            
            <li>
                <a href="<?php echo esc_url( home_url( '/contatti' ) ); ?>" class="nav-link">
                    <span class="nav-icon"><i class="bi bi-headset"></i></span>
                    <span class="nav-label"><?php _e( 'Assistenza', 'textdomain' ); ?></span>
                </a>
            </li>
        </ul>
    </div>
    
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); */?>


<div class="feri-account-content">
    <div class="feri-quick-actions">  
        <div class="actions-grid">
            <a href="https://ferifers.francescozappavigna.it/mio-account/" class="action-card">
                <i class="bi bi-speedometer2"></i></i>
                <span>Bacheca</span>
            </a> 

            <a href="https://ferifers.francescozappavigna.it/mio-account/ordini/" class="action-card">
                <i class="bi bi-person-gear"></i>
                <span>Ordini</span>
            </a>
            
            <a href="https://ferifers.francescozappavigna.it/mio-account/edit-address/" class="action-card">
                <i class="bi bi-geo-alt"></i> 
                <span>Indirizzi</span>
            </a>
            
            <a href="https://ferifers.francescozappavigna.it/mio-account/edit-account/" class="action-card">
                <i class="bi bi-person-gear"></i>
                <span>Modifica Account</span>
            </a>
            
            <a href="https://ferifers.francescozappavigna.it/mio-account/payment-methods/" class="action-card">
                <i class="bi bi-credit-card-2-back"></i>
                <span>Metodi di Pagamento</span>
            </a>

            <a href="https://ferifers.francescozappavigna.it/mio-account/customer-logout/" class="action-card">
                <i class="bi bi-box-arrow-right"></i>
                <span>Esci</span>
            </a>
        </div>
    </div>
</div>