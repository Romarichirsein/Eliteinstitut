<?php
/*
Template Name: Formations
*/
get_header(); ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Nos Formations</h1>
            <p>Des cours d'allemand intensifs et une préparation rigoureuse aux examens officiels.</p>
        </div>
    </section>

    <!-- Calendar Section -->
    <section class="section calendar-section" style="padding-bottom: 0;">
        <div class="container">
            <div class="section-header text-center">
                <h2>Calendrier des Rentrées</h2>
                <p>Prochaines sessions de cours intensifs à Yaoundé</p>
            </div>

            <div class="grid grid-3">
                <!-- Intake 1 -->
                <div class="calendar-card glow-card slide-up">
                    <div class="calendar-header">
                        <div class="calendar-date">
                            <span class="date-day">05</span>
                            <span class="date-month">Fév</span>
                        </div>
                        <span class="intake-status status-open">Inscriptions ouvertes</span>
                    </div>
                    <div class="intake-info">
                        <h4>Session Février 2026</h4>
                        <p>Niveaux A1, A2, B1</p>
                    </div>
                </div>

                <!-- Intake 2 -->
                <div class="calendar-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="calendar-header">
                        <div class="calendar-date">
                            <span class="date-day">02</span>
                            <span class="date-month">Mar</span>
                        </div>
                        <span class="intake-status status-open">Bientôt</span>
                    </div>
                    <div class="intake-info">
                        <h4>Session Mars 2026</h4>
                        <p>Tous niveaux (A1 - C1)</p>
                    </div>
                </div>

                <!-- Intake 3 -->
                <div class="calendar-card glow-card slide-up" style="transition-delay: 0.2s;">
                    <div class="calendar-header">
                        <div class="calendar-date">
                            <span class="date-day">06</span>
                            <span class="date-month">Avr</span>
                        </div>
                        <span class="intake-status status-open">Planifié</span>
                    </div>
                    <div class="intake-info">
                        <h4>Session Avril 2026</h4>
                        <p>Examens & Cours</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search and Filter -->
    <section class="section-sm">
        <div class="container">
            <div class="search-filter-bar">
                <div class="search-box-inline">
                    <input type="text" placeholder="Rechercher une formation..." class="search-input">
                    <button class="btn btn-primary">Rechercher</button>
                </div>
                <div class="filter-buttons">
                    <button class="filter-btn active">Tous</button>
                    <button class="filter-btn">Cours de Langue</button>
                    <button class="filter-btn">Examens</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Catalog -->
    <section class="section">
        <div class="container">
            <div class="courses-grid grid grid-3">
                <!-- Course A1 -->
                <div class="course-card glow-card slide-up">
                    <div class="course-card-content">
                        <span class="course-card-category">Débutant</span>
                        <h3 class="course-card-title">Niveau A1 - Bases de l'Allemand</h3>
                        <p style="color: var(--color-gray-600); font-size: var(--text-sm);">
                            Introduction à la langue allemande : vocabulaire de base, grammaire essentielle et premières
                            conversations.
                        </p>
                        <div class="course-card-footer">
                            <span class="course-card-price">Cours Intensif</span>
                            <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-outline btn-sm">S'inscrire</a>
                        </div>
                    </div>
                </div>

                <!-- Course A2 -->
                <div class="course-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="course-card-content">
                        <span class="course-card-category">Élémentaire</span>
                        <h3 class="course-card-title">Niveau A2 - Renforcement</h3>
                        <p style="color: var(--color-gray-600); font-size: var(--text-sm);">
                            Approfondissement des connaissances, communication dans des situations quotidiennes simples.
                        </p>
                        <div class="course-card-footer">
                            <span class="course-card-price">Cours Intensif</span>
                            <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-outline btn-sm">S'inscrire</a>
                        </div>
                    </div>
                </div>

                <!-- Course B1 -->
                <div class="course-card glow-card slide-up" style="transition-delay: 0.2s;">
                    <div class="course-card-content">
                        <span class="course-card-category">Intermédiaire</span>
                        <h3 class="course-card-title">Niveau B1 - Autonomie</h3>
                        <p style="color: var(--color-gray-600); font-size: var(--text-sm);">
                            Maîtrise de la communication standard, expression d'opinions et compréhension de textes plus
                            complexes.
                        </p>
                        <div class="course-card-footer">
                            <span class="course-card-price">Cours Intensif</span>
                            <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-outline btn-sm">S'inscrire</a>
                        </div>
                    </div>
                </div>

                <!-- Course B2 -->
                <div class="course-card glow-card slide-up">
                    <div class="course-card-content">
                        <span class="course-card-category">Avancé</span>
                        <h3 class="course-card-title">Niveau B2 - Avancé</h3>
                        <p style="color: var(--color-gray-600); font-size: var(--text-sm);">
                            Communication fluide et spontanée, compréhension de textes complexes et abstraits.
                            Pré-requis pour les études.
                        </p>
                        <div class="course-card-footer">
                            <span class="course-card-price">Cours Intensif</span>
                            <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-outline btn-sm">S'inscrire</a>
                        </div>
                    </div>
                </div>

                <!-- Course C1 -->
                <div class="course-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="course-card-content">
                        <span class="course-card-category">Expert</span>
                        <h3 class="course-card-title">Niveau C1 - Expert</h3>
                        <p style="color: var(--color-gray-600); font-size: var(--text-sm);">
                            Maîtrise approfondie de la langue, usage flexible et efficace dans la vie sociale,
                            professionnelle et académique.
                        </p>
                        <div class="course-card-footer">
                            <span class="course-card-price">Cours Intensif</span>
                            <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-outline btn-sm">S'inscrire</a>
                        </div>
                    </div>
                </div>

                <!-- Exam Prep -->
                <div class="course-card glow-card slide-up" style="transition-delay: 0.2s;">
                    <div class="course-card-content">
                        <span class="course-card-category">Certification</span>
                        <h3 class="course-card-title">Préparation Examens</h3>
                        <p style="color: var(--color-gray-600); font-size: var(--text-sm);">
                            Entraînement spécifique pour Goethe-Zertifikat, TestDaF, ÖSD et ECL. Stratégies et examens
                            blancs.
                        </p>
                        <div class="course-card-footer">
                            <span class="course-card-price">Sur Mesure</span>
                            <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-outline btn-sm">S'inscrire</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Votre avenir en Allemagne commence ici</h2>
                <p>Inscrivez-vous dès maintenant pour la prochaine session et sécurisez votre place.</p>
                <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-white btn-lg">Pré-inscription en ligne</a>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
