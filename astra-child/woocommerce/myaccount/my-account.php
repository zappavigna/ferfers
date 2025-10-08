<?php
/**
 * My Account page
 * 
 * @package Feri Fers
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="feri-account-wrapper">
    <div class="container">
         

        <div class="feri-account-container">
            
            <!-- Sidebar Navigation -->
            <aside class="feri-account-sidebar">
                <?php
                /**
                 * My Account navigation
                 */
                do_action( 'woocommerce_account_navigation' );
                ?>
            </aside>

            <!-- Main Content -->
            <main class="feri-account-content">
                <?php
                /**
                 * My Account content
                 */
                do_action( 'woocommerce_account_content' );
                ?>
            </main>
            
        </div>
    </div>
</div>

<?php
get_footer();
?>