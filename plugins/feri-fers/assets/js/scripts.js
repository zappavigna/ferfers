// assets/js/scripts.js

jQuery(document).ready(function($) {
    
    // Gestione form login
    $('#jap-login-form').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $button = $form.find('button[type="submit"]');
        const $alert = $('#jap-login-alert');
        
        // Disabilita il bottone e mostra spinner
        $button.prop('disabled', true).html('<span class="jap-spinner"></span> Accesso in corso...');
        $alert.hide();
        
        // Rimuovi errori precedenti
        $form.find('.error').removeClass('error');
        $form.find('.jap-error-message').remove();
        
        // Validazione
        let isValid = true;
        const email = $('#login-email').val();
        const password = $('#login-password').val();
        
        if (!validateEmail(email)) {
            showFieldError($('#login-email'), 'Inserisci un\'email valida');
            isValid = false;
        }
        
        if (password.length < 6) {
            showFieldError($('#login-password'), 'La password deve essere di almeno 6 caratteri');
            isValid = false;
        }
        
        if (!isValid) {
            $button.prop('disabled', false).html('Accedi');
            return;
        }
        
        // Invia richiesta AJAX
        $.ajax({
            url: jap_ajax.url,
            type: 'POST',
            data: {
                action: 'jap_login',
                nonce: jap_ajax.nonce,
                email: email,
                password: password,
                remember: $('#login-remember').is(':checked')
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = response.data.redirect;
                } else {
                    showAlert($alert, 'error', response.data.message);
                    $button.prop('disabled', false).html('Accedi');
                }
            },
            error: function() {
                showAlert($alert, 'error', 'Si è verificato un errore. Riprova.');
                $button.prop('disabled', false).html('Accedi');
            }
        });
    });
    
    // Gestione form registrazione
    $('#jap-register-form').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $button = $form.find('button[type="submit"]');
        const $alert = $('#jap-register-alert');
        
        // Disabilita il bottone e mostra spinner
        $button.prop('disabled', true).html('<span class="jap-spinner"></span> Registrazione in corso...');
        $alert.hide();
        
        // Rimuovi errori precedenti
        $form.find('.error').removeClass('error');
        $form.find('.jap-error-message').remove();
        
        // Validazione
        let isValid = true;
        const firstName = $('#register-first-name').val();
        const lastName = $('#register-last-name').val();
        const email = $('#register-email').val();
        const password = $('#register-password').val();
        const confirmPassword = $('#register-confirm-password').val();
        const birthdate = $('#register-birthdate').val();
        const terms = $('#register-terms').is(':checked');
        
        if (firstName.length < 2) {
            showFieldError($('#register-first-name'), 'Il nome deve essere di almeno 2 caratteri');
            isValid = false;
        }
        
        if (lastName.length < 2) {
            showFieldError($('#register-last-name'), 'Il cognome deve essere di almeno 2 caratteri');
            isValid = false;
        }
        
        if (!validateEmail(email)) {
            showFieldError($('#register-email'), 'Inserisci un\'email valida');
            isValid = false;
        }
        
        if (password.length < 8) {
            showFieldError($('#register-password'), 'La password deve essere di almeno 8 caratteri');
            isValid = false;
        }
        
        if (password !== confirmPassword) {
            showFieldError($('#register-confirm-password'), 'Le password non coincidono');
            isValid = false;
        }
        
        if (!birthdate) {
            showFieldError($('#register-birthdate'), 'Inserisci la tua data di nascita');
            isValid = false;
        }
        
        if (!terms) {
            showFieldError($('#register-terms').parent(), 'Devi accettare i termini e condizioni');
            isValid = false;
        }
        
        if (!isValid) {
            $button.prop('disabled', false).html('Registrati');
            return;
        }
        
        // Invia richiesta AJAX
        $.ajax({
            url: jap_ajax.url,
            type: 'POST',
            data: {
                action: 'jap_register',
                nonce: jap_ajax.nonce,
                first_name: firstName,
                last_name: lastName,
                email: email,
                password: password,
                birthdate: birthdate
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = response.data.redirect;
                } else {
                    showAlert($alert, 'error', response.data.message);
                    $button.prop('disabled', false).html('Registrati');
                }
            },
            error: function() {
                showAlert($alert, 'error', 'Si è verificato un errore. Riprova.');
                $button.prop('disabled', false).html('Registrati');
            }
        });
    });
    
    // Gestione aggiornamento dettagli account
    $('#jap-details-form').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $button = $form.find('button[type="submit"]');
        const $alert = $('#jap-details-alert');
        
        // Disabilita il bottone e mostra spinner
        $button.prop('disabled', true).html('<span class="jap-spinner"></span> Salvataggio...');
        $alert.hide();
        
        // Rimuovi errori precedenti
        $form.find('.error').removeClass('error');
        $form.find('.jap-error-message').remove();
        
        // Validazione
        let isValid = true;
        const firstName = $('#details-first-name').val();
        const lastName = $('#details-last-name').val();
        const email = $('#details-email').val();
        const password = $('#details-password').val();
        const confirmPassword = $('#details-confirm-password').val();
        const birthdate = $('#details-birthdate').val();
        
        if (firstName.length < 2) {
            showFieldError($('#details-first-name'), 'Il nome deve essere di almeno 2 caratteri');
            isValid = false;
        }
        
        if (lastName.length < 2) {
            showFieldError($('#details-last-name'), 'Il cognome deve essere di almeno 2 caratteri');
            isValid = false;
        }
        
        if (!validateEmail(email)) {
            showFieldError($('#details-email'), 'Inserisci un\'email valida');
            isValid = false;
        }
        
        if (password && password.length < 8) {
            showFieldError($('#details-password'), 'La password deve essere di almeno 8 caratteri');
            isValid = false;
        }
        
        if (password && password !== confirmPassword) {
            showFieldError($('#details-confirm-password'), 'Le password non coincidono');
            isValid = false;
        }
        
        if (!isValid) {
            $button.prop('disabled', false).html('Salva modifiche');
            return;
        }
        
        // Invia richiesta AJAX
        $.ajax({
            url: jap_ajax.url,
            type: 'POST',
            data: {
                action: 'jap_update_details',
                nonce: jap_ajax.nonce,
                first_name: firstName,
                last_name: lastName,
                email: email,
                password: password,
                birthdate: birthdate
            },
            success: function(response) {
                if (response.success) {
                    showAlert($alert, 'success', response.data.message);
                    // Pulisci i campi password
                    $('#details-password, #details-confirm-password').val('');
                } else {
                    showAlert($alert, 'error', response.data.message);
                }
                $button.prop('disabled', false).html('Salva modifiche');
            },
            error: function() {
                showAlert($alert, 'error', 'Si è verificato un errore. Riprova.');
                $button.prop('disabled', false).html('Salva modifiche');
            }
        });
    });
    
    // Toggle password visibility
    $('.jap-toggle-password').on('click', function() {
        const $input = $($(this).data('target'));
        const type = $input.attr('type') === 'password' ? 'text' : 'password';
        $input.attr('type', type);
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });
    
    // Funzioni helper
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function showFieldError($field, message) {
        $field.addClass('error');
        $field.after('<div class="jap-error-message">' + message + '</div>');
    }
    
    function showAlert($alert, type, message) {
        $alert.removeClass('jap-alert-success jap-alert-error')
              .addClass('jap-alert-' + type)
              .html(message)
              .fadeIn();
    }
    
    // Smooth scroll per anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 800);
        }
    });
    
    // Conferma logout
    $('.jap-logout-link').on('click', function(e) {
        if (!confirm('Sei sicuro di voler uscire?')) {
            e.preventDefault();
        }
    });
    
    // Datepicker per data di nascita (limita a maggiorenni)
    const today = new Date();
    const maxDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
    
    $('input[type="date"]').attr('max', maxDate.toISOString().split('T')[0]);
    
    // Form validation in tempo reale
    $('.jap-form-control').on('blur', function() {
        const $this = $(this);
        $this.removeClass('error');
        $this.next('.jap-error-message').remove();
        
        // Validazione email
        if ($this.attr('type') === 'email' && $this.val()) {
            if (!validateEmail($this.val())) {
                showFieldError($this, 'Inserisci un\'email valida');
            }
        }
        
        // Validazione password
        if ($this.attr('type') === 'password' && $this.val() && $this.val().length < 6) {
            showFieldError($this, 'La password deve essere di almeno 6 caratteri');
        }
    });
    
    // Animazioni al caricamento
    $('.jap-card').each(function(index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
    });
});