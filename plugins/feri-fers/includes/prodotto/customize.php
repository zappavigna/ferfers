<?php
/**
 * ===================================================================
 * DISABILITA LA SCELTA DELLA QUANTITÀ DEI PRODOTTI
 * ===================================================================
 * Nasconde il selettore e forza l'aggiunta di 1 solo prodotto al carrello.
 * Per riattivare la scelta della quantità, commenta o cancella questo codice.
 */

// 1. Forza i prodotti ad essere "venduti singolarmente"
add_filter( 'woocommerce_is_sold_individually', '__return_true' );

// 2. Nasconde il selettore di quantità con il CSS
add_action( 'wp_head', 'nascondi_selettore_quantita_css' );
function nascondi_selettore_quantita_css() {
    // Applica lo stile solo nelle pagine prodotto
    if ( is_product() ) {
        echo '<style>.quantity, .quantity-wrapper { display: none !important; }</style>';
    }
}

/**
 * ===================================================================
 * MODIFICA IL SIMBOLO DELLA VALUTA DA € A EUR
 * ===================================================================
 * Sostituisce il simbolo dell'Euro con la sigla 'EUR'.
 */
add_filter('woocommerce_currency_symbol', 'cambia_simbolo_valuta_in_eur', 10, 2);

function cambia_simbolo_valuta_in_eur( $currency_symbol, $currency ) {
    // Controlla se la valuta corrente è l'Euro
    if ( $currency === 'EUR' ) {
        // Se sì, restituisce la stringa 'EUR' con uno spazio
        return 'EUR ';
    }
    // Altrimenti, lascia il simbolo invariato
    return $currency_symbol;
}

/**
 * ===================================================================
 * RIORDINA GLI ELEMENTI DELLA PAGINA PRODOTTO (Versione più robusta)
 * ===================================================================
 */
add_action( 'init', 'mio_riordino_pagina_prodotto_robusto', 99 );

function mio_riordino_pagina_prodotto_robusto() {
    
    // Stacca la descrizione breve e il prezzo dalle loro posizioni originali
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );

    // Riattacca gli elementi nel nuovo ordine desiderato
    add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 10 ); // Subito dopo il titolo
    add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 20 );    // Dopo la descrizione
}

/**
 * ===================================================================
 * 1. CREA METABOX PERSONALIZZATI PER I PRODOTTI WOOCOMMERCE
 * ===================================================================
 * Aggiunge i campi "Reso e Spedizioni" e "Dettagli e Specifiche".
 */

// A. Registra il metabox
add_action( 'add_meta_boxes', 'crea_metabox_info_prodotto' );
function crea_metabox_info_prodotto() {
    add_meta_box(
        'info_aggiuntive_prodotto_metabox', // ID univoco del metabox
        'Informazioni Aggiuntive Prodotto',    // Titolo del metabox
        'mostra_contenuto_metabox_info',   // Funzione che stampa l'HTML
        'product',                         // Post type (prodotti)
        'normal',                          // Posizione (normal, side, advanced)
        'high'                             // Priorità (high, core, default, low)
    );
}

// B. Mostra l'HTML dei campi all'interno del metabox
function mostra_contenuto_metabox_info( $post ) {
    // Usa un nonce per la verifica di sicurezza
    wp_nonce_field( 'salva_info_prodotto_meta', 'info_prodotto_nonce' );

    // Recupera i valori salvati, se esistono
    $reso_spedizioni = get_post_meta( $post->ID, '_reso_spedizioni', true );
    $dettagli_specifiche = get_post_meta( $post->ID, '_dettagli_specifiche', true );
    ?>
    <p>
        <label for="reso_spedizioni_field"><strong>Reso e Spedizioni</strong></label>
        <textarea style="width:100%; height:150px;" id="reso_spedizioni_field" name="reso_spedizioni_field"><?php echo esc_textarea( $reso_spedizioni ); ?></textarea>
    </p>
    <p>
        <label for="dettagli_specifiche_field"><strong>Dettagli e Specifiche</strong></label>
        <textarea style="width:100%; height:150px;" id="dettagli_specifiche_field" name="dettagli_specifiche_field"><?php echo esc_textarea( $dettagli_specifiche ); ?></textarea>
    </p>
    <?php
}

// C. Salva i dati quando il prodotto viene salvato
add_action( 'save_post', 'salva_dati_metabox_info' );
function salva_dati_metabox_info( $post_id ) {
    // Controlli di sicurezza
    if ( ! isset( $_POST['info_prodotto_nonce'] ) || ! wp_verify_nonce( $_POST['info_prodotto_nonce'], 'salva_info_prodotto_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Salva "Reso e Spedizioni"
    if ( isset( $_POST['reso_spedizioni_field'] ) ) {
        update_post_meta( $post_id, '_reso_spedizioni', sanitize_textarea_field( $_POST['reso_spedizioni_field'] ) );
    }

    // Salva "Dettagli e Specifiche"
    if ( isset( $_POST['dettagli_specifiche_field'] ) ) {
        update_post_meta( $post_id, '_dettagli_specifiche', sanitize_textarea_field( $_POST['dettagli_specifiche_field'] ) );
    }
}
/**
 * ===================================================================
 * 2. PERSONALIZZA LA VISUALIZZAZIONE SOTTO L'AGGIUNTA AL CARRELLO
 * ===================================================================
 * Mostra Descrizione + Fisarmonica subito dopo il pulsante Aggiungi al carrello.
 */
add_action( 'woocommerce_single_product_summary', 'mostra_descrizione_e_fisarmonica', 35 );

function mostra_descrizione_e_fisarmonica() {
    global $product;

    // Recupera i dati dai nostri campi personalizzati
    $reso_spedizioni = get_post_meta( $product->get_id(), '_reso_spedizioni', true );
    $dettagli_specifiche = get_post_meta( $product->get_id(), '_dettagli_specifiche', true );
    
    // Contenitore per il nostro nuovo layout
    echo '<div class="custom-product-info-wrapper" style="width: 100%; margin-top: 25px;">';

    // Mostra la descrizione completa del prodotto
    echo '<div class="woocommerce-product-details__description">';
    the_content();
    echo '</div>';

    // Mostra la fisarmonica (accordion)
    echo '<div class="accordion accordion-flush" id="productInfoAccordion" style="margin-top: 30px;">';

    // Pannello 1: Reso e Spedizioni
    if ( ! empty( $reso_spedizioni ) ) {
        ?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingOne">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                    Reso e Spedizioni
                </button>
            </h2>
            <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#productInfoAccordion">
                <div class="accordion-body"><?php echo wpautop( $reso_spedizioni ); ?></div>
            </div>
        </div>
        <?php
    }

    // Pannello 2: Dettagli e Specifiche
    if ( ! empty( $dettagli_specifiche ) ) {
        ?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                    Dettagli e Specifiche
                </button>
            </h2>
            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#productInfoAccordion">
                <div class="accordion-body"><?php echo wpautop( $dettagli_specifiche ); ?></div>
            </div>
        </div>
        <?php
    }

    // Pannello 3: Form di Contatto
    ?>
    <div class="accordion-item">
        <h2 class="accordion-header" id="flush-headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                Hai delle domande?
            </button>
        </h2>
        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#productInfoAccordion">
            <div class="accordion-body">
                <?php
                // !!! INCOLLA QUI IL TUO SHORTCODE !!!
                echo do_shortcode('[contact-form-7 id="123" title="Form Prodotto"]');
                ?>
            </div>
        </div>
    </div>
    <?php

    echo '</div>'; // Chiusura accordion
    echo '</div>'; // Chiusura custom-product-info-wrapper
}

// Rimuove la descrizione dall'area dei tab per non averla duplicata
add_filter( 'woocommerce_product_tabs', 'rimuovi_tab_descrizione', 98 );
function rimuovi_tab_descrizione( $tabs ) {
    unset( $tabs['description'] ); // Rimuove il tab "Descrizione"
    return $tabs;
}
/**
 * ===================================================================
 * AGGIUNGE PULSANTE E SIDEBAR FILTRI (Metodo Corretto)
 * ===================================================================
 */

// Funzione 1: Aggiunge SOLO il pulsante "Filtri" prima dei prodotti.
add_action( 'woocommerce_before_shop_loop', 'aggiungi_pulsante_apri_filtri', 5 );

function aggiungi_pulsante_apri_filtri() {
    if ( ! is_shop() && ! is_product_taxonomy() ) {
        return;
    }
    ?>
    <button class="btn btn-filtri" type="button" data-bs-toggle="offcanvas" data-bs-target="#filtriOffcanvas" aria-controls="filtriOffcanvas">
        Filtri <svg width="14" height="14" viewBox="0 0 24 27" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M8 4L16 12L8 20" stroke="#79132F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
        
    </button>
    <?php
}

// Funzione 2: Aggiunge l'HTML della sidebar a scomparsa nel footer del sito.
add_action( 'wp_footer', 'aggiungi_html_sidebar_filtri' );

function aggiungi_html_sidebar_filtri() {
    if ( ! is_shop() && ! is_product_taxonomy() ) {
        return;
    }
    ?>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="filtriOffcanvas" aria-labelledby="filtriOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 id="filtriOffcanvasLabel" class="hidden">Filtri</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <p class="titoloFiltro">FILTRI</p>
            <?php // Qui viene inserito il contenuto dei widget o il tuo shortcode [filtri_dinamici_prodotti]
            dynamic_sidebar( 'sidebar-filtri-prodotti' ); 
            ?>
        </div>
    </div>
    <?php
} 


/**
 * ===================================================================
 * SISTEMA DI FILTRI PRODOTTO AVANZATO CON AJAX E SHORTCODE (v3 - Con Ordinamento e Accordion)
 * ===================================================================
 *
 * CHANGELOG v3:
 * - Aggiunta sezione "Ordina Per" (popolarità, valutazione, novità, prezzo).
 * - Ristrutturato l'HTML e aggiunto CSS/JS per creare un'interfaccia accordion.
 */

// 1. REGISTRAZIONE DEGLI SCRIPT E PASSAGGIO DATI AJAX
// -------------------------------------------------------------------
add_action('wp_enqueue_scripts', 'filtri_dinamici_scripts');
function filtri_dinamici_scripts() {
    if (is_shop() || is_product_taxonomy()) {
        wp_enqueue_script('jquery-ui-slider');
        wp_enqueue_style('jquery-ui-style', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');
        wp_localize_script('jquery-ui-slider', 'product_filter_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('product_filter_nonce')
        ));
    }
}

// 2. CREAZIONE DELLO SHORTCODE CHE GENERA L'HTML DEL FORM
// -------------------------------------------------------------------
add_shortcode('filtri_dinamici_prodotti', 'render_filtri_dinamici_shortcode');
function render_filtri_dinamici_shortcode($atts) {
    // Leggi i filtri attivi dall'URL
    $current_min_price   = isset($_GET['min_price']) ? floor(floatval($_GET['min_price'])) : null;
    $current_max_price   = isset($_GET['max_price']) ? ceil(floatval($_GET['max_price'])) : null;
    $current_collections = isset($_GET['collections']) && is_array($_GET['collections']) ? $_GET['collections'] : [];
    $current_orderby     = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'menu_order';

    $price_range = get_product_price_range();
    $slider_min = $current_min_price ?? $price_range['min'];
    $slider_max = $current_max_price ?? $price_range['max'];
    
    ob_start();
    ?>
    <div id="product-filters-container" class="product-filters-wrapper">
        <form id="product-filters-form" class="product-filters-form">
            
            <div class="accordion-item active">
                <h4 class="accordion-title">Prezzo</h4>
                <div class="accordion-content">
                    <p class="my-0 subtitlePice">Il prezzo massimo è <?= $slider_max ?> EUR</p>
                    <div class="filter-section price-filter">
                        <div class="price-slider-container">
                            <div id="price-slider"></div>
                            <div class="price-display">
                                <span>EUR <span id="min-price"><?php echo $slider_min; ?></span></span>
                                <span>-</span>
                                <span>EUR <span id="max-price"><?php echo $slider_max; ?></span></span>
                            </div>
                            <input type="hidden" id="min-price-input" name="min_price" value="<?php echo $slider_min; ?>">
                            <input type="hidden" id="max-price-input" name="max_price" value="<?php echo $slider_max; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <?php $collections = get_terms(array('taxonomy' => 'collezioni', 'hide_empty' => true)); ?>
            <?php if (!empty($collections) && !is_wp_error($collections)): ?>
            <div class="accordion-item">
                <h4 class="accordion-title">Collezioni</h4>
                <div class="accordion-content">
                    <div class="filter-section collections-filter">
                        <div class="checkbox-group">
                            <?php foreach ($collections as $collection): ?>
                            <label class="checkbox-label">
                                <input type="checkbox" name="collections[]" value="<?php echo $collection->slug; ?>" <?php checked(in_array($collection->slug, $current_collections)); ?>>
                                <span class="checkmark"></span>
                                <?php echo $collection->name; ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="accordion-item">
                <h4 class="accordion-title">Ordina Per</h4>
                <div class="accordion-content">
                    <div class="filter-section orderby-filter">
                        <select name="orderby" class="orderby-select">
                            <option value="menu_order" <?php selected($current_orderby, 'menu_order'); ?>>Predefinito</option>
                            <option value="popularity" <?php selected($current_orderby, 'popularity'); ?>>Popolarità</option>
                            <option value="rating" <?php selected($current_orderby, 'rating'); ?>>Valutazione media</option>
                            <option value="date" <?php selected($current_orderby, 'date'); ?>>Più recenti</option>
                            <option value="price" <?php selected($current_orderby, 'price'); ?>>Prezzo: dal più basso</option>
                            <option value="price-desc" <?php selected($current_orderby, 'price-desc'); ?>>Prezzo: dal più alto</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="filter-buttons">
                <button type="button" class="clear-filters-btn">Pulisci</button>
                <button type="submit" class="apply-filters-btn">Applica</button>
            </div>

        </form>
    </div>
    <?php
    return ob_get_clean();
}

// 3. FUNZIONE HELPER PER IL PREZZO (invariata)
// -------------------------------------------------------------------
function get_product_price_range() {
    global $wpdb;
    $results = $wpdb->get_row("
        SELECT MIN(CAST(meta_value AS DECIMAL(10,2))) as min_price, 
               MAX(CAST(meta_value AS DECIMAL(10,2))) as max_price 
        FROM {$wpdb->postmeta} 
        WHERE meta_key = '_price' AND meta_value != ''
    ");
    return array(
        'min' => $results->min_price ? floor($results->min_price) : 0,
        'max' => $results->max_price ? ceil($results->max_price) : 1000
    );
}

// 4. LOGICA AJAX PER IL FILTRAGGIO (aggiornata per l'ordinamento)
// -------------------------------------------------------------------
add_action('wp_ajax_filter_products', 'ajax_filter_products_handler');
add_action('wp_ajax_nopriv_filter_products', 'ajax_filter_products_handler');
function ajax_filter_products_handler() {
    check_ajax_referer('product_filter_nonce', 'nonce');
    parse_str($_POST['form_data'], $form_data);

    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => wc_get_loop_prop('posts_per_page', 12),
    );

    $tax_query = array('relation' => 'AND');
    $meta_query = array('relation' => 'AND');

    // Filtro Prezzo
    if (isset($form_data['min_price']) && isset($form_data['max_price'])) {
        $meta_query[] = array('key' => '_price', 'value' => array($form_data['min_price'], $form_data['max_price']), 'compare' => 'BETWEEN', 'type' => 'NUMERIC');
    }

    // Filtro Tassonomia (Collezioni)
    if (isset($form_data['collections']) && !empty($form_data['collections'])) {
        $tax_query[] = array('taxonomy' => 'collezioni', 'field' => 'slug', 'terms' => $form_data['collections']);
    }

    // MODIFICA: Gestione Ordinamento
    if (isset($form_data['orderby']) && !empty($form_data['orderby'])) {
        $orderby = $form_data['orderby'];
        switch ($orderby) {
            case 'popularity':
                $args['meta_key'] = 'total_sales';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
                break;
            case 'rating':
                $args['meta_key'] = '_wc_average_rating';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
                break;
            case 'date':
                $args['orderby'] = 'date';
                $args['order'] = 'DESC';
                break;
            case 'price':
                $args['meta_key'] = '_price';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'ASC';
                break;
            case 'price-desc':
                $args['meta_key'] = '_price';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
                break;
            default:
                $args['orderby'] = 'menu_order';
                $args['order'] = 'ASC';
                break;
        }
    }

    if (count($tax_query) > 1) $args['tax_query'] = $tax_query;
    if (count($meta_query) > 1) $args['meta_query'] = $meta_query;
    
    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            wc_get_template_part('content', 'product');
        }
    } else {
        woocommerce_get_template('loop/no-products-found.php');
    }
    wp_reset_postdata();
    $response = ob_get_clean();
    wp_send_json_success($response);
}

// 5. CODICE JAVASCRIPT PER GESTIRE L'INTERAZIONE (aggiornato per accordion)
// -------------------------------------------------------------------
add_action('wp_footer', 'add_ajax_filter_script_to_footer');
function add_ajax_filter_script_to_footer() {
    if (!is_shop() && !is_product_taxonomy()) {
        return;
    }
    ?>
    <script>
    jQuery(document).ready(function($) {

        // --- Inizializzazione Slider ---
        if ($('#price-slider').length) {
            var minVal = parseInt($('#min-price-input').val());
            var maxVal = parseInt($('#max-price-input').val());
            $('#price-slider').slider({
                range: true,
                min: parseInt(<?php echo get_product_price_range()['min']; ?>),
                max: parseInt(<?php echo get_product_price_range()['max']; ?>),
                values: [minVal, maxVal],
                slide: function(event, ui) {
                    $('#min-price').text(ui.values[0]);
                    $('#max-price').text(ui.values[1]);
                    $('#min-price-input').val(ui.values[0]);
                    $('#max-price-input').val(ui.values[1]);
                }
            });
        }
        
        // MODIFICA: Logica per l'Accordion
        $('.accordion-title').on('click', function(e) {
            e.preventDefault();
            var $this = $(this);
            var $parentItem = $this.closest('.accordion-item');

            // Chiudi gli altri accordion
            $('.accordion-item').not($parentItem).removeClass('active');
            $('.accordion-item').not($parentItem).find('.accordion-content').slideUp(300);

            // Apri/Chiudi l'accordion cliccato
            $parentItem.toggleClass('active');
            $parentItem.find('.accordion-content').slideToggle(300);
        });
        
        // Per assicurarsi che il contenuto sia visibile al caricamento per l'item attivo
        $('.accordion-item.active .accordion-content').show();


        // --- Funzione AJAX ---
        function runAjaxFilter() {
            var formData = $('#product-filters-form').serialize();
            var currentUrl = window.location.href.split('?')[0];
            var newUrl = currentUrl + '?' + formData;

            history.pushState(null, '', newUrl);

            var productContainer = $('ul.products').parent();
            productContainer.addClass('loading-filters');

            $.ajax({
                url: product_filter_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'filter_products',
                    nonce: product_filter_ajax.nonce,
                    form_data: formData
                },
                success: function(response) {
                    if (response.success) {
                        if (productContainer.find('ul.products').length > 0) {
                             productContainer.find('ul.products').html(response.data);
                        } else {
                            productContainer.html(response.data);
                        }
                    }
                },
                complete: function() {
                    productContainer.removeClass('loading-filters');
                }
            });
        }

        // --- Event Handlers ---
        $('#product-filters-form').on('submit', function(e) {
            e.preventDefault();
            runAjaxFilter();
        });

        $('.clear-filters-btn').on('click', function(e) {
            e.preventDefault();
            var form = $('#product-filters-form');
            form[0].reset();

            // Resetta lo slider
            if ($('#price-slider').length) {
                var min = parseInt(<?php echo get_product_price_range()['min']; ?>);
                var max = parseInt(<?php echo get_product_price_range()['max']; ?>);
                $('#price-slider').slider('values', [min, max]);
                $('#min-price').text(min);
                $('#max-price').text(max);
                $('#min-price-input').val(min);
                $('#max-price-input').val(max);
            }
            
            // Applica i filtri resettati
            runAjaxFilter();
        });

    });
    </script>
    <?php
}

// 6. CSS PER GLI STILI (aggiornato per accordion)
// -------------------------------------------------------------------
add_action('wp_head', 'add_ajax_filter_styles');
function add_ajax_filter_styles() {
    ?>
    <style>
    .product-filters-wrapper { background: #fff; border-radius: 8px; padding: 0px; }
    .filter-section { padding-top: 15px; }
    
    /* MODIFICA: Stili per Accordion */
    .accordion-item { border-bottom: 1px solid #f0f0f0; }
    .accordion-item:last-of-type { border-bottom: none; }
    .accordion-title {
        font-size: 16px;
        font-weight: 600;
        font-family: var(--feri-font-titles);
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        margin: 0;
    }
    .accordion-title::after {
        content: '+';
        font-size: 24px;
        font-weight: 300;
        transition: transform 0.3s ease;
    }
    .accordion-item.active > .accordion-title::after {
        transform: rotate(45deg);
    }
    .accordion-content {
        display: none; /* Nascosto di default dal JS */
        padding-bottom: 25px;
    }

    #price-slider { margin: 15px 5px; }
    .price-display { display: flex; justify-content: space-between; font-weight: 500; color: #333; font-family: var(--feri-font-poppins); }
    .checkbox-group { display: flex; flex-direction: column; gap: 12px; }
    .checkbox-label { display: flex; align-items: center; cursor: pointer; font-family: var(--feri-font-text); font-size: 16px; }
    .checkbox-label input { margin-right: 10px; }

    /* MODIFICA: Stile per il select di ordinamento */
    .orderby-select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-family: var(--feri-font-text);
        font-size: 16px;
        background-color: #f9f9f9;
    }

    .filter-buttons { display: flex; gap: 15px; margin-top: 25px; padding-top: 25px; border-top: 1px solid #f0f0f0; }
    .apply-filters-btn, .clear-filters-btn { padding: 12px 24px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: 600; transition: all 0.3s ease; flex: 1; text-transform: uppercase; font-family: var(--feri-font-buttons); }
    .apply-filters-btn { background: var(--feri-primary, #AD1736); color: white; }
    .clear-filters-btn { background: #f0f0f0; color: #666; border: 1px solid #ddd; }
    
    /* Effetto di caricamento AJAX (invariato) */
    ul.products, .woocommerce-loop-product__link, .woocommerce-no-products-found { transition: opacity 0.3s ease; }
    .loading-filters > *:not(.loading-overlay) { opacity: 0.3; }
    .loading-filters { position: relative; }
    .loading-filters::after {
        content: '';
        position: absolute;
        top: 40%;
        left: 50%;
        width: 40px;
        height: 40px;
        margin-top: -20px;
        margin-left: -20px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid var(--feri-primary, #AD1736);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        z-index: 11;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    </style>
    <?php
}