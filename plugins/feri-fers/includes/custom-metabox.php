<?php
// Aggiungi la metabox personalizzata.
function feri_fers_add_meta_box() {
    add_meta_box(
        'feri_fers_metabox',           // ID della metabox
        'Informazioni Aziendali e Social', // Titolo
        'feri_fers_metabox_callback',  // Funzione di callback per il contenuto
        'feri_fers_options',           // Schermata in cui apparirà (la nostra pagina principale)
        'normal',                      // Contesto
        'default'                      // Priorità
    );
}
add_action( 'admin_init', 'feri_fers_add_meta_box' );

// Registra i campi delle impostazioni per il salvataggio.
function feri_fers_register_settings() {
    register_setting( 'feri_fers_options_group', 'feri_fers_settings' );
}
add_action( 'admin_init', 'feri_fers_register_settings' );

// Callback per il contenuto della metabox.
function feri_fers_metabox_callback( $post ) {
    // Recupera le opzioni salvate.
    $options = get_option( 'feri_fers_settings' );
    ?>
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="feri_fers_address" class="form-label">Indirizzo</label>
                <input type="text" name="feri_fers_settings[address]" id="feri_fers_address" class="form-control" value="<?php echo esc_attr( $options['address'] ?? '' ); ?>">
            </div>
            <div class="col-md-6">
                <label for="feri_fers_phone" class="form-label">Telefono</label>
                <input type="text" name="feri_fers_settings[phone]" id="feri_fers_phone" class="form-control" value="<?php echo esc_attr( $options['phone'] ?? '' ); ?>">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="feri_fers_email" class="form-label">Email</label>
                <input type="email" name="feri_fers_settings[email]" id="feri_fers_email" class="form-control" value="<?php echo esc_attr( $options['email'] ?? '' ); ?>">
            </div>
            <div class="col-md-6">
                <label for="feri_fers_whatsapp" class="form-label">WhatsApp</label>
                <input type="text" name="feri_fers_settings[whatsapp]" id="feri_fers_whatsapp" class="form-control" value="<?php echo esc_attr( $options['whatsapp'] ?? '' ); ?>">
            </div>
        </div>

        <h4 class="mt-4">Profili Social</h4>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="feri_fers_facebook" class="form-label"><i class="fa-brands fa-facebook"></i> Facebook URL</label>
                <input type="url" name="feri_fers_settings[facebook]" id="feri_fers_facebook" class="form-control" value="<?php echo esc_attr( $options['facebook'] ?? '' ); ?>">
            </div>
            <div class="col-md-4">
                <label for="feri_fers_tiktok" class="form-label"><i class="fa-brands fa-tiktok"></i> TikTok URL</label>
                <input type="url" name="feri_fers_settings[tiktok]" id="feri_fers_tiktok" class="form-control" value="<?php echo esc_attr( $options['tiktok'] ?? '' ); ?>">
            </div>
            <div class="col-md-4">
                <label for="feri_fers_instagram" class="form-label"><i class="fa-brands fa-instagram"></i> Instagram URL</label>
                <input type="url" name="feri_fers_settings[instagram]" id="feri_fers_instagram" class="form-control" value="<?php echo esc_attr( $options['instagram'] ?? '' ); ?>">
            </div>
        </div>

        <h4 class="mt-4">Dettagli Aziendali</h4>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="feri_fers_piva" class="form-label">Partita IVA</label>
                <input type="text" name="feri_fers_settings[p_iva]" id="feri_fers_piva" class="form-control" value="<?php echo esc_attr( $options['p_iva'] ?? '' ); ?>">
            </div>
            <div class="col-md-4">
                <label for="feri_fers_ragione_sociale" class="form-label">Ragione Sociale</label>
                <input type="text" name="feri_fers_settings[ragione_sociale]" id="feri_fers_ragione_sociale" class="form-control" value="<?php echo esc_attr( $options['ragione_sociale'] ?? '' ); ?>">
            </div>
            <div class="col-md-4">
                <label for="feri_fers_sede_legale" class="form-label">Sede Legale</label>
                <input type="text" name="feri_fers_settings[sede_legale]" id="feri_fers_sede_legale" class="form-control" value="<?php echo esc_attr( $options['sede_legale'] ?? '' ); ?>">
            </div>
        </div>
    </div>
    <?php
}

// Funzione per registrare la tassonomia personalizzata "Collezioni"
function aggiungi_tassonomia_collezioni() {

    $labels = array(
        'name'              => _x( 'Collezioni', 'taxonomy general name' ),
        'singular_name'     => _x( 'Collezione', 'taxonomy singular name' ),
        'search_items'      => __( 'Cerca Collezioni' ),
        'all_items'         => __( 'Tutte le Collezioni' ),
        'parent_item'       => __( 'Collezione Genitore' ),
        'parent_item_colon' => __( 'Collezione Genitore:' ),
        'edit_item'         => __( 'Modifica Collezione' ),
        'update_item'       => __( 'Aggiorna Collezione' ),
        'add_new_item'      => __( 'Aggiungi Nuova Collezione' ),
        'new_item_name'     => __( 'Nome Nuova Collezione' ),
        'menu_name'         => __( 'Collezioni' ),
    );

    $args = array(
        'hierarchical'      => true, // Imposta su 'true' per avere uno stile simile alle categorie (gerarchico), 'false' per uno stile simile ai tag
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'collezioni' ), // L'URL della tassonomia
    );

    register_taxonomy( 'collezioni', array( 'product' ), $args );

}
add_action( 'init', 'aggiungi_tassonomia_collezioni', 0 );
// 1. Aggiungere il campo immagine alla schermata "Aggiungi Nuova Collezione"
function aggiungi_campo_immagine_a_collezioni_add() {
    ?>
    <div class="form-field">
        <label for="collezione_image_id"><?php _e( 'Immagine', 'textdomain' ); ?></label>
        <input type="hidden" name="collezione_image_id" id="collezione_image_id" class="custom_media_url" value="">
        <div id="collezione-image-wrapper"></div>
        <p>
            <input type="button" class="button button-secondary custom_media_button" id="custom_media_button" name="custom_media_button" value="<?php _e( 'Aggiungi Immagine', 'textdomain' ); ?>" />
            <input type="button" class="button button-secondary custom_media_remove" id="custom_media_remove" name="custom_media_remove" value="<?php _e( 'Rimuovi Immagine', 'textdomain' ); ?>" />
        </p>
    </div>
    <?php
}
add_action( 'collezioni_add_form_fields', 'aggiungi_campo_immagine_a_collezioni_add', 10, 2 );

// 2. Aggiungere il campo immagine alla schermata "Modifica Collezione"
function aggiungi_campo_immagine_a_collezioni_edit( $term ) {
    $image_id = get_term_meta( $term->term_id, 'collezione_image_id', true );
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="collezione_image_id"><?php _e( 'Immagine', 'textdomain' ); ?></label></th>
        <td>
            <input type="hidden" name="collezione_image_id" id="collezione_image_id" value="<?php echo esc_attr( $image_id ); ?>">
            <div id="collezione-image-wrapper">
                <?php if ( $image_id ) { ?>
                    <?php echo wp_get_attachment_image( $image_id, 'thumbnail' ); ?>
                <?php } ?>
            </div>
            <p>
                <input type="button" class="button button-secondary custom_media_button" id="custom_media_button" value="<?php _e( 'Aggiungi / Cambia Immagine', 'textdomain' ); ?>" />
                <input type="button" class="button button-secondary custom_media_remove" id="custom_media_remove" value="<?php _e( 'Rimuovi Immagine', 'textdomain' ); ?>" />
            </p>
        </td>
    </tr>
    <?php
}
add_action( 'collezioni_edit_form_fields', 'aggiungi_campo_immagine_a_collezioni_edit', 10, 2 );

// 3. Salvare il valore del campo personalizzato
function salva_meta_immagine_collezione( $term_id ) {
    if ( isset( $_POST['collezione_image_id'] ) && '' !== $_POST['collezione_image_id'] ){
        update_term_meta( $term_id, 'collezione_image_id', absint( $_POST['collezione_image_id'] ) );
    } else {
        delete_term_meta( $term_id, 'collezione_image_id' );
    }
}
add_action( 'created_collezioni', 'salva_meta_immagine_collezione', 10, 2 );
add_action( 'edited_collezioni', 'salva_meta_immagine_collezione', 10, 2 );
