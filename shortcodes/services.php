<?php

function rikodev_services_section() {

    ob_start(); ?>

    <section class="rikodev-services" id="services">

        <div class="rikodev-container">

            <!-- 🔥 TITLE -->
            <h2 class="rikodev-services-title">
                Mes services
            </h2>

            <!-- 💡 TEXTO -->
            <p class="rikodev-services-text">
                Des solutions digitales modernes pour développer votre activité et attirer plus de clients.
            </p>

            <!-- 🧩 GRID -->
            <div class="rikodev-services-grid">

                <!-- 💻 SERVICE 1 -->
                <div class="rikodev-service-card">
                    <h3>Création de site WordPress</h3>
                    <p>Sites modernes, rapides et optimisés pour le référencement.</p>
                </div>

                <!-- 🛒 SERVICE 2 -->
                <div class="rikodev-service-card">
                    <h3>Boutiques WooCommerce</h3>
                    <p>Vendez vos produits en ligne avec une boutique performante.</p>
                </div>

                <!-- ⚙️ SERVICE 3 -->
                <div class="rikodev-service-card">
                    <h3>Développement sur mesure</h3>
                    <p>Fonctionnalités personnalisées adaptées à vos besoins.</p>
                </div>

                <!-- 🚀 SERVICE 4 -->
                <div class="rikodev-service-card">
                    <h3>Optimisation & performance</h3>
                    <p>Amélioration de la vitesse et de l’expérience utilisateur.</p>
                </div>

            </div>

        </div>

    </section>

    <?php
    return ob_get_clean();
}

add_shortcode('rikodev_services', 'rikodev_services_section');