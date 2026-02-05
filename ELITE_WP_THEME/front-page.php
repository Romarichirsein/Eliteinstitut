<?php get_header(); ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text slide-right">
                    <h1>Votre passerelle vers <span class="text-gradient">l'Allemagne</span> et l'excellence</h1>
                    <p class="hero-description">
                        Elite Institut est le leader de la formation en langue allemande et de l'accompagnement pour vos
                        projets d'études et de carrière en Allemagne. Rejoignez-nous à Yaoundé pour bâtir votre avenir.
                    </p>
                    <div class="hero-actions">
                        <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-primary btn-lg btn-pulse">Commencer
                            maintenant</a>
                        <a href="<?php echo home_url('/services'); ?>" class="btn btn-white btn-lg">Nos Services</a>
                    </div>
                </div>
                <div class="hero-image slide-left">
                    <div class="hero-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&h=600&fit=crop"
                            alt="Étudiants Elite Institut">
                        <div class="hero-badge badge-1">
                            <span class="badge-icon">🇩🇪</span>
                            <div>
                                <div class="badge-title">Destination</div>
                                <div class="badge-subtitle">Allemagne</div>
                            </div>
                        </div>
                        <div class="hero-badge badge-2">
                            <span class="badge-icon">✨</span>
                            <div>
                                <div class="badge-title">Succès</div>
                                <div class="badge-subtitle">Garanti</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Calendar Section -->
    <section class="section calendar-section">
        <div class="container">
            <div class="section-header text-center">
                <h2>Prochaines Rentrées</h2>
                <p>Ne manquez pas le départ. Nos sessions de cours intensifs débutent bientôt.</p>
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
                        <ul style="margin-top: 10px; font-size: 0.9rem; color: var(--color-gray-600);">
                            <li>• Cours intensifs</li>
                            <li>• Préparation examens</li>
                        </ul>
                    </div>
                    <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-primary btn-sm mt-auto"
                        style="margin-top: 15px; width: 100%;">Réserver ma place</a>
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
                        <ul style="margin-top: 10px; font-size: 0.9rem; color: var(--color-gray-600);">
                            <li>• Cours du soir</li>
                            <li>• Cours intensifs</li>
                        </ul>
                    </div>
                    <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-primary btn-sm mt-auto"
                        style="margin-top: 15px; width: 100%;">Réserver ma place</a>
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
                        <ul style="margin-top: 10px; font-size: 0.9rem; color: var(--color-gray-600);">
                            <li>• Préparation TestDaF</li>
                            <li>• Préparation Goethe</li>
                        </ul>
                    </div>
                    <a href="<?php echo home_url('/contact'); ?>#pre-inscription" class="btn btn-primary btn-sm mt-auto"
                        style="margin-top: 15px; width: 100%;">Réserver ma place</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="section bg-light">
        <div class="container">
            <div class="benefits-grid">
                <div class="benefits-content slide-right">
                    <h2>Pourquoi choisir Elite Institut ?</h2>
                    <p class="mb-4">
                        Situé à Yaoundé, Biyem-Assi, nous sommes le pont entre le Cameroun et l'Allemagne.
                    </p>
                    <div class="benefits-list">
                        <div class="benefit-item">
                            <div class="benefit-icon">🇩🇪</div>
                            <div>
                                <h4>Expertise Allemande</h4>
                                <p>Spécialistes de la langue et de la culture allemande.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">🎓</div>
                            <div>
                                <h4>Accompagnement Complet</h4>
                                <p>De l'apprentissage de la langue jusqu'au visa et au logement.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">🏆</div>
                            <div>
                                <h4>Résultats Prouvés</h4>
                                <p>Taux de réussite élevé aux examens Goethe, ECL, ÖSD et TestDaF.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="benefits-image slide-left">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600&h=600&fit=crop"
                        alt="Salle de classe Elite Institut">
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Preview -->
    <section class="section">
        <div class="container">
            <h2 class="text-center" style="margin-bottom: var(--spacing-xl);">Nos Programmes Phares</h2>
            <div class="grid grid-3">
                <div class="course-card glow-card slide-up">
                    <div class="course-card-content">
                        <span class="course-card-category">Langue</span>
                        <h3 class="course-card-title">Cours d'Allemand Intensif</h3>
                        <p style="color: var(--color-gray-600); margin-bottom: 15px;">
                            Niveaux A1 à C1. Maîtrisez la langue rapidement avec nos méthodes immersives.
                        </p>
                        <a href="<?php echo home_url('/formations'); ?>" class="btn btn-outline btn-sm">Détails</a>
                    </div>
                </div>
                <div class="course-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="course-card-content">
                        <span class="course-card-category">Examen</span>
                        <h3 class="course-card-title">Préparation Certifications</h3>
                        <p style="color: var(--color-gray-600); margin-bottom: 15px;">
                            Entraînement intensif pour Goethe, TestDaF, et ÖSD.
                        </p>
                        <a href="<?php echo home_url('/formations'); ?>" class="btn btn-outline btn-sm">Détails</a>
                    </div>
                </div>
                <div class="course-card glow-card slide-up" style="transition-delay: 0.2s;">
                    <div class="course-card-content">
                        <span class="course-card-category">Voyage</span>
                        <h3 class="course-card-title">Procédure Visa & Logement</h3>
                        <p style="color: var(--color-gray-600); margin-bottom: 15px;">
                            Assistance complète pour vos démarches administratives vers l'Allemagne.
                        </p>
                        <a href="<?php echo home_url('/services'); ?>" class="btn btn-outline btn-sm">Détails</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section bg-light">
        <div class="container">
            <h2 class="text-center" style="margin-bottom: var(--spacing-xl);">Témoignages de nos étudiants</h2>

            <div class="testimonials-grid grid grid-3">
                <div class="testimonial-card slide-up">
                    <div class="testimonial-header">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=faces"
                            alt="Alain">
                        <div>
                            <h5>Alain T.</h5>
                            <p>Étudiant en Allemagne</p>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        "Grâce à Elite Institut, j'ai obtenu mon visa pour l'Allemagne en un temps record. La formation
                        A1-B2 était intense mais très efficace."
                    </p>
                </div>

                <div class="testimonial-card slide-up" style="transition-delay: 0.1s;">
                    <div class="testimonial-header">
                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=80&h=80&fit=crop&crop=faces"
                            alt="Sarah">
                        <div>
                            <h5>Sarah M.</h5>
                            <p>Infirmière en Allemagne</p>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        "L'accompagnement pour la procédure d'équivalence et du visa de travail a été impeccable. Je
                        recommande vivement!"
                    </p>
                </div>

                <div class="testimonial-card slide-up" style="transition-delay: 0.2s;">
                    <div class="testimonial-header">
                        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=80&h=80&fit=crop&crop=faces"
                            alt="Marc">
                        <div>
                            <h5>Marc D.</h5>
                            <p>Admis à l'université</p>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        "La préparation au TestDaF m'a permis d'avoir le score nécessaire pour mon admission. Merci à
                        toute l'équipe."
                    </p>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
