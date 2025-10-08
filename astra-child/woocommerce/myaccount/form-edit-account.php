<?php
/**
 * Edit account form
 *
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_edit_account_form' ); ?>

<div class="feri-account-edit">
    
    <!-- Page Header -->
    <div class="feri-page-header">
        <h1 class="page-title">
            <i class="bi bi-person-gear"></i>
            <?php esc_html_e( 'Dettagli Account', 'textdomain' ); ?>
        </h1>
        <p class="page-subtitle">
            <?php esc_html_e( 'Gestisci le tue informazioni personali e le credenziali di accesso.', 'textdomain' ); ?>
        </p>
    </div>

    <!-- Account Form -->
    <form class="woocommerce-EditAccountForm feri-edit-account-form" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?>>
        
        <!-- Personal Information Section -->
        <div class="form-section">
            <h2 class="section-title">
                <i class="bi bi-person"></i>
                <?php esc_html_e( 'Informazioni Personali', 'textdomain' ); ?>
            </h2>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="account_first_name">
                        <?php esc_html_e( 'Nome', 'textdomain' ); ?>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" 
                               class="form-control" 
                               name="account_first_name" 
                               id="account_first_name" 
                               autocomplete="given-name" 
                               value="<?php echo esc_attr( $user->first_name ); ?>" 
                               required />
                    </div>
                </div>

                <div class="form-group">
                    <label for="account_last_name">
                        <?php esc_html_e( 'Cognome', 'textdomain' ); ?>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" 
                               class="form-control" 
                               name="account_last_name" 
                               id="account_last_name" 
                               autocomplete="family-name" 
                               value="<?php echo esc_attr( $user->last_name ); ?>" 
                               required />
                    </div>
                </div>

                <div class="form-group">
                    <label for="account_display_name">
                        <?php esc_html_e( 'Nome visualizzato', 'textdomain' ); ?>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-badge-hd"></i>
                        <input type="text" 
                               class="form-control" 
                               name="account_display_name" 
                               id="account_display_name" 
                               value="<?php echo esc_attr( $user->display_name ); ?>" 
                               required />
                    </div>
                    <small class="form-text">
                        <?php esc_html_e( 'Questo sarà il modo in cui il tuo nome verrà visualizzato nelle recensioni.', 'textdomain' ); ?>
                    </small>
                </div>

                <div class="form-group">
                    <label for="account_email">
                        <?php esc_html_e( 'Indirizzo email', 'textdomain' ); ?>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-envelope"></i>
                        <input type="email" 
                               class="form-control" 
                               name="account_email" 
                               id="account_email" 
                               autocomplete="email" 
                               value="<?php echo esc_attr( $user->user_email ); ?>" 
                               required />
                    </div>
                </div>
            </div>
        </div>

        <!-- Password Change Section -->
        <div class="form-section">
            <h2 class="section-title">
                <i class="bi bi-shield-lock"></i>
                <?php esc_html_e( 'Cambia Password', 'textdomain' ); ?>
            </h2>
            
            <div class="password-info">
                <i class="bi bi-info-circle"></i>
                <p><?php esc_html_e( 'Lascia vuoti questi campi se non vuoi cambiare la password.', 'textdomain' ); ?></p>
            </div>
            
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="password_current">
                        <?php esc_html_e( 'Password attuale', 'textdomain' ); ?>
                    </label>
                    <div class="input-wrapper password-wrapper">
                        <i class="bi bi-lock"></i>
                        <input type="password" 
                               class="form-control" 
                               name="password_current" 
                               id="password_current" 
                               autocomplete="off" />
                        <button type="button" class="toggle-password" data-target="password_current">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_1">
                        <?php esc_html_e( 'Nuova password', 'textdomain' ); ?>
                    </label>
                    <div class="input-wrapper password-wrapper">
                        <i class="bi bi-lock"></i>
                        <input type="password" 
                               class="form-control" 
                               name="password_1" 
                               id="password_1" 
                               autocomplete="off" />
                        <button type="button" class="toggle-password" data-target="password_1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="password-strength-wrapper"></div>
                </div>

                <div class="form-group">
                    <label for="password_2">
                        <?php esc_html_e( 'Conferma nuova password', 'textdomain' ); ?>
                    </label>
                    <div class="input-wrapper password-wrapper">
                        <i class="bi bi-lock"></i>
                        <input type="password" 
                               class="form-control" 
                               name="password_2" 
                               id="password_2" 
                               autocomplete="off" />
                        <button type="button" class="toggle-password" data-target="password_2">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Password Requirements -->
            <div class="password-requirements">
                <h4><?php esc_html_e( 'La password deve contenere:', 'textdomain' ); ?></h4>
                <ul>
                    <li class="requirement" data-requirement="length">
                        <i class="bi bi-circle"></i>
                        <?php esc_html_e( 'Almeno 8 caratteri', 'textdomain' ); ?>
                    </li>
                    <li class="requirement" data-requirement="lowercase">
                        <i class="bi bi-circle"></i>
                        <?php esc_html_e( 'Una lettera minuscola', 'textdomain' ); ?>
                    </li>
                    <li class="requirement" data-requirement="uppercase">
                        <i class="bi bi-circle"></i>
                        <?php esc_html_e( 'Una lettera maiuscola', 'textdomain' ); ?>
                    </li>
                    <li class="requirement" data-requirement="number">
                        <i class="bi bi-circle"></i>
                        <?php esc_html_e( 'Un numero', 'textdomain' ); ?>
                    </li>
                    <li class="requirement" data-requirement="special">
                        <i class="bi bi-circle"></i>
                        <?php esc_html_e( 'Un carattere speciale', 'textdomain' ); ?>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Additional Settings -->
        <div class="form-section">
            <h2 class="section-title">
                <i class="bi bi-gear"></i>
                <?php esc_html_e( 'Impostazioni Aggiuntive', 'textdomain' ); ?>
            </h2>
            
            <div class="settings-list">
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="newsletter" value="1" <?php checked( get_user_meta( $user->ID, 'newsletter', true ), '1' ); ?>>
                    <span class="checkbox-custom"></span>
                    <span class="checkbox-label">
                        <strong><?php esc_html_e( 'Newsletter', 'textdomain' ); ?></strong>
                        <small><?php esc_html_e( 'Ricevi aggiornamenti sui nuovi prodotti e offerte esclusive', 'textdomain' ); ?></small>
                    </span>
                </label>
                
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="order_updates" value="1" <?php checked( get_user_meta( $user->ID, 'order_updates', true ), '1' ); ?>>
                    <span class="checkbox-custom"></span>
                    <span class="checkbox-label">
                        <strong><?php esc_html_e( 'Aggiornamenti ordini', 'textdomain' ); ?></strong>
                        <small><?php esc_html_e( 'Ricevi notifiche SMS per gli aggiornamenti degli ordini', 'textdomain' ); ?></small>
                    </span>
                </label>
            </div>
        </div>

        <?php do_action( 'woocommerce_edit_account_form' ); ?>

        <!-- Form Actions -->
        <div class="form-actions">
            <?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
            <button type="submit" class="btn-save" name="save_account_details" value="<?php esc_attr_e( 'Salva modifiche', 'textdomain' ); ?>">
                <i class="bi bi-check-circle"></i>
                <?php esc_html_e( 'Salva modifiche', 'textdomain' ); ?>
            </button>
            <input type="hidden" name="action" value="save_account_details" />
        </div>

    </form>

    <?php do_action( 'woocommerce_after_edit_account_form' ); ?>

    <!-- Security Info -->
    <div class="security-info">
        <h3>
            <i class="bi bi-shield-check"></i>
            <?php esc_html_e( 'La tua sicurezza è importante', 'textdomain' ); ?>
        </h3>
        <p><?php esc_html_e( 'Non condividiamo mai le tue informazioni personali con terze parti. Tutti i dati sono protetti con crittografia SSL.', 'textdomain' ); ?></p>
    </div>

</div>

<style>
    .form-control {
        padding: 0 0 0 45px !important;
    }
</style>