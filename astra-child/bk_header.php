<?php
/**
 * The header for Astra Theme.
 *
 * Questo è il template che visualizza la sezione <head> e tutto fino a <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * @package FeriFers
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Determina se siamo sulla home e imposta la classe dell'header.
//$is_home = is_front_page() || is_home();
$is_home = '';
$header_class = $is_home ? 'header-home' : 'header-inner';

?>
<!DOCTYPE html>
<?php astra_html_before(); ?>
<html <?php language_attributes(); ?>>
<head>
<?php astra_head_top(); ?>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
if ( apply_filters( 'astra_header_profile_gmpg_link', true ) ) {
    ?>
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php
}
?>
<?php wp_head(); ?>
<?php astra_head_bottom(); ?>
</head>

<body <?php astra_schema_body(); ?> <?php body_class(); ?>>
<?php astra_body_top(); ?>
<?php wp_body_open(); ?>

<a
    class="skip-link screen-reader-text"
    href="#content"
    title="<?php echo esc_attr( astra_default_strings( 'string-header-skip-link', false ) ); ?>">
    <?php echo esc_html( astra_default_strings( 'string-header-skip-link', false ) ); ?>
</a>

<div <?php echo wp_kses_post( astra_attr( 'site', array( 'id' => 'page', 'class' => 'hfeed site',)));?>>

    <header class="custom-header <?php echo esc_attr($header_class); ?>" id="mainHeader">
        <div class="container">
            <div class="header-container">

                <div class="header-left">
                    <?php if ($is_home) : ?>
                        <?php feri_render_language_selector(); ?>
                    <?php else: ?>
                        <nav class="main-navigation">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary-menu',
                                'container' => false,
                                'menu_class' => 'nav-menu',
                                'fallback_cb' => false,
                                'walker' => new Feri_Mega_Menu_Walker(),
                            ));
                            ?>
                        </nav>
                    <?php endif; ?>
                </div>

                <div class="logo-container">
                    <?php if (has_custom_logo()) :
                        the_custom_logo();
                    else : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                            <div class="logo-text">FERI FER'S</div>
                            <div class="logo-subtitle">JEWELRY</div>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="header-right">
                    <?php if ($is_home) : ?>
                        <span class="header-icon search-icon" id="searchToggle" role="button" tabindex="0" aria-label="<?php esc_attr_e('Cerca', 'textdomain'); ?>">
                            <?php feri_render_search_icon(); ?>
                        </span>
                    <?php else: ?>
                        <div class="header-search-bar">
                            <!--form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="header-search-form ajax-search-form">
                                <input type="text" placeholder="<?php echo esc_attr__('Cerca...', 'textdomain'); ?>" name="s" id="headerSearchInput" class="header-search-input" autocomplete="off">
                                <?php if (class_exists('WooCommerce')) : ?>
                                    <input type="hidden" name="post_type" value="product">
                                <?php endif; ?>
                                <span class="header-search-submit" role="button" tabindex="0" aria-label="<?php esc_attr_e('Avvia ricerca', 'textdomain'); ?>">
                                    <?php feri_render_search_icon(); ?>
                                </span>
                            </form-->
                            <div class="header-search-results" id="headerSearchResults"></div>
                        </div>
                        <span class="header-icon search-icon mobile-search-icon" id="mobileSearchToggle" role="button" tabindex="0" aria-label="<?php esc_attr_e('Cerca', 'textdomain'); ?>">
                            <?php feri_render_search_icon(); ?>
                        </span>
                    <?php endif; ?>

                    <?php if (class_exists('WooCommerce')) : ?>
                        <?php feri_render_cart_section(); ?>
                        <?php feri_render_account_section(); ?>
                    <?php endif; ?>
                    
                    <?php if (!$is_home) : ?>
                        <div class="language-selector header-inner-language">
                            <?php feri_render_language_selector(); ?>
                        </div>
                    <?php endif; ?>

                    <span class="menu-toggle" id="menuToggle" role="button" tabindex="0" aria-label="Menu">
                        <span></span><span></span><span></span>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <?php if (!$is_home) : ?>
        <div class="mega-menu-container" id="megaMenuContainer">
            <div class="mega-menu-wrapper">
                <div class="container">
                    <div class="mega-menu-content">
                        <div class="mega-menu-column mega-menu-image">
                            <div class="mega-menu-image-wrapper">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-category.jpg" alt="Category Image" class="mega-menu-featured-image" id="megaMenuImage">
                                <div class="mega-menu-image-overlay">
                                    <h3 class="mega-menu-image-title">Esplora le nostre collezioni</h3>
                                </div>
                            </div>
                        </div>
                        <div class="mega-menu-column mega-menu-categories">
                            <h3 class="mega-menu-column-title">Collezioni</h3>
                            <ul class="mega-menu-category-list" id="megaMenuCategories"></ul>
                        </div>
                        <div class="mega-menu-column mega-menu-subcategories">
                            <h3 class="mega-menu-column-title">Modello</h3>
                            <div class="mega-menu-subcategory-wrapper" id="megaMenuSubcategories"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php feri_render_fullscreen_menu(); ?>
    <?php feri_render_search_modal(); ?>

    <?php
    astra_content_before();
    ?>
    <div id="content" class="site-content">
        <div class="ast-container">
            <?php astra_content_top(); ?>