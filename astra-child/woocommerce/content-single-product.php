<?php
defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked wc_print_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

	<div class="product-gallery-summary-wrapper">
		<?php
		/**
		 * Hook: woocommerce_before_single_product_summary.
		 *
		 * @hooked woocommerce_show_product_sale_flash - 10
		 * @hooked woocommerce_show_product_images - 20
		 */
		do_action( 'woocommerce_before_single_product_summary' );
		?>

		<div class="summary entry-summary">
			<?php
			/**
			 * ==========================================================
			 * INIZIO BLOCCO CON ORDINE PERSONALIZZATO
			 * ==========================================================
			 * Qui definiamo manualmente l'ordine degli elementi.
			 */
			
			// 1. Titolo
			woocommerce_template_single_title();

			// 2. Breve Descrizione
			woocommerce_template_single_excerpt();

			// 3. Prezzo
			woocommerce_template_single_price();
			
			// 4. Variazioni e pulsante Aggiungi al Carrello
			woocommerce_template_single_add_to_cart();

			/**
			 * ==========================================================
			 * NUOVO BLOCCO: DESCRIZIONE E FISARMONICA
			 * Inserito direttamente qui per avere il controllo totale.
			 * ==========================================================
			 */
			
			// Recupera i dati dai campi personalizzati
			$reso_spedizioni     = get_post_meta( $product->get_id(), '_reso_spedizioni', true );
			$dettagli_specifiche = get_post_meta( $product->get_id(), '_dettagli_specifiche', true );
			?>
			<div class="custom-product-info-wrapper" style="width: 100%; clear: both;">

				<?php // Mostra la descrizione completa del prodotto ?>
				<div class="woocommerce-product-details__description"> 
					<?php the_content(); ?>
				</div>
				
				<?php // Mostra la fisarmonica (accordion) ?>
				<div class="accordion accordion-flush" id="productInfoAccordion" style="margin-top: 30px;">
					
					<?php // Pannello 1: Reso e Spedizioni ?>
					<?php if ( ! empty( $reso_spedizioni ) ) : ?>
						<div class="accordion-item">
							<h2 class="accordion-header" id="flush-headingOne">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
									Reso e spedizioni
								</button>
							</h2>
							<div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#productInfoAccordion">
								<div class="accordion-body"><?php echo wpautop( $reso_spedizioni ); ?></div>
							</div>
						</div>
					<?php endif; ?>

					<?php // Pannello 2: Dettagli e Specifiche ?>
					<?php if ( ! empty( $dettagli_specifiche ) ) : ?>
						<div class="accordion-item">
							<h2 class="accordion-header" id="flush-headingTwo">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
									Dettagli e specifiche
								</button>
							</h2>
							<div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#productInfoAccordion">
								<div class="accordion-body"><?php echo wpautop( $dettagli_specifiche ); ?></div>
							</div>
						</div>
					<?php endif; ?>

					<?php // Pannello 3: Form di Contatto ?>
					<div class="accordion-item">
						<h2 class="accordion-header" id="flush-headingThree">
							<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
								Hai delle domande?
							</button>
						</h2>
						<div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#productInfoAccordion">
							<div class="accordion-body">
								<?php 
								echo do_shortcode( '[contact-form-7 id="ab41c33" title="Prodotti"]' );
								?>
							</div>
						</div> 
					</div>

				</div> <?php // Fine Accordion ?>
			</div> <?php // Fine custom-product-info-wrapper ?>

			<?php
			/**
			 * ==========================================================
			 * FINE BLOCCO PERSONALIZZATO
			 * ==========================================================
			 */
			
			// Mostriamo le meta (SKU, Categorie) alla fine
			woocommerce_template_single_meta();
			?>
		</div>
	</div>

	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
	// Commentiamo o rimuoviamo i tab di default per non averli duplicati
	// do_action( 'woocommerce_after_single_product_summary' );
	?>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>