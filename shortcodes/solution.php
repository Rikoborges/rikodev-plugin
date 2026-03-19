<?php

function rikodev_solution_section() {

    ob_start(); ?>

    <section class="rikodev-solution">

        <div class="rikodev-container">

            <!-- 🔥 TITLE -->
            <h2 class="rikodev-solution-title">
                Une solution simple pour développer votre activité
            </h2>

            <!-- 💡 TEXTO -->
            <p class="rikodev-solution-text">
                Je crée des sites modernes, rapides et optimisés pour transformer vos visiteurs en clients.
                Une présence digitale professionnelle qui travaille pour vous 24h/24.
            </p>

            <!-- 🚀 BENEFITS -->
            <div class="rikodev-solution-grid">

                <div class="rikodev-solution-item">
                    ⚡ Site rapide et performant
                </div>

                <div class="rikodev-solution-item">
                    🎯 Optimisé pour la conversion
                </div>

                <div class="rikodev-solution-item">
                    📱 100% responsive (mobile & tablette)
                </div>

                <div class="rikodev-solution-item">
                    🔧 Développement sur mesure
                </div>

            </div>

            <!-- 🔘 CTA -->
            <div class="rikodev-solution-cta">
                <a href="#contact" class="rikodev-btn rikodev-btn-primary">
                    Démarrer mon projet
                </a>
            </div>

        </div>

    </section>

    <?php
    return ob_get_clean();
}

add_shortcode('rikodev_solution', 'rikodev_solution_section');