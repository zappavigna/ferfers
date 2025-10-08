<?php
/**
 * Template Name: Feri Register Page
 * 
 * @package Astra Child
 */

get_header(); ?>

<div class="feri-auth-wrapper">
    <!-- Background decorativo -->
    <div class="feri-auth-bg"></div>
    
    <!-- Container principale -->
    <div class="container">
        <div class="feri-auth-container feri-register-container">
            <div class="feri-auth-card">
                <!-- Header -->
                <div class="feri-auth-header">
                    <h1>Feri Fer's</h1>
                    <p>Crea il tuo nuovo account</p>
                </div>

                <!-- Body -->
                <div class="feri-auth-body">
                    <!-- Progress Steps -->
                    <div class="feri-progress-steps">
                        <div class="progress-step">
                            <div class="step-circle active">1</div>
                            <div class="step-line"></div>
                            <div class="step-circle">2</div>
                            <div class="step-line"></div>
                            <div class="step-circle">3</div>
                        </div>
                    </div>

                    <!-- Benefits -->
                    <div class="feri-benefits">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div class="benefit-text">Ordini più veloci</div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="benefit-text">Pagamenti sicuri</div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div class="benefit-text">Traccia spedizioni</div>
                        </div>
                    </div>

                    <!-- Form di registrazione -->
                    <div class="feri-register-form">
                        <?php echo do_shortcode('[wppb-register]'); ?>
                    </div>

                    <!-- Security Notice -->
                    <div class="feri-security-notice">
                        <i class="fas fa-lock"></i>
                        <p>I tuoi dati sono protetti con crittografia SSL. Rispettiamo la tua privacy e non condivideremo mai le tue informazioni con terze parti.</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="feri-auth-footer">
                    <p>Hai già un account?</p>
                    <a href="<?php echo esc_url(home_url('/login')); ?>" class="feri-switch-link">
                        Accedi ora
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>