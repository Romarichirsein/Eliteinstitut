<?php
/*
Template Name: Services
*/
get_header(); ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Nos Services</h1>
            <p>Un accompagnement complet de A à Z pour votre réussite en Allemagne.</p>
        </div>
    </section>

    <!-- Calendar Section -->
    <section class="section calendar-section" style="padding-bottom: 0;">
        <div class="container">
            <div class="section-header text-center">
                <h2>Démarrez votre projet</h2>
                <p>Consultez nos prochaines rentrées pour planifier votre parcours.</p>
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

    <!-- Services Grid -->
    <section class="section">
        <div class="container">
            <div class="services-grid grid grid-3">
                <!-- Service 1 -->
                <div class="service-card glow-card slide-up">
                    <div class="service-icon">
                        <span style="font-size: 2rem;">🇩🇪</span>
                    </div>
                    <h3>Formation Linguistique</h3>
                    <p>Apprentissage intensif de l'allemand du A1 au C1 avec des méthodes pédagogiques modernes et
                        efficaces.</p>
                    <a href="<?php echo home_url('/formations'); ?>" class="btn-text">En savoir plus →</a>
                </div>

                <!-- Service 2 -->
                <div class="service-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="service-icon">
                        <span style="font-size: 2rem;">📝</span>
                    </div>
                    <h3>Préparation Examens</h3>
                    <p>Cours spécifiques pour réussir les certifications Goethe-Zertifikat, TestDaF, DSH et ÖSD.</p>
                    <a href="<?php echo home_url('/formations'); ?>" class="btn-text">En savoir plus →</a>
                </div>

                <!-- Service 3 -->
                <div class="service-card glow-card slide-up" style="transition-delay: 0.2s;">
                    <div class="service-icon">
                        <span style="font-size: 2rem;">✈️</span>
                    </div>
                    <h3>Procédure Visa</h3>
                    <p>Assistance complète pour la constitution de votre dossier de demande de visa étudiant ou travail.
                    </p>
                    <a href="<?php echo home_url('/contact'); ?>" class="btn-text">Nous contacter →</a>
                </div>

                <!-- Service 4 -->
                <div class="service-card glow-card slide-up">
                    <div class="service-icon">
                        <span style="font-size: 2rem;">🎓</span>
                    </div>
                    <h3>Orientation Académique</h3>
                    <p>Conseils pour le choix des universités et des filières en Allemagne adaptées à votre profil.</p>
                    <a href="<?php echo home_url('/contact'); ?>" class="btn-text">Prendre RDV →</a>
                </div>

                <!-- Service 5 -->
                <div class="service-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="service-icon">
                        <span style="font-size: 2rem;">🏠</span>
                    </div>
                    <h3>Logement & Installation</h3>
                    <p>Aide à la recherche de logement en Allemagne et accompagnement pour vos premières démarches sur
                        place.</p>
                    <a href="<?php echo home_url('/contact'); ?>" class="btn-text">Nous contacter →</a>
                </div>

                <!-- Service 6 -->
                <div class="service-card glow-card slide-up" style="transition-delay: 0.2s;">
                    <div class="service-icon">
                        <span style="font-size: 2rem;">💼</span>
                    </div>
                    <h3>Insertion Professionnelle</h3>
                    <p>Conseils pour la recherche de stages et d'emplois, rédaction de CV et lettre de motivation aux
                        normes allemandes.</p>
                    <a href="<?php echo home_url('/contact'); ?>" class="btn-text">Nous contacter →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section stats-section">
        <div class="container">
            <div class="stats-grid grid grid-4">
                <div class="stat-card slide-up">
                    <div class="stat-number" data-count="1500" data-suffix="+">0+</div>
                    <div class="stat-label">Visas Obtenus</div>
                </div>
                <div class="stat-card slide-up">
                    <div class="stat-number" data-count="98" data-suffix="%">0%</div>
                    <div class="stat-label">Taux de Réussite</div>
                </div>
                <div class="stat-card slide-up">
                    <div class="stat-number" data-count="50" data-suffix="+">0+</div>
                    <div class="stat-label">Universités Partenaires</div>
                </div>
                <div class="stat-card slide-up">
                    <div class="stat-number" data-count="10" data-suffix="+">0+</div>
                    <div class="stat-label">Années d'Expérience</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Votre projet Allemagne clé en main</h2>
                <p>Confiez-nous votre avenir, nous vous guidons vers la réussite.</p>
                <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-white btn-lg">Commencer maintenant</a>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
