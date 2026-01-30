/**
 * Carusel - Funcționalități suplimentare
 */

document.addEventListener('DOMContentLoaded', function() {
    // Auto-rotate carusel-ul fiecare 5 secunde
    const carousels = document.querySelectorAll('.carousel');

    carousels.forEach(carousel => {
        // Setează interval de auto-rotate
        const bootstrapCarousel = new bootstrap.Carousel(carousel, {
            interval: 5000,
            wrap: true
        });

        // Event listeners pentru controale manuale
        carousel.addEventListener('slide.bs.carousel', function() {
            // Orice cod suplimentar la schimbarea slide-ului
        });
    });

    // Smooth scroll pentru linkuri interne
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
