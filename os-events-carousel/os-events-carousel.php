<?php
/*
Plugin Name: OS Events Carousel
Description: Simpelt event-carousel til OS Kaffe & Vin, der viser kommende events nederst på siden.
Version: 1.0
Author: Abeivarmaa Arulmurugan
*/

// 1️ Indlæs CSS og JavaScript til plugin'et
function os_events_carousel_enqueue_assets() {
    wp_enqueue_style(
        'os-events-carousel-style',
        plugin_dir_url(_FILE_) . 'assets/style.css'
    );

    wp_enqueue_script(
        'os-events-carousel-script',
        plugin_dir_url(_FILE_) . 'assets/script.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'os_events_carousel_enqueue_assets');


// 2️ Shortcode-funktion til at vise karousellen
function os_events_carousel_shortcode() {

    // 3️ Start output-buffer – gør det muligt at "returnere" HTML
    ob_start(); 
    ?>
    
    <!-- 4️ HTML-struktur for karousellen -->
    <div class="os-events-carousel" aria-label="Kommende events hos OS Kaffe & Vin">
        <h2 class="os-events-title">Kommende events hos OS Kaffe &amp; Vin</h2>
        
        <div class="os-events-track">
            <article class="os-event-slide active">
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

        <!-- 5️ Navigationsknapper -->
        <button class="os-event-nav os-event-prev" aria-label="Forrige event">&#10094;</button>
        <button class="os-event-nav os-event-next" aria-label="Næste event">&#10095;</button>
    </div>

    <?php
    // 6️ Afslut output-buffer og returnér HTML til WordPress
    return ob_get_clean();
}

// 7️ Registrér shortcoden [os_events_carousel]
add_shortcode('os_events_carousel', 'os_events_carousel_shortcode');