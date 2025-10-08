/**
 * Feri Fer's - Script per Login e Registrazione con Floating Labels
 * Material Design Form Enhancement
 */

(function($) {
    'use strict';

    // Inizializzazione quando il DOM è pronto
    $(document).ready(function() {
        
        // Inizializza floating labels
        initFloatingLabels();
        
        // Inizializza funzionalità comuni
        initCommonFeatures();
        
        // Determina quale pagina stiamo visualizzando
        const isLoginPage = $('.feri-login-form').length > 0;
        const isRegisterPage = $('.feri-register-form').length > 0;
        
        // Inizializza funzionalità specifiche
        if (isLoginPage) {
            initLoginFeatures();
        }
        
        if (isRegisterPage) {
            initRegisterFeatures();
        }
    });

    /**
     * Inizializza Floating Labels Material Design
     */
    function initFloatingLabels() {
        // Trova tutti i form field
        $('.wppb-form-field').each(function() {
            const $field = $(this);
            const $input = $field.find('input:not([type="submit"]):not([type="checkbox"]):not([type="radio"]), select, textarea');
            const $label = $field.find('> label:first-child');
            
            if ($input.length && $label.length) {
                // Aggiungi classe per styling
                $field.addClass('feri-form-field');
                
                // Aggiungi placeholder invisibile per usare :placeholder-shown
                if (!$input.attr('placeholder')) {
                    $input.attr('placeholder', ' ');
                }
                
                // Controlla se il campo ha già un valore
                if ($input.val()) {
                    $field.addClass('has-value');
                    $input.addClass('filled');
                }
                
                // Gestisci focus
                $input.on('focus', function() {
                    $field.addClass('focused');
                    $label.addClass('active');
                });
                
                // Gestisci blur
                $input.on('blur', function() {
                    $field.removeClass('focused');
                    
                    if ($(this).val()) {
                        $field.addClass('has-value');
                        $(this).addClass('filled');
                    } else {
                        $field.removeClass('has-value');
                        $(this).removeClass('filled');
                        $label.removeClass('active');
                    }
                });
                
                // Gestisci input
                $input.on('input change', function() {
                    if ($(this).val()) {
                        $field.addClass('has-value');
                        $(this).addClass('filled');
                        $label.addClass('active');
                    } else {
                        $field.removeClass('has-value');
                        $(this).removeClass('filled');
                    }
                });
            }
        });
        
        // Fix per checkbox con label custom
        $('input[type="checkbox"]').each(function() {
            const $checkbox = $(this);
            const $wrapper = $checkbox.closest('.wppb-form-field');
            const $label = $wrapper.find('label');
            
            if ($wrapper.length && !$wrapper.hasClass('feri-checkbox-processed')) {
                $wrapper.addClass('feri-checkbox-processed');
                
                // Crea struttura checkbox custom
                const labelText = $label.text();
                const $newWrapper = $('<div class="feri-checkbox-wrapper"></div>');
                
                $checkbox.after($newWrapper);
                $newWrapper.append($checkbox);
                $newWrapper.append('<span class="feri-checkbox-custom"></span>');
                $newWrapper.append(`<label>${labelText}</label>`);
                
                // Rimuovi label originale
                $label.remove();
            }
        });
    }

    /**
     * Funzionalità comuni
     */
    function initCommonFeatures() {
        
        // Validazione in tempo reale
        initRealTimeValidation();
        
        // Previeni invio multiplo
        preventMultipleSubmits();
        
        // Migliora accessibilità
        improveAccessibility();
        
        // Ripple effect sui bottoni
        initRippleEffect();
        
        // Smooth scroll per messaggi di errore
        smoothScrollToErrors();
    }

    /**
     * Validazione in tempo reale
     */
    function initRealTimeValidation() {
        
        // Email validation
        $('input[type="email"]').on('blur', function() {
            const $input = $(this);
            const $field = $input.closest('.feri-form-field');
            const email = $input.val();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            // Rimuovi messaggi precedenti
            $field.find('.feri-error-text, .feri-helper-text').remove();
            
            if (email && !emailRegex.test(email)) {
                $field.addClass('error').removeClass('valid');
                $field.append('<span class="feri-error-text">Inserisci un indirizzo email valido</span>');
            } else if (email) {
                $field.removeClass('error').addClass('valid');
            }
        });
        
        // Required fields
        $('input[required], select[required], textarea[required]').on('blur', function() {
            const $input = $(this);
            const $field = $input.closest('.feri-form-field');
            
            // Rimuovi messaggi precedenti
            $field.find('.feri-error-text').remove();
            
            if (!$input.val().trim()) {
                $field.addClass('error').removeClass('valid');
                $field.append('<span class="feri-error-text">Questo campo è obbligatorio</span>');
            } else {
                $field.removeClass('error').addClass('valid');
            }
        });
        
        // Rimuovi errore quando l'utente inizia a digitare
        $('input, select, textarea').on('input', function() {
            const $field = $(this).closest('.feri-form-field');
            $field.removeClass('error');
            $field.find('.feri-error-text').fadeOut(200, function() {
                $(this).remove();
            });
        });
    }

    /**
     * Previeni invio multiplo del form
     */
    function preventMultipleSubmits() {
        $('form').on('submit', function(e) {
            const $form = $(this);
            const $submitBtn = $form.find('input[type="submit"], button[type="submit"]');
            
            if ($form.data('submitted') === true) {
                e.preventDefault();
                return false;
            }
            
            $form.data('submitted', true);
            
            // Aggiungi loading state con animazione
            const originalText = $submitBtn.val() || $submitBtn.text();
            $submitBtn.prop('disabled', true);
            $submitBtn.addClass('loading');
            $submitBtn.html('<span class="feri-loading"></span> Elaborazione...');
            
            // Reset dopo 10 secondi
            setTimeout(function() {
                $form.data('submitted', false);
                $submitBtn.prop('disabled', false);
                $submitBtn.removeClass('loading');
                $submitBtn.html(originalText);
            }, 10000);
        });
    }

    /**
     * Ripple Effect per bottoni
     */
    function initRippleEffect() {
        $(document).on('click', '.feri-form-submit, #wppb-submit, .feri-switch-link', function(e) {
            const $btn = $(this);
            const btnOffset = $btn.offset();
            const xPos = e.pageX - btnOffset.left;
            const yPos = e.pageY - btnOffset.top;
            
            const $ripple = $('<span class="ripple"></span>');
            $ripple.css({
                top: yPos + 'px',
                left: xPos + 'px'
            });
            
            $btn.append($ripple);
            
            setTimeout(function() {
                $ripple.remove();
            }, 600);
        });
    }

    /**
     * Smooth scroll to errors
     */
    function smoothScrollToErrors() {
        if ($('.wppb-error, .woocommerce-error').length) {
            $('html, body').animate({
                scrollTop: $('.wppb-error, .woocommerce-error').first().offset().top - 100
            }, 500);
        }
    }

    /**
     * Migliora accessibilità
     */
    function improveAccessibility() {
        // Aggiungi aria-labels
        $('.feri-form-field').each(function() {
            const $field = $(this);
            const $input = $field.find('input, select, textarea');
            const $label = $field.find('label');
            
            if ($input.length && $label.length) {
                const labelText = $label.text().replace('*', '').trim();
                $input.attr('aria-label', labelText);
                
                if ($input.attr('required')) {
                    $input.attr('aria-required', 'true');
                }
            }
        });
        
        // Keyboard navigation
        $(document).on('keydown', function(e) {
            if (e.key === 'Tab') {
                $('body').addClass('keyboard-nav');
            }
        });
        
        $(document).on('mousedown', function() {
            $('body').removeClass('keyboard-nav');
        });
    }

    /**
     * Funzionalità Login
     */
    function initLoginFeatures() {
        
        // Auto-focus primo campo dopo animazione
        setTimeout(function() {
            $('.feri-login-form input:not([type="hidden"]):first').focus();
        }, 700);
        
        // Remember me enhancement
        enhanceRememberMe();
        
        // Password toggle
        addPasswordToggle();
    }

    /**
     * Funzionalità Registrazione
     */
    function initRegisterFeatures() {
        
        // Password strength indicator
        initPasswordStrength();
        
        // Progress steps
        initProgressSteps();
        
        // Terms validation
        validateTermsCheckbox();
        
        // Match password fields
        matchPasswordFields();
    }

    /**
     * Remember Me Enhancement
     */
    function enhanceRememberMe() {
        const $rememberCheckbox = $('#rememberme');
        if ($rememberCheckbox.length) {
            $rememberCheckbox.on('change', function() {
                const $wrapper = $(this).closest('.feri-checkbox-wrapper');
                if ($(this).is(':checked')) {
                    $wrapper.addClass('checked');
                } else {
                    $wrapper.removeClass('checked');
                }
            });
        }
    }

    /**
     * Password Toggle
     */
    function addPasswordToggle() {
        $('input[type="password"]').each(function() {
            const $input = $(this);
            const $field = $input.closest('.feri-form-field');
            
            // Aggiungi icona toggle
            const $toggle = $('<button type="button" class="password-toggle" aria-label="Mostra/Nascondi password"><i class="fas fa-eye"></i></button>');
            
            $field.append($toggle);
            
            $toggle.on('click', function(e) {
                e.preventDefault();
                const type = $input.attr('type') === 'password' ? 'text' : 'password';
                $input.attr('type', type);
                
                // Cambia icona
                const $icon = $(this).find('i');
                if (type === 'password') {
                    $icon.removeClass('fa-eye-slash').addClass('fa-eye');
                } else {
                    $icon.removeClass('fa-eye').addClass('fa-eye-slash');
                }
            });
        });
    }

    /**
     * Password Strength Indicator
     */
    function initPasswordStrength() {
        const $passwordField = $('.feri-register-form input[type="password"]').first();
        
        if ($passwordField.length) {
            const $field = $passwordField.closest('.feri-form-field');
            
            // Crea indicatore
            const $indicator = $(`
                <div class="feri-password-strength">
                    <div class="strength-bar">
                        <div class="strength-bar-fill"></div>
                    </div>
                    <span class="strength-text">Forza password: <span class="strength-label">Molto debole</span></span>
                </div>
            `);
            
            $field.append($indicator);
            
            // Monitora input
            $passwordField.on('input', function() {
                const password = $(this).val();
                const strength = calculatePasswordStrength(password);
                updatePasswordStrengthUI(strength, $indicator);
            });
        }
    }

    /**
     * Calcola forza password
     */
    function calculatePasswordStrength(password) {
        let strength = 0;
        
        if (!password) return 0;
        
        // Lunghezza
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;
        
        // Varietà caratteri
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;
        
        return Math.min(strength, 5);
    }

    /**
     * Aggiorna UI password strength
     */
    function updatePasswordStrengthUI(strength, $indicator) {
        const $fill = $indicator.find('.strength-bar-fill');
        const $label = $indicator.find('.strength-label');
        
        $fill.removeClass('weak medium strong');
        
        const levels = {
            0: { class: '', label: 'Molto debole', width: '0%' },
            1: { class: 'weak', label: 'Debole', width: '20%' },
            2: { class: 'weak', label: 'Debole', width: '40%' },
            3: { class: 'medium', label: 'Media', width: '60%' },
            4: { class: 'medium', label: 'Buona', width: '80%' },
            5: { class: 'strong', label: 'Forte', width: '100%' }
        };
        
        const level = levels[strength];
        $fill.addClass(level.class);
        $fill.css('width', level.width);
        $label.text(level.label);
    }

    /**
     * Progress Steps
     */
    function initProgressSteps() {
        const $steps = $('.feri-progress-steps');
        if (!$steps.length) return;
        
        const $requiredFields = $('.feri-register-form input[required], .feri-register-form select[required]');
        const totalFields = $requiredFields.length;
        
        // Monitora progresso
        $requiredFields.on('blur change input', function() {
            const filledFields = $requiredFields.filter(function() {
                return $(this).val().trim() !== '';
            }).length;
            
            const progress = Math.ceil((filledFields / totalFields) * 3);
            updateProgressSteps(progress);
        });
    }

    /**
     * Aggiorna progress steps
     */
    function updateProgressSteps(currentStep) {
        $('.step-circle').each(function(index) {
            const stepNum = index + 1;
            const $circle = $(this);
            const $line = $circle.next('.step-line');
            
            if (stepNum < currentStep) {
                $circle.addClass('completed').removeClass('active');
                $circle.html('<i class="fas fa-check"></i>');
                if ($line.length) {
                    $line.addClass('active');
                }
            } else if (stepNum === currentStep) {
                $circle.addClass('active').removeClass('completed');
                $circle.html(stepNum);
                if ($line.length) {
                    $line.removeClass('active');
                }
            } else {
                $circle.removeClass('active completed');
                $circle.html(stepNum);
                if ($line.length) {
                    $line.removeClass('active');
                }
            }
        });
    }

    /**
     * Match password fields
     */
    function matchPasswordFields() {
        const $password = $('.feri-register-form input[type="password"]').eq(0);
        const $confirmPassword = $('.feri-register-form input[type="password"]').eq(1);
        
        if ($password.length && $confirmPassword.length) {
            $confirmPassword.on('blur input', function() {
                const $field = $(this).closest('.feri-form-field');
                $field.find('.feri-error-text').remove();
                
                if ($(this).val() && $(this).val() !== $password.val()) {
                    $field.addClass('error').removeClass('valid');
                    $field.append('<span class="feri-error-text">Le password non corrispondono</span>');
                } else if ($(this).val()) {
                    $field.removeClass('error').addClass('valid');
                }
            });
        }
    }

    /**
     * Validate terms checkbox
     */
    function validateTermsCheckbox() {
        $('form').on('submit', function(e) {
            const $termsCheckbox = $(this).find('input[type="checkbox"][name*="terms"], input[type="checkbox"][name*="privacy"]');
            
            if ($termsCheckbox.length && !$termsCheckbox.is(':checked')) {
                e.preventDefault();
                
                const $wrapper = $termsCheckbox.closest('.feri-checkbox-wrapper');
                $wrapper.addClass('error');
                
                if (!$wrapper.find('.feri-error-text').length) {
                    $wrapper.append('<span class="feri-error-text">Devi accettare i termini e condizioni</span>');
                }
                
                // Scroll to checkbox
                $('html, body').animate({
                    scrollTop: $wrapper.offset().top - 100
                }, 500);
                
                return false;
            }
        });
    }

    /**
     * Gestione AJAX Profile Builder
     */
    $(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.url && settings.url.includes('wppb')) {
            // Re-inizializza floating labels dopo AJAX
            setTimeout(function() {
                initFloatingLabels();
                smoothScrollToErrors();
            }, 100);
        }
    });

    /**
     * Utility: Debounce
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

})(jQuery);