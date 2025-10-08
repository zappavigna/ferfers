<?php
/**
 * Template per l'archivio della tassonomia: Categorie Prodotto
 *
 * Questo file sovrascrive il template di default di WooCommerce
 * per le pagine della tassonomia "product_cat" (categorie prodotto).
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * ==========================================================
 * BLOCCO PERSONALIZZATO: BANNER DINAMICO PER LA CATEGORIA
 * ==========================================================
 */
// Prendiamo i dati della categoria che stiamo visualizzando
$term = get_queried_object();

// Definiamo una variabile per controllare se il banner esiste
$banner_exists = false;

if ( $term && is_product_category() ) { // Aggiunto controllo per essere sicuri sia una categoria prodotto
    
    // MODIFICA CHIAVE: Recuperiamo la "thumbnail_id", che è l'immagine nativa delle categorie WooCommerce
    $image_id = get_term_meta( $term->term_id, 'thumbnail_id', true );

    // Se l'immagine esiste, creiamo il banner
    if ( $image_id ) {
        $banner_exists = true; // Impostiamo il nostro controllo a true
        $image_url = wp_get_attachment_image_url( $image_id, 'full' );
        ?>
        <div class="collezione-banner" style="background-image: url('<?php echo esc_url( $image_url ); ?>');">
            <div class="collezione-banner-content">
                <div class="container">
                    <p class="subtitle">CATEGORIA</p> 
                    <h1 class="collezione-title"><?php echo esc_html( $term->name ); ?></h1>
                    <?php if ( ! empty( $term->description ) ) : ?>
                        <div class="collezione-description">
                            <?php echo wpautop( $term->description ); ?>
                        </div>
                    <?php endif; ?>  
                </div>
            </div>
        </div>
        <?php
    }
} 

/**
 * Hook: woocommerce_before_main_content.
 */
do_action( 'woocommerce_before_main_content' );

?>
<header class="woocommerce-products-header">
    <?php if ( apply_filters( 'woocommerce_show_page_title', true ) && ! $banner_exists ) : // Mostra il titolo solo se NON c'è il banner ?>
        <h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
    <?php endif; ?>

    <?php
    /**
     * Hook: woocommerce_archive_description.
     */
    if ( ! $banner_exists ){ // Mostra la descrizione solo se NON c'è il banner
        do_action( 'woocommerce_archive_description' );
    }
    ?>
</header>
<?php

if ( woocommerce_product_loop() ) {

    /**
     * Hook: woocommerce_before_shop_loop.
     */
    do_action( 'woocommerce_before_shop_loop' );

    woocommerce_product_loop_start();

    if ( wc_get_loop_prop( 'total' ) ) {
        while ( have_posts() ) {
            the_post();
            
            do_action( 'woocommerce_shop_loop' );

            wc_get_template_part( 'content', 'product' );
        }
    }

    woocommerce_product_loop_end();

    /**
     * Hook: woocommerce_after_shop_loop.
     */
    do_action( 'woocommerce_after_shop_loop' );
} else {
    /**
     * Hook: woocommerce_no_products_found.
     */
    do_action( 'woocommerce_no_products_found' );
}

/**
 * Hook: woocommerce_after_main_content.
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar.
 */
do_action( 'woocommerce_sidebar' );

get_footer( 'shop' );