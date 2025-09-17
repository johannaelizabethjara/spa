// public/js/carousel.js
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.image-carousel');
    
    // Smooth scroll con rueda del mouse
    carousel.addEventListener('wheel', function(e) {
        if (e.deltaY !== 0) {
            e.preventDefault();
            carousel.scrollLeft += e.deltaY;
        }
    });

    // Navegación con teclado
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            carousel.scrollLeft -= 300;
        } else if (e.key === 'ArrowRight') {
            carousel.scrollLeft += 300;
        }
    });
});