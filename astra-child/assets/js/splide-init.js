document.addEventListener('DOMContentLoaded', function () {
    // Seleziona tutti gli slider nella pagina
    const sliders = document.querySelectorAll('.product-gallery-slider');

    if (sliders.length > 0) {
        sliders.forEach(slider => {
            // Inizializza Splide su ogni slider
            new Splide(slider, {
                type      : 'fade', // Effetto di transizione (usa 'slide' per scorrimento)
                rewind    : true,   // Torna alla prima slide dopo l'ultima
                pagination: true,  // Mostra i pallini di navigazione
                arrows    : false,  // Nasconde le frecce laterali
                drag      : true,   // Abilita lo swipe con mouse e tocco
            }).mount();
        });
    }
});