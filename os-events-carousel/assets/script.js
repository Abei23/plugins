document.addEventListener("DOMContentLoaded", function () {
    const carousels = document.querySelectorAll(".os-events-carousel");

    carousels.forEach(function (carousel) {
        const track = carousel.querySelector(".os-events-track");
        const slides = carousel.querySelectorAll(".os-event-slide");
        const prevBtn = carousel.querySelector(".os-event-prev");
        const nextBtn = carousel.querySelector(".os-event-next");

        let index = 0;

        function updateSlide() {
            const offset = -index * 100;
            track.style.transform = "translateX(" + offset + "%)";
        }

        if (!slides.length) return;

        // Start på første slide
        updateSlide();

        prevBtn.addEventListener("click", function () {
            index = (index - 1 + slides.length) % slides.length;
            updateSlide();
        });

        nextBtn.addEventListener("click", function () {
            index = (index + 1) % slides.length;
            updateSlide();
        });
    });
});