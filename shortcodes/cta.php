<?php

function rikodev_cta_section() {

    ob_start(); ?>

    <section class="rikodev-cta" id="contact">

        <div class="rikodev-container">

            <!-- 🔥 TITLE -->
            <h2 class="rikodev-cta-title">
                Prêt à développer votre présence en ligne ?
            </h2>

            <!-- 💡 TEXTO -->
            <p class="rikodev-cta-text">
                Donnez une nouvelle dimension à votre activité avec un site moderne et performant.
                Parlons de votre projet dès aujourd’hui.
            </p>

            <!-- 🔘 BUTTON -->
            <div class="rikodev-cta-button">
                <a href="#" class="rikodev-btn rikodev-btn-primary">
                    Demander un devis
                </a>
            </div>

        </div>

    </section>

    <?php
    return ob_get_clean();
}

add_shortcode('rikodev_cta', 'rikodev_cta_section');