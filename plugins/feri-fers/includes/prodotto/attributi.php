<?php
/*
 * Questo codice aggiunge un bottone "Guida alle taglie" accanto
 * all'attributo 'Taglia' e crea un modale Bootstrap con il contenuto
 * di una pagina specifica.
 */

// ---- PARTE 1: Aggiunge il bottone accanto all'etichetta dell'attributo ----

add_filter( 'woocommerce_attribute_label', 'aggiungi_bottone_guida_taglie', 10, 3 );

function aggiungi_bottone_guida_taglie( $label, $name, $product ) {
    
    // Controlla se il nome dell'attributo è 'pa_taglia' (lo slug di "Taglia")
    // Se il tuo slug è diverso, modificalo qui.
    if ( 'pa_taglia' === $name ) {
        
        // Aggiunge il bottone all'etichetta.
        // Utilizza gli attributi data-bs-* di Bootstrap 5 per aprire il modale.
        // Se usi Bootstrap 4, cambia 'data-bs-toggle' in 'data-toggle' e 'data-bs-target' in 'data-target'.
        $label .= ' <button type="button" class="btnGuidaTaglia" data-bs-toggle="modal" data-bs-target="#guidaTaglieModal">Guida alle taglie</button>';
    }
    
    return $label;
}


// ---- PARTE 2: Crea e aggiunge il modale nel footer del sito ----

add_action( 'wp_footer', 'aggiungi_modale_guida_taglie' );

function aggiungi_modale_guida_taglie() {
    
    // Mostra il modale solo nelle pagine di prodotto singolo
    if ( ! is_product() ) {
        return;
    }
    
    // --- !!! MODIFICA QUESTO !!! ---
    // Inserisci qui l'ID della pagina che hai creato allo Step 1.
    $page_id = 123; 
    
    // Recupera il contenuto della pagina
    $page_content = get_post( $page_id );
    
    if ( ! $page_content ) {
        return; // Non fare nulla se la pagina non esiste
    }
    
    // Applica i filtri di contenuto per processare shortcode, paragrafi automatici, etc.
    $content = apply_filters( 'the_content', $page_content->post_content );

    // Codice HTML del modale di Bootstrap 5
    // Se usi Bootstrap 4, la struttura è molto simile ma potresti dover aggiustare le classi del bottone di chiusura.
    ?>
    <div class="modal fade" id="guidaTaglieModal" tabindex="-1" aria-labelledby="guidaTaglieModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="guidaTaglieModalLabel"><?php echo esc_html($page_content->post_title); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php echo $content; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * ===================================================================
 * Swatches Colorati per Attributo 'Materiale' - CODICE
 * ===================================================================
 * PARTE 1: Aggiunge un campo colore nel backend per i termini dell'attributo.
 */

// NOTA: Sostituisci 'pa_materiale' se lo slug del tuo attributo è diverso.
$attribute_slug = 'pa_materiale';

// 1. Mostra il campo nella pagina di aggiunta di un nuovo termine
add_action( "{$attribute_slug}_add_form_fields", 'aggiungi_campo_colore_per_attributo', 10, 1 );
function aggiungi_campo_colore_per_attributo( $taxonomy ) {
    ?>
    <div class="form-field">
        <label for="term-color">Colore</label>
        <input type="text" name="term_color" id="term-color" value="" class="color-picker" />
        <p>Scegli un colore per questo termine (es. #FFD31A).</p>
    </div>
    <?php
}

// 2. Mostra il campo nella pagina di modifica di un termine esistente
add_action( "{$attribute_slug}_edit_form_fields", 'modifica_campo_colore_per_attributo', 10, 2 );
function modifica_campo_colore_per_attributo( $term, $taxonomy ) {
    $color = get_term_meta( $term->term_id, 'color', true );
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="term-color">Colore</label></th>
        <td>
            <input type="text" name="term_color" id="term-color" value="<?php echo esc_attr( $color ); ?>" class="color-picker" />
            <p class="description">Scegli un colore per questo termine (es. #A09299).</p>
        </td>
    </tr>
    <?php
}

// 3. Salva il valore del campo colore quando si crea o si modifica un termine
add_action( "create_{$attribute_slug}", 'salva_colore_attributo' );
add_action( "edit_{$attribute_slug}", 'salva_colore_attributo' );
function salva_colore_attributo( $term_id ) {
    if ( isset( $_POST['term_color'] ) && ! empty( $_POST['term_color'] ) ) {
        update_term_meta( $term_id, 'color', sanitize_hex_color( $_POST['term_color'] ) );
    } else {
        delete_term_meta( $term_id, 'color' );
    }
}

// 4. Abilita il color picker di WordPress per un'esperienza migliore
add_action( 'admin_enqueue_scripts', 'abilita_wp_color_picker' );
function abilita_wp_color_picker( $hook ) {
    // Carica lo script solo nelle pagine di modifica delle tassonomie (attributi)
    if ( 'term.php' !== $hook && 'edit-tags.php' !== $hook ) {
        return;
    }
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );
    add_action( 'admin_footer', function() {
        echo '<script>jQuery(function($){ $(".color-picker").wpColorPicker(); });</script>';
    }, 100 );
}
/**
 * PARTE 2: Mostra i campioni colorati (swatches) nella pagina prodotto.
 */ 
add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'mostra_swatches_al_posto_del_dropdown', 20, 2 );

function mostra_swatches_al_posto_del_dropdown( $html, $args ) {
    // Esegui solo per il nostro attributo 'pa_materiale'
    if ( $args['attribute'] !== 'pa_materiale' ) {
        return $html;
    }

    $options   = $args['options'];
    $product   = $args['product'];
    $attribute = $args['attribute'];
    
    if ( empty( $options ) && ! empty( $product ) && ! empty( $attribute ) ) {
        $attributes = $product->get_variation_attributes();
        $options    = $attributes[ $attribute ];
    }
    
    $selected_value = ( isset( $_REQUEST[ 'attribute_' . $attribute ] ) ) ? wc_clean( wp_unslash( $_REQUEST[ 'attribute_' . $attribute ] ) ) : $product->get_variation_default_attribute( $attribute );
    $selected_name = ''; // <-- NUOVA VARIABILE: per memorizzare il nome selezionato

    // Inizia a creare l'output HTML personalizzato
    $swatches_html = '<div class="custom-swatches-container">'; // <-- NUOVO: un contenitore generale
    $swatches_html .= '<div class="custom-swatches" data-attribute_name="attribute_' . esc_attr( $attribute ) . '">';
    
    if ( ! empty( $options ) ) {
        if ( $product && taxonomy_exists( $attribute ) ) {
            foreach ( $options as $option_slug ) {
                $term = get_term_by( 'slug', $option_slug, $attribute );
                if ( ! is_wp_error( $term ) && $term ) {
                    $color = get_term_meta( $term->term_id, 'color', true );
                    $is_selected = ( $option_slug === $selected_value ) ? 'selected' : '';

                    // NUOVO: Se questo termine è selezionato, salviamo il suo nome
                    if($is_selected) {
                        $selected_name = $term->name;
                    }
                    
                    $border_style = ( strtolower($color) === '#ffffff' ) ? 'border: 1px solid #ccc;' : '';

                    $swatches_html .= sprintf(
                        '<div class="swatch %s" data-value="%s" style="background-color:%s; %s" title="%s"></div>',
                        esc_attr( $is_selected ),
                        esc_attr( $option_slug ),
                        esc_attr( $color ),
                        $border_style,
                        esc_attr( $term->name )
                    );
                }
            }
        }
    }
    
    $swatches_html .= '</div>'; // Chiusura di .custom-swatches

    // NUOVO: Aggiungiamo il div per mostrare il nome del materiale selezionato
    $swatches_html .= '<div class="selected-material-name">';
    if ( ! empty($selected_name) ) {
        $swatches_html .= esc_html($selected_name);
    }
    $swatches_html .= '</div>';

    $swatches_html .= '</div>'; // Chiusura di .custom-swatches-container

    // Aggiungiamo anche il dropdown originale, ma lo nascondiamo.
    $html = str_replace('<select', '<select style="display:none;"', $html);
    
    return $swatches_html . $html;
}

add_action( 'wp_footer', 'aggiungi_script_per_swatches' );
function aggiungi_script_per_swatches() {
    // Esegui lo script solo nelle pagine prodotto
    if ( ! is_product() ) {
        return;
    }
    ?>
    <script type="text/javascript">
    jQuery(function($) {
        
        $(document).on('click', '.custom-swatches .swatch', function() {
            // --- INIZIO DEBUG ---
            console.clear(); // Pulisce la console per una lettura chiara
            console.log("--- DEBUG SWATCH ATTIVATO ---");

            var swatch = $(this);
            var value = swatch.data('value');
            var name = swatch.attr('title');
            var container = swatch.closest('.custom-swatches-container');
            var attributeName = swatch.closest('.custom-swatches').data('attribute_name');
            var $selectDropdown = $('select[name="' + attributeName + '"]');

            console.log("1. Click rilevato su:", name, "(valore: " + value + ")");

            // Controlliamo se il dropdown nascosto esiste
            if ($selectDropdown.length > 0) {
                console.log("2. OK: Dropdown nascosto trovato nel codice.");
            } else {
                console.error("2. ERRORE: Dropdown nascosto NON trovato! Il selettore usato era:", 'select[name="' + attributeName + '"]');
                return; // Interrompe lo script se non trova l'elemento fondamentale
            }

            // AGGIORNIAMO IL NOME (Questa parte già funziona)
            container.find('.selected-material-name').html(name);
            console.log("3. OK: Nome del materiale aggiornato sotto i pallini.");

            // AGGIORNIAMO LO STILE (Questa parte non sta funzionando)
            swatch.siblings().removeClass('selected');
            swatch.addClass('selected');
            console.log("4. OK: Stile 'selected' applicato al pallino cliccato.");

            // SIMULIAMO LA SELEZIONE PER WOOCOMMERCE (Questa è la parte cruciale che probabilmente fallisce)
            console.log("5. PROVO a simulare il cambio nel dropdown per WooCommerce...");
            $selectDropdown.val(value).trigger('change');
            console.log("6. FATTO: Evento 'change' inviato a WooCommerce.");
            console.log("--- FINE DEBUG ---");
            // --- FINE DEBUG ---
        });

        // Opzionale: Nasconde il testo se la selezione viene resettata
        $(document).on('click', '.reset_variations', function(){
            $(this).closest('.variations_form').find('.selected-material-name').html('');
        });

    });
    </script>
    <?php
}
// 2. Gestisce il reindirizzamento del pulsante "Acquista Subito"
add_filter( 'woocommerce_add_to_cart_redirect', 'redirect_to_checkout_if_buy_now' );
function redirect_to_checkout_if_buy_now( $url ) {
    // Se il pulsante "buy_now" è stato premuto
    if ( isset( $_REQUEST['buy_now'] ) && $_REQUEST['buy_now'] == 'true' ) {
        // Rimuovi eventuali messaggi di successo per un'esperienza più pulita
        wc_clear_notices();
        // Restituisci l'URL della pagina di checkout
        return wc_get_checkout_url();
    }
    // Altrimenti, mantieni il comportamento di default
    return $url;
}