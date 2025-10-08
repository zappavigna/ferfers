<?php
/**
 * Template personalizzato per il contenuto del prodotto nei loop.
 * Mostra: Slider Immagini, Titolo, Breve Descrizione, Prezzo.
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Assicurati che il prodotto sia valido e visibile.
if ( ! is_a( $product, 'WC_Product' ) || ! $product->is_visible() ) {
    return;
}
?>
<li <?php wc_product_class( '', $product ); ?>>
    
    <?php // Apre il link che rende tutta la card cliccabile ?>
    <a href="<?php echo esc_url( get_the_permalink() ); ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">

        <?php
        // Mostra il badge "In Offerta!" se il prodotto è in saldo.
        woocommerce_show_product_loop_sale_flash();
                
        // ==========================================================
        // INIZIO BLOCCO SLIDER CON SPLIDE.JS
        // ==========================================================

        // Recuperiamo gli ID delle immagini
        $main_image_id     = $product->get_image_id();
        $gallery_image_ids = $product->get_gallery_image_ids();
        $all_image_ids     = array_merge( (array)$main_image_id, $gallery_image_ids );
        $all_image_ids     = array_unique( array_filter( $all_image_ids ) ); // Pulisce l'array

        if ( ! empty( $all_image_ids ) ) {
            ?>
            <div class="splide product-gallery-slider" role="group" aria-label="Galleria immagini prodotto">
                <div class="splide__track">
                    <ul class="splide__list">
                        <?php foreach ( $all_image_ids as $image_id ) : ?>
                            <li class="splide__slide">
                                <?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail' ); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php
        } else {
            // Immagine placeholder se non ci sono immagini
            echo wc_placeholder_img( 'woocommerce_thumbnail' );
        }

        // ==========================================================
        // FINE BLOCCO SLIDER
        // ==========================================================
        ?>

        <div class="product-info-wrapper">
            <?php
            // 2. TITOLO
            woocommerce_template_loop_product_title();
            
            // 3. BREVE DESCRIZIONE
            if ( $product->get_short_description() ) {
                echo '<div class="product-short-description">';
                echo wp_kses_post( $product->get_short_description() );
                echo '</div>';
            }
            
            // 4. PREZZO
            woocommerce_template_loop_price();
            ?>
        </div>

    </a> <?php // Chiude il link principale ?>

</li>