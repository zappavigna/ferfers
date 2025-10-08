(function($) {
    $(document).ready(function() {

        // Seleziona gli elementi principali
        const modalContainer = $('#ff-modal-container');
        const modalTrigger = $('.header-account-wrapper > a');
        const modalClose = $('.ff-modal-close, .ff-modal-overlay');
        const tabLinks = $('.ff-tabs-nav a');

        // 1. GESTIONE APERTURA MODALE
        modalTrigger.on('click', function(e) {
            // Controlliamo se il corpo ha già la classe che indica che l'utente è loggato
            // (WordPress aggiunge la classe 'logged-in' al body)
            if (!$('body').hasClass('logged-in')) {
                e.preventDefault(); // Impedisce al link di navigare
                modalContainer.addClass('is-open');
                // Opzionale: impedisce lo scroll della pagina sottostante
                $('body').css('overflow', 'hidden'); 
            }
        });

        // 2. GESTIONE CHIUSURA MODALE
        modalClose.on('click', function(e) {
            e.preventDefault();
            modalContainer.removeClass('is-open');
             // Ripristina lo scroll della pagina
            $('body').css('overflow', '');
        });

        // 3. GESTIONE DEI TAB
        tabLinks.on('click', function(e) {
            e.preventDefault();

            const targetTab = $(this).attr('href'); // Es: '#ff-login'

            // Rimuovi la classe 'active' da tutti i link e contenuti
            tabLinks.removeClass('active');
            $('.ff-tab-content').removeClass('active');

            // Aggiungi la classe 'active' al link cliccato e al suo contenuto target
            $(this).addClass('active');
            $(targetTab).addClass('active');
        });

    });
})(jQuery);