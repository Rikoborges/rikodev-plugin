<?php

function rikodev_problem_section() {

    ob_start(); ?>

    <section class="rikodev-problem">

        <div class="rikodev-container">

            <!-- 🔥 TITLE -->
            <h2 class="rikodev-problem-title">
                Combien de clients perdez-vous sans site web ?
            </h2>

            <!-- 💡 INTRO -->
            <p class="rikodev-problem-text">
                Aujourd’hui, la majorité des clients recherchent un service en ligne avant de prendre une décision.
                Sans présence digitale, vous perdez des opportunités chaque jour.
            </p>

            <!-- ❌ PROBLEMS -->
            <div class="rikodev-problem-grid">

                <div class="rikodev-problem-item">
                    ❌ Pas de site = perte de crédibilité
                </div>

                <div class="rikodev-problem-item">
                    ❌ Invisible sur Google
                </div>

                <div class="rikodev-problem-item">
                    ❌ Moins de clients et de ventes
                </div>

            </div>

            <!-- 📊 IMPACT -->
            <div class="rikodev-problem-highlight">
                Chaque jour sans site professionnel = des clients en moins
            </div>

        </div>

    </section>

    <?php
    return ob_get_clean();
}

add_shortcode('rikodev_problem', 'rikodev_problem_section');