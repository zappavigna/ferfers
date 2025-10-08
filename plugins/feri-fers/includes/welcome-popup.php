<?php
/**
 * Welcome Popup Modal per Feri Fers
 * File: includes/welcome-popup.php
 */

// Aggiungi il modale al footer del sito
function feri_fers_add_welcome_popup() {
    // Mostra solo agli utenti non loggati
    if (is_user_logged_in()) {
        return;
    }
    
    // Controlla se lo sconto benvenuto è abilitato
    $enabled = get_option('feri_fers_welcome_discount_enabled', 'no');
    if ($enabled !== 'yes') {
        return;
    }
    
    $discount_percentage = get_option('feri_fers_welcome_discount_percentage', 10);
    ?>
    
    <!-- Welcome Popup Modal -->
    <div id="feri-welcome-popup" class="feri-popup-overlay">
        <div class="feri-popup-container">
            <span class="feri-popup-close" aria-label="Chiudi">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </span>
            
            <div class="feri-popup-content">
                <h2 class="feri-popup-title">
                    Ricevi il<br>
                    <span class="discount-amount"><?php echo $discount_percentage; ?>% di sconto</span><br>
                    sul tuo ordine
                </h2>
                
                <form id="feri-welcome-form" class="feri-popup-form">
                    <input 
                        type="email" 
                        name="email" 
                        placeholder="Email" 
                        required
                        class="feri-popup-input"
                    >
                    <button type="submit" class="feri-popup-submit">
                        ISCRIVITI
                    </button>
                    <?php wp_nonce_field('feri_welcome_popup', 'feri_welcome_nonce'); ?>
                </form>
                
                <div class="feri-popup-success" style="display: none;">
                    <div class="success-icon">✨</div>
                    <h3>Grazie per l'iscrizione!</h3>
                    <p>Controlla la tua email per ricevere il codice sconto.</p>
                </div>
                
                <div class="feri-popup-error" style="display: none;">
                    <p>Si è verificato un errore. Riprova più tardi.</p>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    /* Popup Overlay */
    .feri-popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 999999;
        backdrop-filter: blur(5px);
        animation: fadeIn 0.3s ease-out;
        padding: 20px; /* <-- AGGIUNGI QUESTO */
        box-sizing: border-box; /* <-- E QUESTO */
    }
    
    .feri-popup-overlay.show {
        display: flex !important;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    /* Popup Container */
    .feri-popup-container {
        background: var(--feri-primary, #AD1736);
        width: 90%;
        max-width: 400px;
        position: relative;
        animation: slideIn 0.4s ease-out;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }
    
    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    /* Close Button */
    .feri-popup-close {
        position: absolute;
        top: 15px;
        right: 15px;
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 5px;
        transition: all 0.3s ease;
        z-index: 10;
        opacity: 0.8;
    }
    
    .feri-popup-close:hover {
        opacity: 1;
        transform: rotate(90deg);
    }
    
    /* Content */
    .feri-popup-content {
        padding: 50px 40px;
        text-align: center;
        color: white;
    }
    
    .feri-popup-title {
        font-family: var(--feri-font-luxury, 'Playfair Display', serif);
        font-size: 32px;
        font-weight: 400;
        line-height: 1.2;
        margin-bottom: 30px;
        color: white;
    }
    
    .discount-amount {
        font-size: 38px;
        font-weight: 700;
    }
    
    /* Form */
    .feri-popup-form {
        max-width: 280px;
        margin: 0 auto;
    }
    
    .feri-popup-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.1);
        color: white;
        font-size: 16px;
        font-family: var(--feri-font-modern, 'Montserrat', sans-serif);
        margin-bottom: 15px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }
    
    .feri-popup-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }
    
    .feri-popup-input:focus {
        outline: none;
        border-color: white;
        background: rgba(255, 255, 255, 0.2);
    }
    
    .feri-popup-submit {
        width: 100%;
        padding: 15px;
        background: white;
        color: var(--feri-primary, #AD1736);
        border: none;
        font-size: 14px;
        font-weight: 700;
        font-family: var(--feri-font-modern, 'Montserrat', sans-serif);
        letter-spacing: 2px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
    }
    
    .feri-popup-submit:hover {
        background: var(--feri-gold, #D4AF37);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }
    
    .feri-popup-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }
    
    /* Success State */
    .feri-popup-success {
        animation: fadeInScale 0.5s ease-out;
    }
    
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .success-icon {
        font-size: 60px;
        margin-bottom: 20px;
    }
    
    .feri-popup-success h3 {
        font-family: var(--feri-font-luxury, 'Playfair Display', serif);
        font-size: 28px;
        margin-bottom: 10px;
        color: white;
    }
    
    .feri-popup-success p {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.9);
        margin: 0;
    }
    
    /* Error State */
    .feri-popup-error {
        color: #ff6b6b;
        background: rgba(255, 255, 255, 0.9);
        padding: 15px;
        border-radius: 5px;
        margin-top: 15px;
    }
    
    /* Mobile Responsive */
    @media (max-width: 480px) {
         .feri-popup-container { 
            margin: 0; /* Opzionale: per resettare eventuali margini */
            width: 100%;
        }
        
        .feri-popup-content {
            padding: 40px 30px;
        }
        
        .feri-popup-title {
            font-size: 26px;
        }
        
        .discount-amount {
            font-size: 32px;
        }
    }
    
    /* Loading State */
    .feri-popup-form.loading .feri-popup-submit {
        position: relative;
        color: transparent;
    }
    
    .feri-popup-form.loading .feri-popup-submit::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin-left: -10px;
        margin-top: -10px;
        border: 2px solid var(--feri-primary);
        border-radius: 50%;
        border-top-color: transparent;
        animation: spinner 0.8s linear infinite;
    }
    
    @keyframes spinner {
        to {
            transform: rotate(360deg);
        }
    }
    </style>
    
    <script>
    jQuery(document).ready(function($) {
        // Controlla se l'utente ha già visto il popup
        function hasSeenPopup() {
            return localStorage.getItem('feri_welcome_popup_seen') === 'true';
        }
        
        // Mostra il popup dopo un delay
        function showWelcomePopup() {
            if (!hasSeenPopup()) {
                setTimeout(function() {
                    $('#feri-welcome-popup').addClass('show');
                    $('body').css('overflow', 'hidden');
                }, 3000); // Mostra dopo 3 secondi
            }
        }
        
        // Chiudi popup
        function closePopup() {
            $('#feri-welcome-popup').removeClass('show');
            $('body').css('overflow', '');
            localStorage.setItem('feri_welcome_popup_seen', 'true');
        }
        
        // Inizializza
        showWelcomePopup();
        
        // Event handlers
        $('.feri-popup-close, .feri-popup-overlay').on('click', function(e) {
            closePopup();
        });
        
        // Chiudi con ESC
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('#feri-welcome-popup').hasClass('show')) {
                closePopup();
            }
        });
        
        // Form submission
        $('#feri-welcome-form').on('submit', function(e) {
            e.preventDefault();
            
            var form = $(this);
            var email = form.find('input[name="email"]').val();
            var nonce = form.find('#feri_welcome_nonce').val();
            
            // Validazione email
            if (!email || !isValidEmail(email)) {
                form.find('input[name="email"]').focus();
                return;
            }
            
            // Loading state
            form.addClass('loading');
            form.find('.feri-popup-submit').prop('disabled', true);
            $('.feri-popup-error').hide();
            
            // AJAX request
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'feri_process_welcome_popup',
                    email: email,
                    nonce: nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Mostra successo
                        form.hide();
                        $('.feri-popup-success').fadeIn();
                        
                        // Chiudi dopo 5 secondi
                        setTimeout(function() {
                            closePopup();
                        }, 5000);
                    } else {
                        // Mostra errore
                        $('.feri-popup-error').text(response.data.message || 'Si è verificato un errore.').show();
                        form.removeClass('loading');
                        form.find('.feri-popup-submit').prop('disabled', false);
                    }
                },
                error: function() {
                    $('.feri-popup-error').text('Errore di connessione. Riprova.').show();
                    form.removeClass('loading');
                    form.find('.feri-popup-submit').prop('disabled', false);
                }
            });
        });
        
        // Validazione email
        function isValidEmail(email) {
            var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    });
    </script>
    <?php
}
add_action('wp_body_open', 'feri_fers_add_welcome_popup');

// AJAX handler per processare il form del popup
function feri_fers_process_welcome_popup() {
    // Verifica nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'feri_welcome_popup')) {
        wp_send_json_error(['message' => 'Errore di sicurezza.']);
    }
    
    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Email non valida.']);
    }
    
    // Controlla se l'email esiste già
    $existing_user = get_user_by('email', $email);
    
    if ($existing_user) {
        wp_send_json_error(['message' => 'Questa email è già registrata. Effettua il login per accedere al tuo account.']);
    }
    
    // Genera username dall'email
    $username = sanitize_user(current(explode('@', $email)));
    $username = $username ?: 'user';
    
    // Assicurati che l'username sia unico
    $original_username = $username;
    $i = 1;
    while (username_exists($username)) {
        $username = $original_username . $i;
        $i++;
    }
    
    // Genera password temporanea
    $password = wp_generate_password(12, true, false);
    
    // Crea l'utente
    $user_id = wp_create_user($username, $password, $email);
    
    if (is_wp_error($user_id)) {
        wp_send_json_error(['message' => 'Errore durante la registrazione. Riprova.']);
    }
    
    // Imposta il ruolo cliente
    $user = new WP_User($user_id);
    $user->set_role('customer');
     
     
    // Invia email con credenziali usando il template centralizzato
    $subject = 'Benvenuto in Feri Fers - I tuoi dati di accesso';
    $message = Feri_Fers_Email_Templates::get_credentials_email($username, $password);
    $headers = array('Content-Type: text/html; charset=UTF-8');
    wp_mail($email, $subject, $message, $headers);
    wp_send_json_success(['message' => 'Registrazione completata con successo!']);
}
add_action('wp_ajax_nopriv_feri_process_welcome_popup', 'feri_fers_process_welcome_popup');

// Aggiungi opzione per personalizzare il popup nel pannello admin
function feri_fers_add_popup_settings($settings_html) {
    ?>
    <h4 class="mt-4">Impostazioni Popup</h4>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="popup_delay" class="form-label">Ritardo popup (secondi)</label>
            <input type="number" name="feri_fers_settings[popup_delay]" id="popup_delay" 
                   class="form-control" value="<?php echo get_option('feri_fers_popup_delay', 3); ?>" min="0" max="60">
            <small class="form-text text-muted">Dopo quanti secondi mostrare il popup (0 = immediato)</small>
        </div>
        <div class="col-md-6">
            <label for="popup_cookie_days" class="form-label">Durata cookie (giorni)</label>
            <input type="number" name="feri_fers_settings[popup_cookie_days]" id="popup_cookie_days" 
                   class="form-control" value="<?php echo get_option('feri_fers_popup_cookie_days', 30); ?>" min="1">
            <small class="form-text text-muted">Per quanti giorni non mostrare il popup dopo la chiusura</small>
        </div>
    </div>
    <?php
}
// Aggiungi questo hook nel file delle impostazioni