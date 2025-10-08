<?php
// Recupera le opzioni dal database.
function feri_fers_get_options() {
    return get_option( 'feri_fers_settings', array() );
}

// Shortcode per l'indirizzo.
function feri_fers_address_shortcode() {
    $options = feri_fers_get_options();
    if ( ! empty( $options['address'] ) ) {
        return '<span class="feri-fers-address">' . esc_html( $options['address'] ) . '</span>';
    }
    return '';
}
add_shortcode( 'feri_fers_address', 'feri_fers_address_shortcode' );

// Shortcode per il telefono.
function feri_fers_phone_shortcode() {
    $options = feri_fers_get_options();
    if ( ! empty( $options['phone'] ) ) {
        return '<a href="tel:' . esc_attr( $options['phone'] ) . '" class="feri-fers-phone">' . esc_html( $options['phone'] ) . '</a>';
    }
    return '';
}
add_shortcode( 'feri_fers_phone', 'feri_fers_phone_shortcode' );

// Shortcode per WhatsApp.
function feri_fers_whatsapp_shortcode() {
    $options = feri_fers_get_options();
    if ( ! empty( $options['whatsapp'] ) ) {
        // Rimuove eventuali caratteri non numerici per creare l'URL corretto.
        $whatsapp_number = preg_replace('/[^0-9]/', '', $options['whatsapp']);
        return '<a href="https://wa.me/' . esc_attr( $whatsapp_number ) . '" class="feri-fers-whatsapp" target="_blank"><i class="fa-brands fa-whatsapp"></i> ' . esc_html( $options['whatsapp'] ) . '</a>';
    }
    return '';
}
add_shortcode( 'feri_fers_whatsapp', 'feri_fers_whatsapp_shortcode' );

// Shortcode per la Ragione Sociale.
function feri_fers_ragione_sociale_shortcode() {
    $options = feri_fers_get_options();
    if ( ! empty( $options['ragione_sociale'] ) ) {
        return '<span class="feri-fers-ragione-sociale">' . esc_html( $options['ragione_sociale'] ) . '</span>';
    }
    return '';
}
add_shortcode( 'feri_fers_ragione_sociale', 'feri_fers_ragione_sociale_shortcode' );

// Shortcode per la Partita IVA.
function feri_fers_piva_shortcode() {
    $options = feri_fers_get_options();
    if ( ! empty( $options['p_iva'] ) ) {
        return '<span class="feri-fers-piva">' . esc_html( $options['p_iva'] ) . '</span>';
    }
    return '';
}
add_shortcode( 'feri_fers_piva', 'feri_fers_piva_shortcode' );

 
// Funzione dello shortcode [slider_collezioni] - VERSIONE FINALE
// Mostra solo le categorie di prodotto principali, mantenendo le classi CSS originali.
function slider_collezioni_shortcode_function($atts) {
    
    // Carica gli script necessari per Owl Carousel
    wp_enqueue_style('owl-carousel-css');
    wp_enqueue_style('owl-carousel-theme');
    wp_enqueue_script('owl-carousel-js');

    $atts = shortcode_atts(array(
        'nascondi_vuote' => 'true',
    ), $atts, 'slider_collezioni');

    // Recupera solo le categorie di prodotto WooCommerce di primo livello
    $terms = get_terms(array(
        'taxonomy'   => 'product_cat', // Tassonomia per le categorie prodotto
        'hide_empty' => ($atts['nascondi_vuote'] === 'true'),
        'parent'     => 0, // Mostra solo le categorie principali
    ));

    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    // Qui usiamo le classi CSS originali
    $output = '<div class="collezioni-slider-wrapper">';
    $output .= '<div class="owl-carousel owl-theme collezioni-carousel">';

    foreach ($terms as $term) {
        $term_link = get_term_link($term);
        
        // Usa l'immagine nativa delle categorie WooCommerce (da Prodotti > Categorie)
        $image_id = get_term_meta($term->term_id, 'thumbnail_id', true);
        $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'large') : wc_placeholder_img_src('large');
        
        $term_description = $term->description;

        // Struttura HTML con le classi originali
        $output .= '<div class="item">';
        $output .= '  <div class="collezione-card-nuova">';
        $output .= '    <a href="' . esc_url($term_link) . '">';
        $output .= '      <div class="collezione-image-container">';
        $output .= '        <img src="' . esc_url($image_url) . '" alt="' . esc_attr($term->name) . '">';
        $output .= '      </div>';
        $output .= '      <div class="collezione-testo">';
        $output .= '        <h3 class="collezione-titolo">' . esc_html($term->name) . '</h3>';
        
        if (!empty($term_description)) {
            $output .= '        <p class="collezione-descrizione">' . esc_html($term_description) . '</p>';
        }

        $output .= '      </div>'; // chiude .collezione-testo
        $output .= '    </a>';
        $output .= '  </div>'; // chiude .collezione-card-nuova
        $output .= '</div>'; // chiude .item
    }

    $output .= '</div>';
    $output .= '</div>';

    // Lo script di inizializzazione punta alla classe originale '.collezioni-carousel'
    $output .= "
    <script type='text/javascript'>
        jQuery(document).ready(function($) {
            $('.collezioni-carousel').owlCarousel({
                loop: false,
                margin: 20,
                nav: false,
                dots: false,
                responsive:{
                    0:{ items: 1, stagePadding: 50 },
                    600:{ items: 2, stagePadding: 40 },
                    1000:{ items: 2, stagePadding: 100 }
                }
            });
        });
    </script>
    ";

    return $output;
}
add_shortcode('slider_collezioni', 'slider_collezioni_shortcode_function');

