<?php
/**
 * Template Name: Feri Login Page
 * 
 * @package Astra Child
 */

get_header(); ?>

<div class="feri-auth-wrapper">
    <!-- Background decorativo -->
    <div class="feri-auth-bg"></div>
    
    <!-- Container principale -->
    <div class="container">
        <div class="feri-auth-container feri-login-container">
            <div class="feri-auth-card">
                <!-- Header -->
                <div class="feri-auth-header">
                    <h1>Feri Fer's</h1>
                    <p>Bentornato nel tuo account</p>
                </div>

                <!-- Body -->
                <div class="feri-auth-body">
                    <!-- Form di login -->
                    <div class="feri-login-form">
                        <?php echo do_shortcode('[wppb-login]'); ?>
                    </div>

                    <!-- Link aggiuntivi -->
                    <div class="feri-form-links">
                        <a href="<?php echo esc_url(home_url('/password-reset')); ?>">
                            Password dimenticata?
                        </a>
                        <a href="<?php echo esc_url(home_url('/help')); ?>">
                            Hai bisogno di aiuto?
                        </a>
                    </div>
                </div>

                <!-- Footer -->
                <div class="feri-auth-footer">
                    <p>Non hai ancora un account?</p>
                    <a href="<?php echo esc_url(home_url('/registrazione')); ?>" class="feri-switch-link">
                        Registrati ora
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>