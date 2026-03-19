<?php

function rikodev_projects_section() {

    ob_start(); ?>

    <section class="rikodev-projects" id="projets">

        <div class="rikodev-container">

            <!-- 🔥 TITLE -->
            <h2 class="rikodev-projects-title">
                Projets récents
            </h2>

            <!-- 💡 TEXTO -->
            <p class="rikodev-projects-text">
                Découvrez quelques projets récents réalisés pour mes clients.
            </p>

            <!-- 🧩 GRID -->
            <div class="rikodev-projects-grid">

                <!-- 📦 PROJET 1 -->
                <div class="rikodev-project-card">
                    <div class="rikodev-project-image"></div>
                    <h3>Site vitrine moderne</h3>
                    <p>Création d’un site professionnel optimisé pour la conversion.</p>
                </div>

                <!-- 📦 PROJET 2 -->
                <div class="rikodev-project-card">
                    <div class="rikodev-project-image"></div>
                    <h3>Boutique WooCommerce</h3>
                    <p>Développement d’une boutique en ligne performante.</p>
                </div>

                <!-- 📦 PROJET 3 -->
                <div class="rikodev-project-card">
                    <div class="rikodev-project-image"></div>
                    <h3>Landing page</h3>
                    <p>Page optimisée pour générer des leads et conversions.</p>
                </div>

            </div>

        </div>

    </section>

    <?php
    return ob_get_clean();
}

add_shortcode('rikodev_projects', 'rikodev_projects_section');