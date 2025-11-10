<?php
/*
Plugin Name: OS Events Carousel
Description: Simpelt event-carousel til OS Kaffe & Vin, der viser kommende events nederst på siden.
Version: 1.0
Author: Abeivarmaa Arulmurugan
*/

// Shortcode-funktion til at vise karousellen
function os_events_carousel_shortcode() {
    ob_start(); 
    ?>

    <!-- Inline CSS kun for at være sikker på, at det loader -->
    <style>
    .os-events-carousel {
        position: relative;
        max-width: 900px;
        margin: 60px auto 40px auto;
        overflow: hidden;
        background: #F5F0E6;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        padding: 30px 40px;
        text-align: left;
    }

    .os-events-title {
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 1.6rem;
        color: #3B2F2F;
    }

    .os-events-track {
        display: flex;
        transition: transform 0.5s ease;
    }

    .os-event-slide {
        min-width: 100%;
        box-sizing: border-box;
        animation: osFadeUp 0.6s ease both;
    }

    .os-event-slide h3 {
        font-size: 1.3rem;
        margin-bottom: 6px;
        color: #3B2F2F;
    }

    .os-event-date {
        font-weight: 600;
        color: #9E6B41;
        margin-bottom: 6px;
    }

    .os-event-desc {
        margin: 0;
        line-height: 1.5;
        color: #44352D;
    }

    .os-event-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: rgba(62, 46, 35, 0.9);
        color: #FDF8F0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .os-event-prev {
        left: 12px;
    }

    .os-event-next {
        right: 12px;
    }

    .os-event-nav:hover {
        background: #9E6B41;
    }

    @keyframes osFadeUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .os-events-carousel {
            padding: 20px;
        }

        .os-events-title {
            font-size: 1.4rem;
        }

        .os-event-slide h3 {
            font-size: 1.2rem;
        }
    }
    </style>
    
    <div class="os-events-carousel" aria-label="Kommende events hos OS Kaffe & Vin">
        <h2 class="os-events-title">Kommende events hos OS Kaffe &amp; Vin</h2>
        
        <div class="os-events-track">
            <article class="os-event-slide">
                <h3>Vinsmagning: Naturvin & fællesskab</h3>
                <p class="os-event-date">Torsdag d. 24. oktober kl. 19.00</p>
                <p class="os-event-desc">
                    Smag naturvin, del historier ved bordet og mød nye mennesker i vores fælles stue.
                </p>
            </article>

            <article class="os-event-slide">
                <h3>Offline Aften med The Offline Club</h3>
                <p class="os-event-date">Mandag d. 28. oktober kl. 18.30</p>
                <p class="os-event-desc">
                    Læg mobilen væk, spil spil, snak og nyd roen sammen med andre uden skærme.
                </p>
            </article>

            <article class="os-event-slide">
                <h3>Fællesbord & Banko</h3>
                <p class="os-event-date">Søndag d. 2. november kl. 17.00</p>
                <p class="os-event-desc">
                    Fællesspisning, banko og præmier – perfekt til både venner og nye bekendtskaber.
                </p>
            </article>
        </div>

        <button class="os-event-nav os-event-prev" aria-label="Forrige event">&#10094;</button>
        <button class="os-event-nav os-event-next" aria-label="Næste event">&#10095;</button>
    </div>

    <script>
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
    </script>

    <?php
    return ob_get_clean();
}
add_shortcode('os_events_carousel', 'os_events_carousel_shortcode');