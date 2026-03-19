<?php

function rikodev_hero_section() {

    ob_start(); ?>

    <section class="rikodev-hero">

        <div class="rikodev-container">

            <!-- 🔥 TITLE -->
            <h1 class="rikodev-title">
                RikoDev Studio
            </h1>

            <!-- 💡 SUBTITLE -->
            <h2 class="rikodev-subtitle">
                Création de sites modernes et boutiques WooCommerce performantes
            </h2>

            <!-- 🧠 DESCRIPTION -->
            <p class="rikodev-description">
                Attirez plus de clients, améliorez votre image et augmentez vos ventes grâce à des solutions digitales rapides et optimisées.
            </p>

            <!-- 🚀 BENEFITS GRID -->
            <div class="rikodev-benefits">

                <div class="rikodev-benefit">
                    ⚡ Rapide
                </div>

                <div class="rikodev-benefit">
                    🎯 Conversion
                </div>

                <div class="rikodev-benefit">
                    🔧 Sur mesure
                </div>

            </div>

            <!-- 🔘 CTA -->
            <div class="rikodev-buttons">
                <a href="#services" class="rikodev-btn rikodev-btn-primary">
                    Voir les services
                </a>

                <a href="#contact" class="rikodev-btn rikodev-btn-secondary">
                    Demander un devis
                </a>
            </div>

        </div>

    </section>

    <?php
    return ob_get_clean();
}

add_shortcode('rikodev_hero', 'rikodev_hero_section');