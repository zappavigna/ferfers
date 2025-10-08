<?php
/**
 * Edit address form
 *
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$page_title = ( 'billing' === $load_address ) ? esc_html__( 'Indirizzo di Fatturazione', 'textdomain' ) : esc_html__( 'Indirizzo di Spedizione', 'textdomain' );
$page_icon = ( 'billing' === $load_address ) ? 'bi-credit-card' : 'bi-truck';

do_action( 'woocommerce_before_edit_account_address_form' ); ?>

<div class="feri-address-edit-simple">
    
    <!-- Simple Header -->
    <div class="simple-header">
        <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>" class="back-button">
            <i class="bi bi-arrow-left"></i>
            <span><?php esc_html_e( 'Indietro', 'textdomain' ); ?></span>
        </a>
        <h1 class="page-title">
            <i class="bi <?php echo esc_attr( $page_icon ); ?>"></i>
            <?php echo esc_html( $page_title ); ?>
        </h1>
    </div>

    <!-- Clean Form -->
    <div class="address-form-container">
        <form method="post" class="simple-address-form">
            
            <?php do_action( "woocommerce_before_edit_address_form_{$load_address}" ); ?>

            <!-- Personal Info -->
            <div class="form-section">
                <h3 class="section-title"><?php esc_html_e( 'Informazioni Personali', 'textdomain' ); ?></h3>
                <div class="form-row-group">
                    <?php
                    // Nome e Cognome
                    if ( isset( $address[$load_address . '_first_name'] ) ) {
                        woocommerce_form_field( $load_address . '_first_name', $address[$load_address . '_first_name'], wc_get_post_data_by_key( $load_address . '_first_name', $address[$load_address . '_first_name']['value'] ) );
                    }
                    if ( isset( $address[$load_address . '_last_name'] ) ) {
                        woocommerce_form_field( $load_address . '_last_name', $address[$load_address . '_last_name'], wc_get_post_data_by_key( $load_address . '_last_name', $address[$load_address . '_last_name']['value'] ) );
                    }
                    ?>
                </div>
                
                <?php
                // Azienda
                if ( isset( $address[$load_address . '_company'] ) ) {
                    woocommerce_form_field( $load_address . '_company', $address[$load_address . '_company'], wc_get_post_data_by_key( $load_address . '_company', $address[$load_address . '_company']['value'] ) );
                }
                ?>
            </div>

            <!-- Address Info -->
            <div class="form-section">
                <h3 class="section-title"><?php esc_html_e( 'Indirizzo', 'textdomain' ); ?></h3>
                <?php
                // Paese
                if ( isset( $address[$load_address . '_country'] ) ) {
                    woocommerce_form_field( $load_address . '_country', $address[$load_address . '_country'], wc_get_post_data_by_key( $load_address . '_country', $address[$load_address . '_country']['value'] ) );
                }
                
                // Indirizzo
                if ( isset( $address[$load_address . '_address_1'] ) ) {
                    woocommerce_form_field( $load_address . '_address_1', $address[$load_address . '_address_1'], wc_get_post_data_by_key( $load_address . '_address_1', $address[$load_address . '_address_1']['value'] ) );
                }
                if ( isset( $address[$load_address . '_address_2'] ) ) {
                    woocommerce_form_field( $load_address . '_address_2', $address[$load_address . '_address_2'], wc_get_post_data_by_key( $load_address . '_address_2', $address[$load_address . '_address_2']['value'] ) );
                }
                ?>
                
                <div class="form-row-group">
                    <?php
                    // Città e CAP
                    if ( isset( $address[$load_address . '_city'] ) ) {
                        woocommerce_form_field( $load_address . '_city', $address[$load_address . '_city'], wc_get_post_data_by_key( $load_address . '_city', $address[$load_address . '_city']['value'] ) );
                    }
                    if ( isset( $address[$load_address . '_postcode'] ) ) {
                        woocommerce_form_field( $load_address . '_postcode', $address[$load_address . '_postcode'], wc_get_post_data_by_key( $load_address . '_postcode', $address[$load_address . '_postcode']['value'] ) );
                    }
                    ?>
                </div>
                
                <?php
                // Provincia/Stato
                if ( isset( $address[$load_address . '_state'] ) ) {
                    woocommerce_form_field( $load_address . '_state', $address[$load_address . '_state'], wc_get_post_data_by_key( $load_address . '_state', $address[$load_address . '_state']['value'] ) );
                }
                ?>
            </div>

            <!-- Contact Info -->
            <div class="form-section">
                <h3 class="section-title"><?php esc_html_e( 'Contatti', 'textdomain' ); ?></h3>
                <?php
                // Telefono
                if ( isset( $address[$load_address . '_phone'] ) ) {
                    woocommerce_form_field( $load_address . '_phone', $address[$load_address . '_phone'], wc_get_post_data_by_key( $load_address . '_phone', $address[$load_address . '_phone']['value'] ) );
                }
                
                // Email (solo per fatturazione)
                if ( 'billing' === $load_address && isset( $address['billing_email'] ) ) {
                    woocommerce_form_field( 'billing_email', $address['billing_email'], wc_get_post_data_by_key( 'billing_email', $address['billing_email']['value'] ) );
                }
                ?>
            </div>

            <?php do_action( "woocommerce_after_edit_address_form_{$load_address}" ); ?>

            <!-- Simple Actions -->
            <div class="form-actions">
                <button type="submit" class="save-button" name="save_address" value="<?php esc_attr_e( 'Salva', 'textdomain' ); ?>">
                    <i class="bi bi-check-lg"></i>
                    <?php esc_html_e( 'Salva Indirizzo', 'textdomain' ); ?>
                </button>
            </div>

            <?php wp_nonce_field( 'woocommerce-edit_address', 'woocommerce-edit-address-nonce' ); ?>
            <input type="hidden" name="action" value="edit_address" />
        </form>
    </div>

    <!-- OpenStreetMap -->
    <div class="map-section">
        <h3 class="section-title">
            <i class="bi bi-pin-map"></i>
            <?php esc_html_e( 'Posizione sulla Mappa', 'textdomain' ); ?>
        </h3>
        <div id="address-map" class="leaflet-map"></div>
        <p class="map-info"><?php esc_html_e( 'La mappa mostra la posizione approssimativa basata sull\'indirizzo inserito.', 'textdomain' ); ?></p>
    </div>

</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
jQuery(document).ready(function($) {
    // Inizializza la mappa
    var map = L.map('address-map').setView([45.4642, 9.1900], 13); // Milano di default
    
    // Tile layer OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    var marker = null;
    
    // Funzione per aggiornare la mappa
    function updateMap() {
        var address = '';
        var city = $('#<?php echo $load_address; ?>_city').val();
        var postcode = $('#<?php echo $load_address; ?>_postcode').val();
        var street = $('#<?php echo $load_address; ?>_address_1').val();
        var country = $('#<?php echo $load_address; ?>_country option:selected').text();
        
        if (street) address += street + ', ';
        if (postcode) address += postcode + ' ';
        if (city) address += city + ', ';
        if (country) address += country;
        
        if (address.length > 10) {
            // Usa Nominatim (servizio gratuito di OpenStreetMap) per geocoding
            $.getJSON('https://nominatim.openstreetmap.org/search', {
                q: address,
                format: 'json',
                limit: 1
            }, function(data) {
                if (data.length > 0) {
                    var lat = parseFloat(data[0].lat);
                    var lon = parseFloat(data[0].lon);
                    
                    // Rimuovi marker precedente
                    if (marker) map.removeLayer(marker);
                    
                    // Aggiungi nuovo marker
                    marker = L.marker([lat, lon]).addTo(map);
                    map.setView([lat, lon], 15);
                    
                    // Popup con indirizzo
                    marker.bindPopup('<b><?php echo esc_js( $page_title ); ?></b><br>' + address).openPopup();
                }
            });
        }
    }
    
    // Aggiorna mappa quando cambiano i campi
    $('#<?php echo $load_address; ?>_address_1, #<?php echo $load_address; ?>_city, #<?php echo $load_address; ?>_postcode, #<?php echo $load_address; ?>_country').on('change blur', function() {
        setTimeout(updateMap, 500);
    });
    
    // Carica mappa iniziale se ci sono dati
    updateMap();
});
</script>

<style>
    .woocommerce form .form-row-first, .woocommerce form .form-row-last, .woocommerce-page form .form-row-first, .woocommerce-page form .form-row-last {
        width: 100% !important;
    }
</style>