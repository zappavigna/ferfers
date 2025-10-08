document.addEventListener('DOMContentLoaded', function() {
    const sliders = document.querySelectorAll('.product-image-slider');

    sliders.forEach(slider => {
        const images = slider.querySelectorAll('img');
        const imageCount = images.length;

        if (imageCount <= 1) {
            return; // Non fare nulla se c'è solo un'immagine o nessuna
        }
        
        // Funzione per aggiornare l'immagine visibile
        const updateImage = (event) => {
            // Previene il click sul link o lo scroll della pagina durante lo swipe
            event.preventDefault(); 
            event.stopPropagation();

            const rect = slider.getBoundingClientRect();
            // Gestisce sia eventi mouse che touch
            const x = (event.touches ? event.touches[0].clientX : event.clientX) - rect.left;
            const width = slider.offsetWidth;

            // Calcola la frazione del movimento (da 0 a 1)
            const progress = Math.max(0, Math.min(x / width, 1));

            // Calcola l'indice dell'immagine da mostrare
            let index = Math.floor(progress * imageCount);
            // Assicura che l'indice non superi il massimo
            index = Math.min(index, imageCount - 1);

            // Rimuove 'active' da tutte le immagini e la aggiunge a quella corretta
            images.forEach((img, i) => {
                img.classList.toggle('active', i === index);
            });
        };

        // Funzione per resettare alla prima immagine
        const resetToFirstImage = () => {
            images.forEach((img, i) => {
                img.classList.toggle('active', i === 0);
            });
        };

        // Aggiunge gli event listener per desktop e mobile
        slider.addEventListener('mousemove', updateImage);
        slider.addEventListener('mouseleave', resetToFirstImage);
        // Usiamo passive: false perché chiamiamo preventDefault()
        slider.addEventListener('touchmove', updateImage, { passive: false }); 
        slider.addEventListener('touchend', resetToFirstImage);
    });
});