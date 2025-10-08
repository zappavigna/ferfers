/**
 * Feri Fer's Custom JavaScript
 * Header, Cart Dropdown, Search e altre funzionalità
 */

(function($) {
    'use strict';

    const FeriTheme = {

        // Cache degli elementi DOM per performance
        elements: {},
        
        // Timer per gestire timeout e ridimensionamento
        timers: {},
        
        // Inizializza tutte le funzionalità
        init: function() {
            this.cacheElements();
            this.initHeaderSticky();
            this.initMenuToggle();
            this.initSearchModal();
            this.initAjaxSearch();
            this.initCartDropdown();
            this.initMegaMenu();
            this.initMobileMenu();
            this.initGlobalEscHandler();
            this.initPreventFormSubmit();
            this.initOwlCarousel();
        },

        // Memorizza gli elementi DOM per un accesso più rapido
        cacheElements: function() {
            this.elements = {
                header: $('#mainHeader'),
                menuToggle: $('#menuToggle'),
                menuClose: $('#menuClose'),
                fullscreenMenu: $('#fullscreenMenu'),
                menuSidebar: $('.menu-sidebar'),
                searchToggle: $('#searchToggle'),
                mobileSearchToggle: $('#mobileSearchToggle'),
                searchCloseBtn: $('#searchCloseBtn'),
                searchModal: $('#searchModal'),
                searchInput: $('#searchInput'),
                searchResults: $('#searchResults'),
                headerSearchInput: $('#headerSearchInput'),
                headerSearchResults: $('#headerSearchResults'),
                cartWrapper: $('.header-cart-wrapper'),
                cartIcon: $('#cartDropdownToggle'),
                cartDropdown: $('#cartDropdown'),
                mainNav: $('.header-inner .nav-menu'),
                megaMenuContainer: $('#megaMenuContainer'),
            };
        },

        // ========================================
        // 1. HEADER STICKY
        // ========================================
        initHeaderSticky: function() {
            const { header } = this.elements;
            if (header.length && header.hasClass('header-home')) {
                let lastScrollTop = 0;
                $(window).on('scroll', () => {
                    const currentScroll = $(window).scrollTop();
                    header.toggleClass('is-sticky', currentScroll > 100);
                    header.css('transform', currentScroll > lastScrollTop && currentScroll > 200 ? 'translateY(-100%)' : 'translateY(0)');
                    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
                });
            }
        },

        // ========================================
        // 2. MENU TOGGLE (Full Screen)
        // ========================================
        initMenuToggle: function() {
            const { menuToggle, menuClose, fullscreenMenu, menuSidebar } = this.elements;
            
            const openMenu = () => {
                fullscreenMenu.addClass('active');
                menuToggle.addClass('active');
                $('body').addClass('menu-open');
                setTimeout(() => menuClose.focus(), 300);
            };

            const closeMenu = () => {
                fullscreenMenu.removeClass('active');
                menuToggle.removeClass('active');
                $('body').removeClass('menu-open');
                menuToggle.focus();
            };

            const handleToggle = (e) => {
                if (e.key === 'Enter' || e.key === ' ' || e.type === 'click') {
                    e.preventDefault();
                    if (fullscreenMenu.hasClass('active')) {
                        closeMenu();
                    } else {
                        openMenu();
                    }
                }
            };
            
            menuToggle.on('click keydown', handleToggle);
            menuClose.on('click keydown', handleToggle);
            fullscreenMenu.on('click', (e) => {
                if (!menuSidebar.is(e.target) && !menuSidebar.has(e.target).length) {
                    closeMenu();
                }
            });
            $('.fullscreen-menu nav a').on('click', () => {
                closeMenu();
            });
            this.closeMenu = closeMenu;
        },

        // ========================================
        // 3. SEARCH MODAL
        // ========================================
        initSearchModal: function() {
            const { searchToggle, mobileSearchToggle, searchCloseBtn, searchModal, searchInput } = this.elements;

            const openSearch = () => {
                searchModal.addClass('active');
                $('body').addClass('search-modal-open');
                setTimeout(() => searchInput.focus(), 300);
            };

            const closeSearch = () => {
                searchModal.removeClass('active');
                $('body').removeClass('search-modal-open');
                searchInput.val('');
                this.hideSearchResults(this.elements.searchResults);
                this.hideSearchResults(this.elements.headerSearchResults);
            };
            
            searchToggle.add(mobileSearchToggle).on('click keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ' || e.type === 'click') {
                    e.preventDefault();
                    openSearch();
                }
            });
            searchCloseBtn.on('click keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ' || e.type === 'click') {
                    e.preventDefault();
                    closeSearch();
                }
            });
            searchModal.on('click', (e) => {
                if ($(e.target).is(searchModal) || $(e.target).hasClass('search-modal-container')) {
                    closeSearch();
                }
            });
            
            this.closeSearch = closeSearch;
        },
        
        // ========================================
        // 4. AJAX SEARCH
        // ========================================
        initAjaxSearch: function() {
            const initSearch = (inputSelector, resultsSelector) => {
                const $input = $(inputSelector);
                const $results = $(resultsSelector);
                let currentRequest = null;
                const cache = {};

                if ($input.length && $results.length && typeof feri_ajax !== 'undefined') {
                    $input.on('input', () => {
                        clearTimeout(this.timers.searchTimeout);
                        if (currentRequest && currentRequest.readyState !== 4) {
                            currentRequest.abort();
                        }

                        const searchTerm = $input.val().trim();
                        if (searchTerm.length > 2) {
                            if (cache[searchTerm]) {
                                $results.html(cache[searchTerm]).addClass('show');
                                return;
                            }
                            
                            this.showSearchLoading($results);
                            
                            this.timers.searchTimeout = setTimeout(() => {
                                currentRequest = $.ajax({
                                    url: feri_ajax.ajax_url,
                                    type: 'POST',
                                    data: { action: 'ajax_search_products', search: searchTerm, nonce: feri_ajax.nonce },
                                    success: (response) => {
                                        if (response.success) {
                                            cache[searchTerm] = response.data.html;
                                            $results.html(response.data.html).addClass('show');
                                        } else {
                                            this.showSearchError($results);
                                        }
                                    },
                                    error: (xhr) => {
                                        if (xhr.statusText !== 'abort') this.showSearchError($results);
                                    }
                                });
                            }, 250);
                        } else {
                            this.hideSearchResults($results);
                        }
                    });

                    $(document).on('click', resultsSelector + ' .suggestion-tag', (e) => {
                        e.preventDefault();
                        $input.val($(e.target).text().trim()).trigger('input');
                    });
                }
            };

            initSearch('#searchInput', '#searchResults');
            initSearch('#headerSearchInput', '#headerSearchResults');
            
            $(document).on('click', (e) => {
                if (!$(e.target).closest('.ajax-search-results, .header-search-results').length && 
                    !$(e.target).is('#searchInput, #headerSearchInput')) {
                    this.hideSearchResults($('.ajax-search-results, .header-search-results'));
                }
            });
        },
        
        showSearchLoading: function($container) {
            $container.html(`<div class="search-loading"><div class="search-spinner"></div><div class="search-loading-text">Ricerca in corso...</div></div>`).addClass('show');
        },
        showSearchError: function($container) {
            $container.html(`<div class="no-results"><p style="color: #ff6b6b;">Si è verificato un errore. Riprova.</p></div>`).addClass('show');
        },
        hideSearchResults: function($container) {
            $container.html('').removeClass('show');
        },

        // ========================================
        // 5. CART DROPDOWN
        // ========================================
        initCartDropdown: function() {
            const { cartWrapper, cartIcon, cartDropdown } = this.elements;
            
            if (!cartWrapper.length) return;

            const openCartDropdown = () => {
                clearTimeout(this.timers.cartCloseTimeout);
                cartWrapper.addClass('active');
                cartIcon.attr('aria-expanded', 'true');
            };

            const closeCartDropdown = () => {
                cartWrapper.removeClass('active');
                cartIcon.attr('aria-expanded', 'false');
            };
            
            cartIcon.on('click', (e) => {
                e.preventDefault();
                if (cartWrapper.hasClass('active')) {
                    closeCartDropdown();
                } else {
                    openCartDropdown();
                }
            });

            if ($(window).width() > 768) {
                cartWrapper.on('mouseenter', openCartDropdown);
                cartWrapper.on('mouseleave', () => {
                    this.timers.cartCloseTimeout = setTimeout(closeCartDropdown, 300);
                });
            }

            $(document).on('click', (e) => {
                if (!cartWrapper.is(e.target) && cartWrapper.has(e.target).length === 0) {
                    closeCartDropdown();
                }
            });
            
            // Gestione rimozione prodotti via AJAX
            $(document).on('click', '.cart-dropdown .remove-item', (e) => {
                e.preventDefault();
                const $this = $(e.currentTarget);
                const cartItemKey = $this.data('cart_item_key');
                const $itemElement = $this.closest('.cart-dropdown-item');
                
                $this.prop('disabled', true);
                $itemElement.addClass('removing');
                
                $.ajax({
                    url: feri_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'feri_ajax_remove_cart_item',
                        cart_item_key: cartItemKey,
                        nonce: feri_ajax.nonce
                    },
                    success: (response) => {
                        if (response.success && response.data.fragments) {
                            $.each(response.data.fragments, (key, value) => $(key).replaceWith(value));
                            $(document.body).trigger('wc_fragment_refresh');
                            $(document.body).trigger('removed_from_cart');
                            if (response.data.cart_count === 0) setTimeout(closeCartDropdown, 1500);
                        } else {
                            $itemElement.removeClass('removing');
                            $this.prop('disabled', false);
                            console.error('Errore nella rimozione del prodotto:', response.data);
                        }
                    },
                    error: () => {
                        $itemElement.removeClass('removing');
                        $this.prop('disabled', false);
                        console.error('Errore AJAX durante la rimozione.');
                    }
                });
            });
            this.closeCartDropdown = closeCartDropdown;
        },
        
        // ========================================
        // 6. MEGA MENU
        // ========================================
        initMegaMenu: function() {
            const { mainNav, megaMenuContainer } = this.elements;
            if (!mainNav.length || !megaMenuContainer.length) return;

            const categoryData = window.feri_mega_menu && window.feri_mega_menu.categories ? window.feri_mega_menu.categories : {};
            if (Object.keys(categoryData).length === 0) return;

            let isMenuActive = false;
            let currentMenuTrigger = null;

            const populateMegaMenu = () => {
                const categoriesContainer = $('#megaMenuCategories');
                categoriesContainer.empty();
                Object.keys(categoryData).forEach((key) => {
                    const category = categoryData[key];
                    const categoryItem = $(`<li class="mega-menu-category-item"><a href="${category.url}" class="mega-menu-category-link" data-category="${key}"><span class="mega-menu-category-name">${category.name}</span><span class="mega-menu-category-count">${category.count}</span></a></li>`);
                    categoriesContainer.append(categoryItem);
                });
                const firstCategory = Object.keys(categoryData)[0];
                if (firstCategory) {
                    this.showCategoryContent(firstCategory, categoryData);
                    categoriesContainer.find('.mega-menu-category-link').first().addClass('active');
                }
            };
            
            const closeMegaMenu = () => {
                megaMenuContainer.removeClass('active');
                $('.nav-menu > li').removeClass('mega-menu-active');
                $('body').removeClass('mega-menu-open');
                currentMenuTrigger = null;
            };

            $(document).on('mouseenter', '.mega-menu-category-link', (e) => {
                const $this = $(e.currentTarget);
                const categoryKey = $this.data('category');
                $('.mega-menu-category-link').removeClass('active');
                $this.addClass('active');
                this.showCategoryContent(categoryKey, categoryData);
            });

            $(document).on('mouseenter', '.header-inner .nav-menu > li.has-mega-menu > a', (e) => {
                e.preventDefault();
                clearTimeout(this.timers.megaMenuTimeout);
                isMenuActive = true;
                currentMenuTrigger = $(e.currentTarget).parent();
                
                $('.nav-menu > li').removeClass('mega-menu-active');
                currentMenuTrigger.addClass('mega-menu-active');
                
                if ($('#megaMenuCategories').children().length === 0) {
                    populateMegaMenu();
                }
                
                megaMenuContainer.addClass('active');
                $('body').addClass('mega-menu-open');
            });

            $(document).on('mouseleave', '.header-inner .nav-menu > li.has-mega-menu', () => {
                isMenuActive = false;
                this.timers.megaMenuTimeout = setTimeout(() => {
                    if (!isMenuActive) closeMegaMenu();
                }, 300);
            });

            megaMenuContainer.on('mouseenter', () => {
                clearTimeout(this.timers.megaMenuTimeout);
                isMenuActive = true;
            }).on('mouseleave', () => {
                isMenuActive = false;
                this.timers.megaMenuTimeout = setTimeout(closeMegaMenu, 300);
            });

            $(document).on('click', (e) => {
                if (!$(e.target).closest('.mega-menu-container, .has-mega-menu').length) {
                    closeMegaMenu();
                }
            });
            this.closeMegaMenu = closeMegaMenu;
        },

        showCategoryContent: function(categoryKey, categoryData) {
            const category = categoryData[categoryKey];
            if (!category) return;
            const $img = $('#megaMenuImage');
            const subcategoriesContainer = $('#megaMenuSubcategories');
            
            $img.fadeOut(200, () => $img.attr('src', category.image).fadeIn(200));
            $('.mega-menu-image-title').text(category.name);

            subcategoriesContainer.fadeOut(200, () => {
                subcategoriesContainer.empty();
                const subcategoryWrapper = $('<div class="mega-menu-subcategory-wrapper active"></div>');
                
                if (category.subcategories && category.subcategories.length > 0) {
                    const subcategoryGrid = $('<div class="mega-menu-subcategory-grid"></div>');
                    category.subcategories.forEach(subcat => {
                        subcategoryGrid.append($(`<a href="${subcat.url}" class="mega-menu-subcategory-link">${subcat.name} ${subcat.count > 0 ? `<span class="subcat-count">(${subcat.count})</span>` : ''}</a>`));
                    });
                    subcategoryWrapper.append(subcategoryGrid);
                    subcategoryWrapper.append($(`<a href="${category.url}" class="mega-menu-view-all">Vai alla collezione ${category.name} →</a>`));
                } else {
                    subcategoryWrapper.append($('<p class="no-subcategories">Nessuna sottocategoria disponibile</p>'));
                    subcategoryWrapper.append($(`<a href="${category.url}" class="mega-menu-view-all">Vai a ${category.name} →</a>`));
                }
                
                subcategoriesContainer.append(subcategoryWrapper).fadeIn(200);
            });
        },
        
        // ========================================
        // 7. MOBILE MENU LOGIC
        // ========================================
        initMobileMenu: function() {
            const $mobileMenu = $('.mobile-menu');
            if (!$mobileMenu.length) return;
            
            $mobileMenu.on('click', '.submenu-toggle', (e) => {
                e.stopPropagation();
                e.preventDefault();
                const $button = $(e.currentTarget);
                const $parent = $button.closest('li');
                const $submenu = $parent.children('.sub-menu');
                
                $button.toggleClass('expanded');
                $parent.toggleClass('menu-open');
                
                if ($button.hasClass('expanded')) {
                    $submenu.removeClass('collapsed').slideDown(300);
                } else {
                    $submenu.addClass('collapsed').slideUp(300);
                }
            });
        },
        
        // ========================================
        // 8. UTILITY
        // ========================================
        initGlobalEscHandler: function() {
            const { searchModal, fullscreenMenu, cartWrapper } = this.elements;
            
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (searchModal.hasClass('active')) {
                        this.closeSearch();
                    } else if (fullscreenMenu.hasClass('active')) {
                        this.closeMenu();
                    } else if (cartWrapper.hasClass('active')) {
                        this.closeCartDropdown();
                    } else if (this.elements.megaMenuContainer.hasClass('active')) {
                        this.closeMegaMenu();
                    }
                }
            });
        },

        initPreventFormSubmit: function() {
            $('.header-search-form').on('submit', function(e) {
                if ($(this).find('input[name="s"]').val().trim().length === 0) {
                    e.preventDefault();
                }
            });
        },

        initOwlCarousel: function() {
            if ($.fn.owlCarousel) {
                $('.owl-carousel').each(function() {
                    const $carousel = $(this);
                    $carousel.owlCarousel({
                        loop: true,
                        margin: 10,
                        nav: true,
                        dots: true,
                        autoplay: $carousel.data('autoplay') || false,
                        autoplayTimeout: $carousel.data('autoplay-timeout') || 5000,
                        responsive: {
                            0: { items: $carousel.data('mobile-items') || 1 },
                            600: { items: $carousel.data('tablet-items') || 3 },
                            1000: { items: $carousel.data('desktop-items') || 5 }
                        }
                    });
                });
            }
        }
    };

    $(document).ready(() => FeriTheme.init()); 
    // Usa 'body' come elemento statico per ascoltare i click sui pulsanti .qty-btn,
    // anche se vengono aggiunti dinamicamente alla pagina in un secondo momento.
    $('body').on('click', '.qty-btn', function(e) {
        e.preventDefault(); // Previene comportamenti indesiderati del pulsante
        
        var btn = $(this);
        // Trova l'input di quantità più vicino al pulsante cliccato
        var input = btn.closest('.quantity-wrapper').find('input.qty');
        
        // Se non trova l'input in quel modo, prova un'altra strategia più generica
        if (!input.length) {
            input = btn.siblings('.quantity').find('input.qty');
        }

        var val = parseFloat(input.val());
        var max = parseFloat(input.attr('max')) || 9999; // Fallback se 'max' non è definito
        var min = parseFloat(input.attr('min')) || 0;    // Fallback se 'min' non è definito
        var step = parseFloat(input.attr('step')) || 1;  // Fallback se 'step' non è definito

        if (btn.hasClass('plus')) {
            if (val < max) {
                input.val(val + step).trigger('change');
            }
        } else { // Se ha la classe 'minus'
            if (val > min) {
                input.val(val - step).trigger('change');
            }
        }
    });
    

})(jQuery);

document.addEventListener('DOMContentLoaded', function () {
    // Seleziona tutti gli elementi che hanno sottomenù
    const menuItemsWithChildren = document.querySelectorAll('.fullscreen-menu .menu-item-has-children');

    menuItemsWithChildren.forEach(item => {
        // Troviamo il link principale e il pulsante per il toggle
        const link = item.querySelector('a[data-depth="0"]');
        const toggle = item.querySelector('.submenu-toggle');

        // Aggiungiamo l'evento di click al pulsante toggle
        toggle.addEventListener('click', function (event) {
            
            // Fondamentale: impedisce al click di fare altre azioni
            event.preventDefault(); // Blocca l'azione di default (es. navigare a href="#")
            event.stopPropagation(); // Blocca la propagazione del click all'esterno! Questo è il fix principale.

            // Troviamo il sottomenù relativo a questo item
            const subMenu = item.querySelector('.sub-menu');
            
            // Controlliamo se il sottomenù è già aperto
            const isOpen = item.classList.contains('submenu-open');

            if (isOpen) {
                // Se è aperto, lo chiudiamo
                item.classList.remove('submenu-open');
                link.setAttribute('aria-expanded', 'false');
                subMenu.style.display = 'none'; // Nascondiamo il sottomenù
            } else {
                // Se è chiuso, lo apriamo
                item.classList.add('submenu-open');
                link.setAttribute('aria-expanded', 'true');
                subMenu.style.display = 'block'; // Mostriamo il sottomenù
            }
        });
    });
});