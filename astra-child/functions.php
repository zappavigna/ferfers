<?php
/**
 * Funzioni e definizioni del tema Astra Child
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package FeriFers
 */

// =========================================================================
// === 1. ENQUEUE SCRIPT & STYLES E LOCALIZZAZIONE =========================
// =========================================================================

function feri_enqueue_scripts() {
    // Carica lo stile del tema genitore (Astra)
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );

    // Carica gli stili personalizzati del child theme
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'parent-style' ) );
    
    // Librerie esterne
    wp_enqueue_style( 'bootstrap-css', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css' );
    wp_enqueue_style( 'owl-carousel-css', get_stylesheet_directory_uri() . '/assets/css/owl.carousel.min.css' ); 
    wp_enqueue_style( 'custom-style', get_stylesheet_directory_uri() . '/assets/css/custom.css', array(), '1.0.7' );
    wp_enqueue_script('ferifers-fontawesome', get_stylesheet_directory_uri() . '/assets/fontawesome/js/all.min.js', array(), '6.5.2', true);
    
    // Script
    wp_enqueue_script( 'jquery' );
    wp_enqueue_script( 'bootstrap-js', get_stylesheet_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'owl-carousel-js', get_stylesheet_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'custom-js', get_stylesheet_directory_uri() . '/assets/js/custom.js', array(), '1.0.2', true ); 

    // Localizzazione per AJAX e dati del Mega Menu
    if ( class_exists( 'WooCommerce' ) ) {
        wp_localize_script( 'custom-js', 'feri_ajax', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'feri_ajax_nonce' ),
        ));
        wp_localize_script('custom-js', 'feri_mega_menu', array(
            'categories' => feri_get_product_categories_for_mega_menu(),
            'shop_url' => get_permalink(wc_get_page_id('shop')),
        ));
    }
    if ( is_woocommerce() && ( is_shop() || is_product_category() || is_product_tag() ) ) {

        // 1. Carica il CSS di Splide.js
        wp_enqueue_style('splide-css',get_stylesheet_directory_uri() . '/assets/css/splide.min.css',array(),'4.1.4' );

        // 2. Carica il JavaScript di Splide.js
        wp_enqueue_script('splide-js',get_stylesheet_directory_uri() . '/assets/js/splide.min.js',array(),'4.1.4', true);

        // 3. Carica il nostro file JS di inizializzazione (lo creiamo nello step 4)
        wp_enqueue_script('splide-init',get_stylesheet_directory_uri() . '/assets/js/splide-init.js',array( 'splide-js' ), '1.0',true);
    }
    // Carica stili e script solo nelle pagine My Account
    if ( is_account_page() ) {
        wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css', array(), '1.11.0' );
        wp_enqueue_style( 'feri-myaccount-styles', get_stylesheet_directory_uri() . '/assets/css/feri-myaccount-styles.css', array(), time() );
        wp_enqueue_script( 'feri-myaccount-scripts', get_stylesheet_directory_uri() . '/assets/js/feri-myaccount-scripts.js', array('jquery'), time(), true );
    }

	 if (is_page_template('page-login.php') || is_page_template('page-register.php')) {
        
        // CSS principale per auth
        wp_enqueue_style('feri-auth-styles', get_stylesheet_directory_uri() . '/assets/css/feri-auth-styles.css',array(),'1.0.0');
        
        // JavaScript per auth
        wp_enqueue_script('feri-auth-scripts',get_stylesheet_directory_uri() . '/assets/js/feri-auth-scripts.js',array('jquery'),'1.0.0',true);
	}

}
add_action( 'wp_enqueue_scripts', 'feri_enqueue_scripts' );

/**
 * Aggiungi body classes personalizzate
 */
add_filter('body_class', 'feri_auth_body_classes');
function feri_auth_body_classes($classes) {
    if (is_page_template('page-login.php')) {
        $classes[] = 'feri-auth-page';
        $classes[] = 'feri-login-page-template';
    }
    
    if (is_page_template('page-register.php')) {
        $classes[] = 'feri-auth-page';
        $classes[] = 'feri-register-page-template';
    }
    
    return $classes;
}
// =========================================================================
// === 2. SETUP TEMA E GESTIONE WOOCOMMERCE ================================
// =========================================================================

function feri_theme_setup() {
    add_theme_support( 'woocommerce' );
    register_nav_menus(array(
        'primary-menu' => __('Menu Principale', 'textdomain'),
        'secondary-menu' => __('Menu Secondario', 'textdomain'),
        'mobile-menu' => __('Menu Mobile', 'textdomain'),
    ));
    add_image_size( 'feri-product-thumb', 300, 300, true );
    add_image_size( 'feri-product-search', 80, 80, true );
}
add_action( 'after_setup_theme', 'feri_theme_setup' );

// Abilita il caricamento di file SVG nella libreria media.
function feri_allow_svg_upload( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'feri_allow_svg_upload' );

// Visualizza correttamente l'anteprima degli SVG nella libreria media.
function feri_fix_svg_thumb_display() {
    echo '<style>
        td.media-icon img[src$=".svg"], img[src$=".svg"].attachment-post-thumbnail {
            width: 100% !important;
            height: auto !important;
        }
    </style>';
}
add_action( 'admin_head', 'feri_fix_svg_thumb_display' );

// Personalizza i titoli delle pagine account
function feri_custom_account_endpoint_titles( $title, $endpoint ) {
    switch ( $endpoint ) {
        case 'orders': return 'I Miei Ordini';
        case 'edit-address': return 'I Miei Indirizzi';
        case 'edit-account': return 'Dettagli Account';
        case 'dashboard': return 'Dashboard';
    }
    return $title;
}
add_filter( 'woocommerce_endpoint_page_title', 'feri_custom_account_endpoint_titles', 10, 2 );

// Modifica l'ordine delle voci del menu account
function feri_account_menu_order( $menuOrder ) {
    return array(
        'dashboard' => __( 'Dashboard', 'woocommerce' ),
        'orders' => __( 'Ordini', 'woocommerce' ),
        'edit-address' => __( 'Indirizzi', 'woocommerce' ),
        'edit-account' => __( 'Dettagli Account', 'woocommerce' ),
        'customer-logout' => __( 'Esci', 'woocommerce' ),
    );
}
add_filter( 'woocommerce_account_menu_items', 'feri_account_menu_order' );

// Shortcode per mostrare la dashboard account
function feri_account_dashboard_shortcode() {
    if ( ! is_user_logged_in() ) {
        return '<p>' . __('Devi effettuare il login per vedere questa pagina.', 'textdomain') . '</p>';
    }
    ob_start();
    wc_get_template( 'myaccount/dashboard.php' );
    return ob_get_clean();
}
add_shortcode( 'feri_account_dashboard', 'feri_account_dashboard_shortcode' );

// Aggiungi classi personalizzate al body
function feri_body_classes( $classes ) {
    $classes[] = (is_front_page() || is_home()) ? 'home-page header-transparent' : 'inner-page header-solid';
    if ( wp_is_mobile() ) $classes[] = 'is-mobile';
    return array_unique( $classes );
}
add_filter( 'body_class', 'feri_body_classes' );

// Disabilita il redirect del carrello dopo l'aggiunta di un prodotto
add_filter( 'woocommerce_add_to_cart_redirect', '__return_false' );

// Imposta il threshold per le variazioni del prodotto
function feri_wc_ajax_variation_threshold() {
    return 50;
}
add_filter('woocommerce_ajax_variation_threshold', 'feri_wc_ajax_variation_threshold', 10, 2);


// =========================================================================
// === 3. FUNZIONI E WALKER PER HEADER E MENU ==============================
// =========================================================================

function feri_render_search_icon() {
    ?>
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M17 17L22 22M19.5 10.75C19.5 15.5825 15.5825 19.5 10.75 19.5C5.91751 19.5 2 15.5825 2 10.75C2 5.91751 5.91751 2 10.75 2C15.5825 2 19.5 5.91751 19.5 10.75Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <?php
}

function feri_render_cart_section() {
    if (!class_exists('WooCommerce')) return;
    $cart_count = WC()->cart->get_cart_contents_count();
    ?>
    <div class="header-cart-wrapper">
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>"
           class="header-icon cart-icon"
           id="cartDropdownToggle"
           title="<?php esc_attr_e('Carrello', 'textdomain'); ?>"
           aria-haspopup="true" aria-expanded="false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 10V6C8 3.79086 9.79086 2 12 2C14.2091 2 16 3.79086 16 6V9.6888M5 22H19C20.1046 22 21 21.1046 21 20V9C21 7.89543 20.1046 7 19 7H5C3.89543 7 3 7.89543 3 9V20C3 21.1046 3.89543 22 5 22Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <?php if ($cart_count > 0) : ?>
                <span class="cart-count"><?php echo esc_html($cart_count); ?></span>
            <?php endif; ?>
        </a>
        <div class="cart-dropdown" id="cartDropdown">
            <div class="cart-dropdown-inner">
                <?php feri_render_cart_dropdown_content(); ?>
            </div>
        </div>
    </div>
    <?php
}

function feri_render_account_section() {
    if (!class_exists('WooCommerce')) return;
    $is_logged_in = is_user_logged_in();
    $account_title = $is_logged_in ? esc_attr__('Il mio account', 'textdomain') : esc_attr__('Accedi', 'textdomain');
    $account_url = wc_get_page_permalink('myaccount');
    ?>
    <div class="header-account-wrapper">
        <a href="<?php echo esc_url($account_url); ?>"
           class="header-icon account-icon"
           title="<?php echo $account_title; ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 21H20C20 21 18.5 15 12 15C5.5 15 4 21 4 21Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </a>
        <?php if ($is_logged_in) : ?>
            <?php $current_user = wp_get_current_user(); ?>
            <div class="feri-account-dropdown">
                <div class="feri-dropdown-header">
                    <span class="user-name"><?php echo esc_html($current_user->display_name); ?></span>
                    <span class="user-email"><?php echo esc_html($current_user->user_email); ?></span>
                </div>
                <ul class="feri-account-menu">
                    <li><a href="<?php echo esc_url(wc_get_account_endpoint_url('dashboard')); ?>">Dashboard</a></li>
                    <li><a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">I miei ordini</a></li>
                    <li><a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-address')); ?>">Indirizzi</a></li>
                    <li><a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-account')); ?>">Dettagli account</a></li>
                    <li class="separator"></li>
                    <li><a href="<?php echo esc_url(wc_logout_url()); ?>">Esci</a></li>
                </ul>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

function feri_render_language_selector() {
    if (function_exists('pll_the_languages')) {
        $languages = pll_the_languages(array('raw' => 1));
        $current_lang = pll_current_language();
        $lang_count = count($languages);
        $i = 0;
        echo '<div class="language-switch">';
        foreach ($languages as $lang) {
            $i++;
            echo '<a href="' . esc_url($lang['url']) . '" class="' . ($lang['slug'] === $current_lang ? 'active' : '') . '">';
            echo strtoupper(esc_html($lang['slug']));
            echo '</a>';
            if ($i < $lang_count) {
                echo '<span class="language-divider">|</span>';
            }
        }
        echo '</div>';
    } elseif (function_exists('icl_get_languages')) {
        $languages = icl_get_languages('skip_missing=0&orderby=code');
        if (!empty($languages)) {
            $lang_count = count($languages);
            $i = 0;
            echo '<div class="language-switch">';
            foreach ($languages as $l) {
                $i++;
                echo '<a href="' . esc_url($l['url']) . '" class="' . ($l['active'] ? 'active' : '') . '">';
                echo strtoupper(esc_html($l['language_code']));
                echo '</a>';
                if ($i < $lang_count) {
                    echo '<span class="language-divider">|</span>';
                }
            }
            echo '</div>';
        }
    } else {
        echo '<div class="language-switch">';
        echo '<a href="#it" class="active">IT</a>';
        echo '<span class="language-divider">|</span>';
        echo '<a href="#en">EN</a>';
        echo '</div>';
    }
}

function feri_render_fullscreen_menu() {
    ?>
    <div class="fullscreen-menu" id="fullscreenMenu">
        <div class="menu-sidebar">
            <span class="menu-close" id="menuClose" role="button" tabindex="0" aria-label="Chiudi menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </span>
            
            <nav class="mobile-navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-menu',
                    'container' => false,
                    'menu_class' => 'mobile-menu',
                    'fallback_cb' => false,
                    'walker' => new Feri_Mobile_Menu_Walker_Expanded(),
                ));
                ?>
            </nav>
        </div>
    </div>
    <?php
}

function feri_render_search_modal() {
    ?>
    <div class="search-modal" id="searchModal">
        <span class="search-close-btn" id="searchCloseBtn" role="button" tabindex="0" aria-label="<?php esc_attr_e('Chiudi ricerca', 'textdomain'); ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <div class="search-modal-container">
            <div class="search-modal-content">
                <form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="ajax-search-form">
                    
                    <div class="search-input-wrapper">
                        <input type="text"
                               placeholder="<?php echo esc_attr__('Cerca nel nostro catalogo...', 'textdomain'); ?>"
                               name="s"
                               id="searchInput"
                               autocomplete="off">
                        
                        <button type="submit" class="search-modal-submit" aria-label="<?php esc_attr_e('Cerca', 'textdomain'); ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M15.7955 15.8111L21 21M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <?php if (class_exists('WooCommerce')) : ?>
                        <input type="hidden" name="post_type" value="product">
                    <?php endif; ?>

                    <div class="ajax-search-results" id="searchResults"></div>
                </form>
            </div>
        </div>
    </div>
    <?php
}

function feri_render_cart_dropdown_content() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }
    $cart_items = WC()->cart->get_cart();
    $cart_count = WC()->cart->get_cart_contents_count();
    
    if ( $cart_count > 0 ) : ?>
        <div class="cart-dropdown-header">
            <h4><?php echo sprintf( _n( '%s prodotto nel carrello', '%s prodotti nel carrello', $cart_count, 'textdomain' ), $cart_count ); ?></h4>
        </div>
        
        <div class="cart-dropdown-items">
            <?php foreach ( $cart_items as $cart_item_key => $cart_item ) :
                $_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
                
                if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) :
                    $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                    $product_name = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
                    $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
                    $product_price = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
                    ?>
                    
                    <div class="cart-dropdown-item" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">
                        <div class="item-image">
                            <?php if ( ! empty( $product_permalink ) ) : ?>
                                <a href="<?php echo esc_url( $product_permalink ); ?>">
                                    <?php echo $thumbnail; ?>
                                </a>
                            <?php else : ?>
                                <?php echo $thumbnail; ?>
                            <?php endif; ?>
                        </div>
                        
                        <div class="item-details">
                            <h5 class="item-name">
                                <?php if ( ! empty( $product_permalink ) ) : ?>
                                    <a href="<?php echo esc_url( $product_permalink ); ?>">
                                        <?php echo wp_kses_post( $product_name ); ?>
                                    </a>
                                <?php else : ?>
                                    <?php echo wp_kses_post( $product_name ); ?>
                                <?php endif; ?>
                            </h5>
                            
                            <div class="item-meta">
                                <span class="item-quantity"><?php echo $cart_item['quantity']; ?> x</span>
                                <span class="item-price"><?php echo $product_price; ?></span>
                            </div>
                        </div>
                        
                        <span href="#"
                           class="remove-item"
                           role="button"
                           tabindex="0"
                           aria-label="<?php esc_attr_e( 'Rimuovi questo prodotto', 'textdomain' ); ?>"
                           data-product_id="<?php echo esc_attr( $product_id ); ?>"
                           data-cart_item_key="<?php echo esc_attr( $cart_item_key ); ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        
        <div class="cart-dropdown-footer">
            <div class="cart-total">
                <span><?php esc_html_e( 'Totale:', 'textdomain' ); ?></span>
                <strong><?php wc_cart_totals_order_total_html(); ?></strong>
            </div>
            
            <div class="cart-actions">
                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn btn-secondary">
                    <?php esc_html_e( 'Vai al carrello', 'textdomain' ); ?>
                </a>
                <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-primary">
                    <?php esc_html_e( 'Acquista ora', 'textdomain' ); ?>
                </a>
            </div>
        </div>
        
    <?php else : ?>
        <div class="cart-empty">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 10V6C8 3.79086 9.79086 2 12 2C14.2091 2 16 3.79086 16 6V9.6888M5 22H19C20.1046 22 21 21.1046 21 20V9C21 7.89543 20.1046 7 19 7H5C3.89543 7 3 7.89543 3 9V20C3 21.1046 3.89543 22 5 22Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.3"/>
            </svg>
            <p><?php esc_html_e( 'Il carrello è vuoto', 'textdomain' ); ?></p>
            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn btn-primary">
                <?php esc_html_e( 'Inizia lo shopping', 'textdomain' ); ?>
            </a>
        </div>
    <?php endif;
}

// Classe per gestire il mega menu
class Feri_Mega_Menu_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        $has_children = in_array('menu-item-has-children', $classes);
        if ($has_children) {
            $classes[] = 'has-mega-menu';
        }
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        $id = apply_filters('nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';
        $output .= $indent . '<li' . $id . $class_names .'>';
        $attributes = ! empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) .'"' : '';
        $attributes .= ! empty($item->target) ? ' target="' . esc_attr($item->target) .'"' : '';
        $attributes .= ! empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) .'"' : '';
        $attributes .= ! empty($item->url) ? ' href="' . esc_attr($item->url) .'"' : '';
        if ($has_children) {
            $attributes .= ' data-mega-menu="true"';
        }
        $item_output = $args->before;
        $item_output .= '<a'. $attributes .'>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

// Classe per gestire il menu mobile
class Feri_Mobile_Menu_Walker_Expanded extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $classes = 'sub-menu';
        if ($depth === 0) {
            $classes .= ' first-level-submenu';
        } else {
            $classes .= ' deep-level-submenu level-' . ($depth + 1);
        }
        $output .= "\n$indent<ul class=\"$classes\" style=\"display: block;\">\n";
    }
    
    function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        $classes[] = 'menu-depth-' . $depth;
        $has_children = in_array('menu-item-has-children', $classes);
        if ($has_children) {
            $classes[] = 'has-dropdown';
            $classes[] = 'menu-open';
        }
        if (in_array('current-menu-item', $classes) || 
            in_array('current-menu-ancestor', $classes) || 
            in_array('current-menu-parent', $classes)) {
            $classes[] = 'active';
        }
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        $id = apply_filters('nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';
        $output .= $indent . '<li' . $id . $class_names .'>';
        $attributes = ! empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) .'"' : '';
        $attributes .= ! empty($item->target) ? ' target="' . esc_attr($item->target) .'"' : '';
        $attributes .= ! empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) .'"' : '';
        $attributes .= ! empty($item->url) ? ' href="' . esc_attr($item->url) .'"' : '';
        $attributes .= ' data-depth="' . $depth . '"';
        $item_output = $args->before;
        $item_output .= '<a'. $attributes .'>';
        if ($depth > 0) {
            $item_output .= '<span class="depth-indicator">';
            for ($i = 0; $i < $depth; $i++) {
                $item_output .= '–';
            }
            $item_output .= '</span> ';
        }
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        if ($has_children) {
            $item_output .= '<span class="submenu-toggle expanded" role="button" tabindex="0" aria-label="Toggle submenu"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></span>';
        }
        $item_output .= '</a>';
        $item_output .= $args->after;
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

// Ottieni le categorie prodotto per il mega menu
function feri_get_product_categories_for_mega_menu() {
    if (!class_exists('WooCommerce')) {
        return array();
    }
    $uncategorized_term = get_term_by('slug', 'senza-categoria', 'product_cat');
    if (!$uncategorized_term) {
        $uncategorized_term = get_term_by('slug', 'uncategorized', 'product_cat');
    }
    $exclude_ids = array();
    if ($uncategorized_term) {
        $exclude_ids[] = $uncategorized_term->term_id;
    }
    $categories = get_terms(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'parent' => 0,
        'exclude' => $exclude_ids,
    ));
    $category_data = array();
    foreach ($categories as $category) {
        $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
        $image_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : get_template_directory_uri() . '/assets/images/default-category.jpg';
        $subcategories = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
            'parent' => $category->term_id,
        ));
        $subcats_array = array();
        foreach ($subcategories as $subcat) {
            $subcats_array[] = array(
                'name' => $subcat->name,
                'url' => get_term_link($subcat),
                'count' => $subcat->count,
            );
        }
        $category_data[$category->slug] = array(
            'id' => $category->term_id,
            'name' => $category->name,
            'slug' => $category->slug,
            'url' => get_term_link($category),
            'image' => $image_url,
            'count' => $category->count,
            'description' => $category->description,
            'subcategories' => $subcats_array,
        );
    }
    return $category_data;
}


// =========================================================================
// === 4. HANDLER AJAX =====================================================
// =========================================================================

// Ricerca AJAX prodotti WooCommerce
function feri_ajax_search_products() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'feri_ajax_nonce' ) ) {
        wp_send_json_error( 'Nonce non valido' );
    }
    if ( ! isset( $_POST['search'] ) || empty( trim( $_POST['search'] ) ) ) {
        wp_send_json_success( array( 'html' => '' ) );
    }
    $search_term = sanitize_text_field( $_POST['search'] );
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 6,
        's' => $search_term,
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => '_stock_status',
                'value' => 'instock',
                'compare' => '=',
            ),
        ),
    );
    $query = new WP_Query( $args );
    ob_start();
    if ( $query->have_posts() ) {
        echo '<div class="search-results-grid">';
        while ( $query->have_posts() ) {
            $query->the_post();
            global $product;
            $image_url = wp_get_attachment_image_url( $product->get_image_id(), 'feri-product-search' );
            if ( ! $image_url ) {
                $image_url = wc_placeholder_img_src( 'feri-product-search' );
            }
            $categories = wp_get_post_terms( get_the_ID(), 'product_cat', array( 'fields' => 'names' ) );
            $category_name = ! empty( $categories ) ? $categories[0] : '';
            $on_sale = $product->is_on_sale();
            $is_new = ( time() - strtotime( get_the_date() ) ) < ( 30 * 24 * 60 * 60 );
            ?>
            <div class="search-result-item">
                <a href="<?php the_permalink(); ?>" class="result-link">
                    <div class="result-image">
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php the_title_attribute(); ?>">
                        <?php if ( $on_sale ) : ?><span class="sale-badge">SALE</span><?php endif; ?>
                        <?php if ( $is_new && ! $on_sale ) : ?><span class="new-badge">NEW</span><?php endif; ?>
                    </div>
                    <div class="result-content">
                        <?php if ( $category_name ) : ?><span class="result-category"><?php echo esc_html( $category_name ); ?></span><?php endif; ?>
                        <h4 class="result-title"><?php the_title(); ?></h4>
                        <div class="result-price">
                            <?php echo $product->get_price_html(); ?>
                        </div>
                        <span class="stock-status <?php echo $product->is_in_stock() ? 'in-stock' : 'out-of-stock'; ?>">
                            <i class="stock-dot"></i> <?php echo $product->is_in_stock() ? 'Disponibile' : 'Non disponibile'; ?>
                        </span>
                    </div>
                </a>
            </div>
            <?php
        }
        echo '</div>';
        echo '<div class="search-view-all"><a href="' . esc_url( home_url( '/?s=' . urlencode( $search_term ) . '&post_type=product' ) ) . '" class="view-all-link">Vedi tutti i risultati <svg class="arrow-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>';
    } else {
        ?>
        <div class="no-results">
            <div class="no-results-icon"><svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 19.5C15.1944 19.5 19 15.6944 19 11C19 6.30558 15.1944 2.5 10.5 2.5C5.80558 2.5 2 6.30558 2 11C2 15.6944 5.80558 19.5 10.5 19.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.5"/><path d="M22 22L16.5 16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.5"/></svg></div>
            <h3><?php printf( __( 'Nessun prodotto trovato per "%s"', 'textdomain' ), esc_html( $search_term ) ); ?></h3>
            <p><?php esc_html_e( 'Prova con altre parole chiave', 'textdomain' ); ?></p>
        </div>
        <?php
        $popular_searches = array( 'anelli', 'collane', 'bracciali', 'orecchini' );
        ?>
        <div class="search-suggestions">
            <div class="search-suggestions-title"><?php esc_html_e( 'Ricerche popolari', 'textdomain' ); ?></div>
            <div class="suggestion-tags">
                <?php foreach ( $popular_searches as $suggestion ) : ?>
                    <a href="<?php echo esc_url( home_url( '/?s=' . urlencode( $suggestion ) . '&post_type=product' ) ); ?>" class="suggestion-tag">
                        <?php echo esc_html( $suggestion ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        $product_categories = get_terms( array(
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'number' => 6,
            'orderby' => 'count',
            'order' => 'DESC',
        ) );
        if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) : ?>
            <div class="search-categories">
                <div class="search-categories-title"><?php esc_html_e( 'Sfoglia per categoria', 'textdomain' ); ?></div>
                <div class="category-list">
                    <?php foreach ( $product_categories as $category ) : ?>
                        <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="category-item">
                            <?php echo esc_html( $category->name ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif;
    }
    wp_reset_postdata();
    $results_html = ob_get_clean();
    wp_send_json_success( array( 'html' => $results_html ) );
}
add_action( 'wp_ajax_ajax_search_products', 'feri_ajax_search_products' );
add_action( 'wp_ajax_nopriv_ajax_search_products', 'feri_ajax_search_products' );

// Rimozione prodotto dal carrello via AJAX
function feri_ajax_remove_cart_item() {
    if ( ! class_exists( 'WooCommerce' ) || ! isset( WC()->cart ) ) {
        wp_send_json_error( 'WooCommerce non è attivo o il carrello non è disponibile.' );
    }
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'feri_ajax_nonce' ) ) {
        wp_send_json_error( 'Nonce non valido' );
    }
    if ( ! isset( $_POST['cart_item_key'] ) ) {
        wp_send_json_error( 'Chiave del prodotto mancante' );
    }
    $cart_item_key = sanitize_text_field( $_POST['cart_item_key'] );
    $removed = WC()->cart->remove_cart_item( $cart_item_key );
    if ( $removed ) {
        WC()->cart->calculate_totals();
        ob_start();
        feri_render_cart_dropdown_content();
        $cart_html = ob_get_clean();
        $fragments = array(
            '.cart-count' => '<span class="cart-count">' . esc_html( WC()->cart->get_cart_contents_count() ) . '</span>',
            '.cart-dropdown-inner' => '<div class="cart-dropdown-inner">' . $cart_html . '</div>',
        );
        wp_send_json_success( array(
            'cart_html' => $cart_html,
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'fragments' => apply_filters( 'woocommerce_add_to_cart_fragments', $fragments )
        ) );
    } else {
        wp_send_json_error( 'Impossibile rimuovere il prodotto.' );
    }
}
add_action( 'wp_ajax_feri_ajax_remove_cart_item', 'feri_ajax_remove_cart_item' );
add_action( 'wp_ajax_nopriv_feri_ajax_remove_cart_item', 'feri_ajax_remove_cart_item' );

// Gestione dei "fragments" per l'aggiornamento del carrello
function feri_add_to_cart_fragment( $fragments ) {
    $count = WC()->cart->get_cart_contents_count();
    ob_start();
    if ( $count > 0 ) : ?>
        <span class="cart-count"><?php echo esc_html( $count ); ?></span>
    <?php endif;
    $fragments['.cart-count'] = ob_get_clean();
    ob_start();
    ?>
    <div class="cart-dropdown-inner">
        <?php feri_render_cart_dropdown_content(); ?>
    </div>
    <?php
    $fragments['.cart-dropdown-inner'] = ob_get_clean();
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'feri_add_to_cart_fragment' );


// =========================================================================
// === 5. OTTIMIZZAZIONI E UTILITY =========================================
// =========================================================================

// Disabilita le emoji
function feri_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    
    add_filter( 'tiny_mce_plugins', function( $plugins ) {
        if ( is_array( $plugins ) ) {
            return array_diff( $plugins, array( 'wpemoji' ) );
        } else {
            return array();
        }
    });
    
    add_filter( 'wp_resource_hints', function( $urls, $relation_type ) {
        if ( 'dns-prefetch' == $relation_type ) {
            $emoji_svg_url = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/2/svg/' );
            $urls = array_diff( $urls, array( $emoji_svg_url ) );
        }
        return $urls;
    }, 10, 2 );
}
add_action( 'init', 'feri_disable_emojis' );

// Aggiunge il lazy loading nativo alle immagini
function feri_add_lazy_loading( $content ) {
    if ( ! is_feed() && ! is_preview() ) {
        $content = preg_replace('/<img(?![^>]+loading=[\'"]lazy[\'"])([^>]+)>/i', '<img loading="lazy"$1>', $content);
    }
    return $content;
}
add_filter( 'the_content', 'feri_add_lazy_loading' );
add_filter( 'post_thumbnail_html', 'feri_add_lazy_loading' );
add_filter( 'woocommerce_product_get_image', 'feri_add_lazy_loading' );
add_filter( 'get_avatar', 'feri_add_lazy_loading' );

function feri_mobile_viewport_meta() {
    ?>
    <meta name="theme-color" content="#AD1736">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <?php
}
add_action( 'wp_head', 'feri_mobile_viewport_meta' );

function feri_optimize_scripts() {
    if ( ! is_admin() ) {
        add_filter( 'script_loader_tag', function( $tag, $handle ) {
            $defer_scripts = array('owl-carousel-js', 'bootstrap-js');
            if ( in_array( $handle, $defer_scripts ) ) {
                return str_replace( ' src', ' defer src', $tag );
            }
            return $tag;
        }, 10, 2 );
    }
}
add_action( 'wp_enqueue_scripts', 'feri_optimize_scripts' );

function feri_preload_fonts() {
    ?> 
    <link rel="preload" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/TokyoDreams-Regular/TokyoDreams-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <!--link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" as="style"-->
    <?php
}
add_action( 'wp_head', 'feri_preload_fonts', 1 );

/**
 * Registra una nuova area widget (sidebar) per i filtri dei prodotti.
 */
add_action( 'widgets_init', 'registra_sidebar_filtri_prodotti' );
function registra_sidebar_filtri_prodotti() {
    register_sidebar( array(
        'name'          => __( 'Sidebar Filtri Prodotti', 'textdomain' ),
        'id'            => 'sidebar-filtri-prodotti',
        'description'   => __( 'Aggiungi qui i widget dei filtri di WooCommerce.', 'textdomain' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}