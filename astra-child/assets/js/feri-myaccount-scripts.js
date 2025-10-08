/**
 * Feri Fer's - WooCommerce My Account Scripts
 * Version: 1.0.0
 */

(function($) {
    'use strict';

    // Attendi che il DOM sia pronto
    $(document).ready(function() {

        // ========================================
        // MOBILE NAVIGATION TOGGLE
        // ========================================
        const mobileNavToggle = $('#mobileNavToggle');
        const accountNav = $('.feri-account-navigation');

        if (mobileNavToggle.length) {
            mobileNavToggle.on('click', function() {
                accountNav.toggleClass('nav-open');
                
                // Cambia icona
                const icon = $(this).find('i');
                if (accountNav.hasClass('nav-open')) {
                    icon.removeClass('bi-list').addClass('bi-x');
                } else {
                    icon.removeClass('bi-x').addClass('bi-list');
                }
            });
        }

        // ========================================
        // ORDERS FILTERING & SEARCH
        // ========================================
        const ordersList = $('#ordersList');
        const orderItems = $('.order-item');
        const statusFilter = $('#orderStatusFilter');
        const sortBy = $('#orderSortBy');
        const searchInput = $('#orderSearch');
        const noResultsMsg = $('#noResultsMessage');

        // Funzione per filtrare e ordinare gli ordini
        function filterAndSortOrders() {
            const statusValue = statusFilter.val();
            const sortValue = sortBy.val();
            const searchValue = searchInput.val().toLowerCase();
            
            let visibleOrders = [];
            
            // Filtra gli ordini
            orderItems.each(function() {
                const $order = $(this);
                const orderStatus = $order.data('status');
                const orderNumber = $order.find('.order-number').text().toLowerCase();
                const orderProducts = $order.find('.product-name').text().toLowerCase();
                
                // Controlla stato
                const matchStatus = !statusValue || orderStatus === statusValue;
                
                // Controlla ricerca
                const matchSearch = !searchValue || 
                    orderNumber.includes(searchValue) || 
                    orderProducts.includes(searchValue);
                
                if (matchStatus && matchSearch) {
                    visibleOrders.push($order);
                    $order.show();
                } else {
                    $order.hide();
                }
            });
            
            // Ordina gli ordini visibili
            if (visibleOrders.length > 0 && sortValue) {
                const sortedOrders = visibleOrders.sort(function(a, b) {
                    switch(sortValue) {
                        case 'date-desc':
                            return new Date(b.data('date')) - new Date(a.data('date'));
                        case 'date-asc':
                            return new Date(a.data('date')) - new Date(b.data('date'));
                        case 'total-desc':
                            return parseFloat(b.data('total')) - parseFloat(a.data('total'));
                        case 'total-asc':
                            return parseFloat(a.data('total')) - parseFloat(b.data('total'));
                        default:
                            return 0;
                    }
                });
                
                // Riordina nel DOM
                sortedOrders.forEach(function($order) {
                    ordersList.append($order);
                });
            }
            
            // Mostra/nascondi messaggio "nessun risultato"
            if (visibleOrders.length === 0) {
                noResultsMsg.show();
            } else {
                noResultsMsg.hide();
            }
        }

        // Event listeners per filtri
        if (ordersList.length) {
            statusFilter.on('change', filterAndSortOrders);
            sortBy.on('change', filterAndSortOrders);
            
            // Debounce per la ricerca
            let searchTimeout;
            searchInput.on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(filterAndSortOrders, 300);
            });
        }

        // ========================================
        // SMOOTH SCROLL PER NAVIGATION LINKS
        // ========================================
        $('.feri-nav-menu a').on('click', function() {
            // Su mobile, chiudi il menu dopo il click
            if ($(window).width() <= 992) {
                accountNav.removeClass('nav-open');
                mobileNavToggle.find('i').removeClass('bi-x').addClass('bi-list');
            }
        });

        // ========================================
        // ANIMAZIONI DASHBOARD
        // ========================================
        // Anima le stat cards all'ingresso
        if ($('.stat-card').length) {
            $('.stat-card').each(function(index) {
                const $this = $(this);
                setTimeout(function() {
                    $this.css({
                        'opacity': '0',
                        'transform': 'translateY(20px)'
                    }).animate({
                        'opacity': '1'
                    }, 600).css('transform', 'translateY(0)');
                }, index * 100);
            });
        }

        // ========================================
        // FORM VALIDATION & ENHANCEMENT
        // ========================================
        // Aggiungi validazione personalizzata ai form account
        $('.woocommerce-EditAccountForm').on('submit', function(e) {
            const $form = $(this);
            const email = $form.find('#account_email').val();
            const firstName = $form.find('#account_first_name').val();
            const lastName = $form.find('#account_last_name').val();
            
            // Rimuovi messaggi di errore precedenti
            $form.find('.feri-error-message').remove();
            
            let hasError = false;
            
            // Valida email
            if (!isValidEmail(email)) {
                showFieldError($form.find('#account_email'), 'Inserisci un indirizzo email valido');
                hasError = true;
            }
            
            // Valida nome e cognome
            if (firstName.length < 2) {
                showFieldError($form.find('#account_first_name'), 'Il nome deve contenere almeno 2 caratteri');
                hasError = true;
            }
            
            if (lastName.length < 2) {
                showFieldError($form.find('#account_last_name'), 'Il cognome deve contenere almeno 2 caratteri');
                hasError = true;
            }
            
            if (hasError) {
                e.preventDefault();
                return false;
            }
        });

        // Funzione per validare email
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Funzione per mostrare errori sui campi
        function showFieldError($field, message) {
            const errorHtml = '<span class="feri-error-message" style="color: var(--feri-danger); font-size: 13px; margin-top: 5px; display: block;">' + message + '</span>';
            $field.addClass('error').after(errorHtml);
        }

        // ========================================
        // PASSWORD STRENGTH INDICATOR
        // ========================================
        const passwordField = $('#password_1, #account_password');
        if (passwordField.length) {
            passwordField.after('<div class="feri-password-strength"><div class="strength-bar"></div><span class="strength-text"></span></div>');
            
            passwordField.on('input', function() {
                const password = $(this).val();
                const strength = calculatePasswordStrength(password);
                const $strengthBar = $(this).siblings('.feri-password-strength').find('.strength-bar');
                const $strengthText = $(this).siblings('.feri-password-strength').find('.strength-text');
                
                // Aggiorna barra e testo
                $strengthBar.css('width', strength.percentage + '%');
                $strengthBar.removeClass('weak medium strong').addClass(strength.class);
                $strengthText.text(strength.text);
            });
        }

        // Calcola forza password
        function calculatePasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]+/)) strength += 25;
            if (password.match(/[A-Z]+/)) strength += 25;
            if (password.match(/[0-9]+/)) strength += 15;
            if (password.match(/[$@#&!]+/)) strength += 10;
            
            if (strength <= 40) {
                return { percentage: strength, class: 'weak', text: 'Debole' };
            } else if (strength <= 70) {
                return { percentage: strength, class: 'medium', text: 'Media' };
            } else {
                return { percentage: strength, class: 'strong', text: 'Forte' };
            }
        }

        // ========================================
        // AJAX ADDRESS FORM
        // ========================================
        // Migliora l'esperienza del form indirizzi
        $('.woocommerce-address-fields').on('change', '#billing_country, #shipping_country', function() {
            const $select = $(this);
            const $stateField = $select.closest('form').find('#billing_state, #shipping_state');
            
            // Mostra loading
            $stateField.prop('disabled', true).after('<span class="feri-loading-spinner"><i class="bi bi-arrow-repeat spin"></i></span>');
            
            // Simula delay per UX (in produzione questo sarebbe gestito da WooCommerce)
            setTimeout(function() {
                $('.feri-loading-spinner').remove();
                $stateField.prop('disabled', false);
            }, 500);
        });

        // ========================================
        // TOOLTIP INITIALIZATION
        // ========================================
        // Inizializza tooltip per azioni
        if ($.fn.tooltip) {
            $('[data-toggle="tooltip"]').tooltip();
        }

        // ========================================
        // TOGGLE PASSWORD VISIBILITY
        // ========================================
        $(document).on('click', '.toggle-password', function() {
            const targetId = $(this).data('target');
            const $input = $('#' + targetId);
            const $icon = $(this).find('i');
            
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('bi-eye').addClass('bi-eye-slash');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('bi-eye-slash').addClass('bi-eye');
            }
        });

        // ========================================
        // PASSWORD REQUIREMENTS CHECK
        // ========================================
        $('#password_1').on('input', function() {
            const password = $(this).val();
            const requirements = {
                length: password.length >= 8,
                lowercase: /[a-z]/.test(password),
                uppercase: /[A-Z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
            };
            
            // Update requirements UI
            Object.keys(requirements).forEach(function(req) {
                const $requirement = $('.requirement[data-requirement="' + req + '"]');
                if (requirements[req]) {
                    $requirement.addClass('met');
                    $requirement.find('i').removeClass('bi-circle').addClass('bi-check-circle-fill');
                } else {
                    $requirement.removeClass('met');
                    $requirement.find('i').removeClass('bi-check-circle-fill').addClass('bi-circle');
                }
            });
            
            // Check password match
            const password2 = $('#password_2').val();
            if (password2) {
                checkPasswordMatch();
            }
        });

        // Password match validation
        function checkPasswordMatch() {
            const password1 = $('#password_1').val();
            const password2 = $('#password_2').val();
            
            if (password1 && password2) {
                if (password1 !== password2) {
                    $('#password_2').addClass('error');
                    if (!$('#password_2').next('.feri-error-message').length) {
                        $('#password_2').closest('.input-wrapper').after('<span class="feri-error-message" style="color: var(--feri-danger); font-size: 13px; margin-top: 5px; display: block;">Le password non corrispondono</span>');
                    }
                } else {
                    $('#password_2').removeClass('error');
                    $('#password_2').closest('.form-group').find('.feri-error-message').remove();
                }
            }
        }
        
        $('#password_2').on('input', checkPasswordMatch);

        // ========================================
        // ADDRESS FORM ENHANCEMENTS
        // ========================================
        // Dynamic state/province field update
        $('#billing_country, #shipping_country').on('change', function() {
            const $form = $(this).closest('form');
            const $stateField = $form.find('#billing_state, #shipping_state').closest('.form-group');
            const countryCode = $(this).val();
            
            // Show loading state
            $stateField.find('.input-wrapper').append('<div class="field-loading"><i class="bi bi-arrow-repeat spin"></i></div>');
            
            // In production, this would make an AJAX call to get states
            // For now, we'll simulate the loading state
            setTimeout(function() {
                $('.field-loading').remove();
            }, 500);
        });

        // Auto-format phone numbers
        $('input[type="tel"]').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            let formattedValue = '';
            
            if (value.length > 0) {
                if (value.length <= 3) {
                    formattedValue = value;
                } else if (value.length <= 6) {
                    formattedValue = value.slice(0, 3) + ' ' + value.slice(3);
                } else if (value.length <= 10) {
                    formattedValue = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6);
                } else {
                    formattedValue = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6, 10);
                }
            }
            
            $(this).val(formattedValue);
        });

        // ========================================
        // MAP INTEGRATION (Placeholder)
        // ========================================
        // Initialize map when address fields change
        function updateMapPreview() {
            const address = {
                street: $('#billing_address_1, #shipping_address_1').val(),
                city: $('#billing_city, #shipping_city').val(),
                state: $('#billing_state, #shipping_state').val(),
                postcode: $('#billing_postcode, #shipping_postcode').val(),
                country: $('#billing_country, #shipping_country').find('option:selected').text()
            };
            
            // Check if we have enough address data
            if (address.street && address.city) {
                $('.map-placeholder').html(`
                    <div class="map-loading">
                        <i class="bi bi-arrow-repeat spin"></i>
                        <p>Caricamento mappa...</p>
                    </div>
                `);
                
                // In production, integrate with Google Maps or similar
                // For now, show a placeholder message
                setTimeout(function() {
                    $('.map-placeholder').html(`
                        <i class="bi bi-geo-alt-fill" style="color: var(--feri-primary);"></i>
                        <p><strong>${address.street}</strong></p>
                        <p>${address.city}, ${address.state} ${address.postcode}</p>
                        <p>${address.country}</p>
                    `);
                }, 1000);
            }
        }
        
        // Attach to address fields
        $('#billing_address_1, #shipping_address_1, #billing_city, #shipping_city, #billing_state, #shipping_state, #billing_postcode, #shipping_postcode').on('change', updateMapPreview);

        // ========================================
        // FORM AUTOSAVE
        // ========================================
        // Autosave form data to prevent loss
        let autosaveTimer;
        $('.feri-edit-account-form, .feri-address-form').on('input change', 'input, select, textarea', function() {
            clearTimeout(autosaveTimer);
            const $form = $(this).closest('form');
            
            autosaveTimer = setTimeout(function() {
                // Save to localStorage
                const formData = $form.serializeArray();
                const formId = $form.attr('class');
                localStorage.setItem('feri_form_' + formId, JSON.stringify(formData));
                
                // Show saved indicator
                showAutosaveIndicator();
            }, 2000);
        });
        
        function showAutosaveIndicator() {
            const indicator = $('<div class="autosave-indicator"><i class="bi bi-check-circle"></i> Bozza salvata</div>');
            $('body').append(indicator);
            
            setTimeout(function() {
                indicator.fadeOut(function() {
                    $(this).remove();
                });
            }, 2000);
        }
        
        // Restore form data on page load
        $('.feri-edit-account-form, .feri-address-form').each(function() {
            const $form = $(this);
            const formId = $form.attr('class');
            const savedData = localStorage.getItem('feri_form_' + formId);
            
            if (savedData) {
                const formData = JSON.parse(savedData);
                formData.forEach(function(field) {
                    const $field = $form.find('[name="' + field.name + '"]');
                    if ($field.length && !$field.val()) {
                        $field.val(field.value);
                    }
                });
            }
        });
        
        // Clear saved data on successful form submission
        $('.feri-edit-account-form, .feri-address-form').on('submit', function() {
            const formId = $(this).attr('class');
            localStorage.removeItem('feri_form_' + formId);
        });
        // Aggiungi funzionalità copia negli ordini
        $(document).on('click', '.order-number', function() {
            const orderNumber = $(this).text();
            copyToClipboard(orderNumber);
            
            // Feedback visivo
            const $this = $(this);
            const originalText = $this.text();
            $this.text('Copiato!').addClass('copied');
            
            setTimeout(function() {
                $this.text(originalText).removeClass('copied');
            }, 2000);
        });

        // Funzione per copiare testo
        function copyToClipboard(text) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text);
            } else {
                // Fallback per browser più vecchi
                const $temp = $('<input>');
                $('body').append($temp);
                $temp.val(text).select();
                document.execCommand('copy');
                $temp.remove();
            }
        }

        // ========================================
        // PRINT ORDER
        // ========================================
        $(document).on('click', '.print-order', function(e) {
            e.preventDefault();
            window.print();
        });

        // ========================================
        // LAZY LOADING IMAGES
        // ========================================
        // Lazy load per le immagini prodotto negli ordini
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            const lazyImages = document.querySelectorAll('img.lazy');
            lazyImages.forEach(function(img) {
                imageObserver.observe(img);
            });
        }

        // ========================================
        // RESPONSIVE TABLES
        // ========================================
        // Rendi le tabelle responsive
        $('.woocommerce-MyAccount-content table').wrap('<div class="table-responsive"></div>');

        // ========================================
        // SESSION TIMEOUT WARNING
        // ========================================
        // Avvisa l'utente prima del logout automatico
        let sessionTimeout;
        let warningTimeout;
        const sessionDuration = 30 * 60 * 1000; // 30 minuti
        const warningTime = 5 * 60 * 1000; // Avviso 5 minuti prima

        function resetSessionTimer() {
            clearTimeout(sessionTimeout);
            clearTimeout(warningTimeout);
            
            warningTimeout = setTimeout(function() {
                showSessionWarning();
            }, sessionDuration - warningTime);
            
            sessionTimeout = setTimeout(function() {
                window.location.href = wc_account_params.logout_url;
            }, sessionDuration);
        }

        function showSessionWarning() {
            const warningHtml = `
                <div class="feri-session-warning">
                    <div class="warning-content">
                        <i class="bi bi-exclamation-triangle"></i>
                        <p>La tua sessione sta per scadere. Vuoi rimanere connesso?</p>
                        <button class="btn-stay-logged">Rimani connesso</button>
                    </div>
                </div>
            `;
            
            $('body').append(warningHtml);
            
            $('.btn-stay-logged').on('click', function() {
                $('.feri-session-warning').remove();
                resetSessionTimer();
            });
        }

        // Inizializza timer
        if ($('.woocommerce-MyAccount-content').length) {
            resetSessionTimer();
            
            // Reset timer su attività utente
            $(document).on('click keypress', function() {
                resetSessionTimer();
            });
        }

        // ========================================
        // SIMPLE ADDRESS FORM ENHANCEMENTS
        // ========================================
        if ($('.simple-address-form').length) {
            
            // Placeholder semplici
            $('#billing_first_name, #shipping_first_name').attr('placeholder', 'Es. Mario');
            $('#billing_last_name, #shipping_last_name').attr('placeholder', 'Es. Rossi');
            $('#billing_company, #shipping_company').attr('placeholder', 'Opzionale');
            $('#billing_address_1, #shipping_address_1').attr('placeholder', 'Via/Piazza e numero civico');
            $('#billing_address_2, #shipping_address_2').attr('placeholder', 'Appartamento, scala, interno (opzionale)');
            $('#billing_city, #shipping_city').attr('placeholder', 'Es. Milano');
            $('#billing_postcode, #shipping_postcode').attr('placeholder', 'Es. 20100');
            $('#billing_phone, #shipping_phone').attr('placeholder', 'Es. 333 123 4567');
            $('#billing_email').attr('placeholder', 'nome@email.com');
            
            // CAP - solo numeri, max 5 cifre
            $('#billing_postcode, #shipping_postcode').on('input', function() {
                $(this).val($(this).val().replace(/\D/g, '').slice(0, 5));
            });
            
            // Formattazione telefono semplice
            $('#billing_phone, #shipping_phone').on('blur', function() {
                let phone = $(this).val().replace(/\D/g, '');
                if (phone.length >= 10) {
                    if (phone.startsWith('3')) {
                        // Cellulare: 333 123 4567
                        phone = phone.slice(0, 3) + ' ' + phone.slice(3, 6) + ' ' + phone.slice(6, 10);
                    } else {
                        // Fisso: 02 1234 5678
                        phone = phone.slice(0, 2) + ' ' + phone.slice(2, 6) + ' ' + phone.slice(6, 10);
                    }
                    $(this).val(phone);
                }
            });
            
            // Email validation semplice
            $('#billing_email').on('blur', function() {
                const email = $(this).val();
                if (email && !isValidEmail(email)) {
                    $(this).addClass('error');
                } else {
                    $(this).removeClass('error');
                }
            });
            
            // Smooth focus
            $('.simple-address-form input, .simple-address-form select').on('focus', function() {
                $(this).parent('.form-row').addClass('focused');
            }).on('blur', function() {
                $(this).parent('.form-row').removeClass('focused');
            });
        }
        // Aggiungi placeholder personalizzati
        function beautifyAddressForms() {
            // Placeholder per i campi
            const placeholders = {
                'billing_first_name': 'Mario',
                'shipping_first_name': 'Mario',
                'billing_last_name': 'Rossi',
                'shipping_last_name': 'Rossi',
                'billing_company': 'Nome azienda (opzionale)',
                'shipping_company': 'Nome azienda (opzionale)',
                'billing_address_1': 'Via Roma, 123',
                'shipping_address_1': 'Via Roma, 123',
                'billing_address_2': 'Scala A, Interno 5',
                'shipping_address_2': 'Scala A, Interno 5',
                'billing_city': 'Milano',
                'shipping_city': 'Milano',
                'billing_postcode': '20100',
                'shipping_postcode': '20100',
                'billing_phone': '333 123 4567',
                'shipping_phone': '333 123 4567',
                'billing_email': 'mario.rossi@email.com'
            };
            
            // Applica placeholder
            Object.keys(placeholders).forEach(function(fieldId) {
                const $field = $('#' + fieldId);
                if ($field.length) {
                    $field.attr('placeholder', placeholders[fieldId]);
                }
            });
            
            // Formattazione automatica CAP (5 cifre per Italia)
            $('#billing_postcode, #shipping_postcode').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                if (value.length > 5) {
                    value = value.slice(0, 5);
                }
                $(this).val(value);
            });
            
            // Formattazione telefono italiano
            $('#billing_phone, #shipping_phone').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                let formatted = '';
                
                // Formato: 333 123 4567 o 02 1234 5678
                if (value.startsWith('3')) {
                    // Cellulare
                    if (value.length <= 3) {
                        formatted = value;
                    } else if (value.length <= 6) {
                        formatted = value.slice(0, 3) + ' ' + value.slice(3);
                    } else {
                        formatted = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6, 10);
                    }
                } else {
                    // Fisso
                    if (value.length <= 2) {
                        formatted = value;
                    } else if (value.length <= 6) {
                        formatted = value.slice(0, 2) + ' ' + value.slice(2);
                    } else {
                        formatted = value.slice(0, 2) + ' ' + value.slice(2, 6) + ' ' + value.slice(6, 10);
                    }
                }
                
                $(this).val(formatted);
            });
            
            // Validazione email in tempo reale
            $('#billing_email').on('blur', function() {
                const email = $(this).val();
                const $formRow = $(this).closest('.form-row');
                
                if (email && !isValidEmail(email)) {
                    $formRow.addClass('woocommerce-invalid');
                    if (!$formRow.find('.email-error').length) {
                        $(this).after('<span class="email-error" style="color: var(--feri-danger); font-size: 13px; margin-top: 5px; display: block;">Inserisci un indirizzo email valido</span>');
                    }
                } else {
                    $formRow.removeClass('woocommerce-invalid');
                    $formRow.find('.email-error').remove();
                }
            });
            
            // Animazione focus sui campi
            $('.feri-address-form input, .feri-address-form select').on('focus', function() {
                $(this).closest('.form-row').addClass('focused');
            }).on('blur', function() {
                $(this).closest('.form-row').removeClass('focused');
            });
        }
        
        // Inizializza quando la pagina è pronta
        if ($('.feri-address-form').length) {
            beautifyAddressForms();
            
            // Re-inizializza dopo AJAX di WooCommerce
            $(document.body).on('country_to_state_changed', function() {
                beautifyAddressForms();
            });
        }

        // ========================================
        // SMOOTH SCROLL TO ERRORS
        // ========================================
        if ($('.woocommerce-error').length) {
            $('html, body').animate({
                scrollTop: $('.woocommerce-error').offset().top - 100
            }, 500);
        }
        // Gestione focus per accessibilità
        $('.feri-nav-menu a').on('focus', function() {
            $(this).parent().addClass('focused');
        }).on('blur', function() {
            $(this).parent().removeClass('focused');
        }); 
    }); // End document ready

})(jQuery);