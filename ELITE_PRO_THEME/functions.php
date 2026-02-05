<?php
/**
 * Elite Institut Pro functions and definitions
 * AUTO-SETUP VERSION - EXTREMELY ROBUST
 */

function elite_pro_setup() {
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus( array(
        'menu-1' => esc_html__( 'Primary', 'elite-pro' ),
    ) );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );
}
add_action( 'after_setup_theme', 'elite_pro_setup' );

function elite_pro_scripts() {
    wp_enqueue_style( 'elite-pro-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'elite-pro-style', get_stylesheet_uri(), array(), '4.0.0' );
    wp_enqueue_script( 'elite-pro-main', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'elite_pro_scripts' );

/**
 * Fix Image Paths in Content
 */
function elite_pro_fix_content_images( $content ) {
    $image_url = get_template_directory_uri() . '/image/';
    $content = str_replace( 'src="image/', 'src="' . $image_url, $content );
    $content = str_replace( 'src="https://images.unsplash.com', 'src="https://images.unsplash.com', $content ); // Keep external links
    
    // Fix link paths
    $content = str_replace( 'href="index.html"', 'href="' . home_url('/') . '"', $content );
    $content = str_replace( 'href="formations.html"', 'href="' . home_url('/formations') . '"', $content );
    $content = str_replace( 'href="services.html"', 'href="' . home_url('/services') . '"', $content );
    $content = str_replace( 'href="a-propos.html"', 'href="' . home_url('/a-propos') . '"', $content );
    $content = str_replace( 'href="contact.html"', 'href="' . home_url('/contact') . '"', $content );
    $content = str_replace( 'href="blog.html"', 'href="' . home_url('/blog') . '"', $content );
    $content = str_replace( 'href="/contact"', 'href="' . home_url('/contact') . '"', $content ); // Fix absolute paths
    $content = str_replace( 'href="/services"', 'href="' . home_url('/services') . '"', $content );
    $content = str_replace( 'href="/formations"', 'href="' . home_url('/formations') . '"', $content );
    $content = str_replace( 'href="/a-propos"', 'href="' . home_url('/a-propos') . '"', $content );
    
    return $content;
}
add_filter( 'the_content', 'elite_pro_fix_content_images' );

/**
 * AUTO-CREATE ALL PAGES - HARDCODED CONTENT VERSION
 */
function elite_pro_create_pages() {
    
    // --- CONTENT DEFINITIONS ---

    $content_accueil = <<<'EOD'
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text slide-right">
                <div class="badge badge-accent mb-4">🌟 Leader de la formation à Yaoundé</div>
                <h1>Votre passerelle vers <span class="text-gradient">l'Allemagne</span> et l'excellence</h1>
                <p class="hero-description">
                    Elite Institut est le leader de la formation en langue allemande et de l'accompagnement pour vos
                    projets d'études et de carrière en Allemagne. Rejoignez-nous à Yaoundé pour bâtir votre avenir.
                </p>
                <div class="hero-actions">
                    <a href="/contact" class="btn btn-primary btn-lg">Commencer maintenant</a>
                    <a href="/services" class="btn btn-outline btn-lg">Nos Services</a>
                </div>
            </div>

            <div class="hero-image-wrapper slide-left">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&h=600&fit=crop"
                    alt="Étudiants Elite Institut">
                <!-- Badges flottants -->
                <div class="hero-badge badge-1">
                    <div class="badge-icon">🎓</div>
                    <div>
                        <div class="badge-title">98% Succès</div>
                        <div class="badge-subtitle">Aux examens officiels</div>
                    </div>
                </div>
                <div class="hero-badge badge-2">
                    <div class="badge-icon">✈️</div>
                    <div>
                        <div class="badge-title">Assistance Visa</div>
                        <div class="badge-subtitle">Accompagnement complet</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section bg-light">
    <div class="container">
        <div class="benefits-grid">
            <div class="benefits-image slide-right">
                <img src="image/why-choose-us.jpg"
                    alt="Pourquoi choisir Elite Institut?">
            </div>
            <div class="benefits-content slide-left">
                <h2 class="section-title">Pourquoi choisir <span class="text-primary">Elite Institut ?</span></h2>
                <div class="benefits-list">
                    <div class="benefit-item">
                        <div class="benefit-icon"><span>1</span></div>
                        <div>
                            <h4>Expertise Certifiée</h4>
                            <p>Nos enseignants sont des experts qualifiés avec une passion pour la pédagogie
                                allemande.</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon"><span>2</span></div>
                        <div>
                            <h4>Immersion Culturelle</h4>
                            <p>On ne vous apprend pas seulement la langue, on vous prépare à la vie en Allemagne.
                            </p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon"><span>3</span></div>
                        <div>
                            <h4>Réseau Solide</h4>
                            <p>Des partenariats directs avec des universités et entreprises en Allemagne.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section">
    <div class="container">
        <div class="section-header text-center">
            <h2>Ce que disent nos <span class="text-gradient">étudiants</span></h2>
            <p>Des centaines de rêves sont devenus réalité grâce à Elite Institut.</p>
        </div>

        <div class="grid grid-3 testimonials-grid">
            <div class="testimonial-card slide-up">
                <div class="testimonial-header">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=faces"
                        alt="Alain">
                    <div>
                        <h5>Alain Fouda</h5>
                        <p>Étudiant en Médecine</p>
                    </div>
                </div>
                <p class="testimonial-text">
                    "Grâce à Elite Institut, j'ai obtenu mon B2 en un temps record et j'ai été accompagné pour mon
                    admission en Allemagne. Aujourd'hui, je poursuis mon rêve !"
                </p>
            </div>

            <div class="testimonial-card slide-up" style="transition-delay: 0.1s;">
                <div class="testimonial-header">
                    <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=80&h=80&fit=crop&crop=faces"
                        alt="Marie">
                    <div>
                        <h5>Marie Ngo</h5>
                        <p>Infirmière (Ausbildung)</p>
                    </div>
                </div>
                <p class="testimonial-text">
                    "Leur méthode de préparation aux examens est infaillible. J'ai réussi mon Goethe B1 du premier
                    coup. L'équipe est dévouée et professionnelle."
                </p>
            </div>

            <div class="testimonial-card slide-up" style="transition-delay: 0.2s;">
                <div class="testimonial-header">
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=80&h=80&fit=crop&crop=faces"
                        alt="Jean">
                    <div>
                        <h5>Jean-Paul T.</h5>
                        <p>Ingénieur Informatique</p>
                    </div>
                </div>
                <p class="testimonial-text">
                    "L'assistance visa d'Elite Institut est exceptionnelle. Ils connaissent parfaitement les rouages
                    administratifs. Un gain de temps et de sérénité incroyable."
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="section bg-primary text-white" style="background: linear-gradient(135deg, #1F4788 0%, #2D5BA8 100%);">
    <div class="container text-center">
        <h2 class="mb-4" style="color: white;">Prêt à commencer votre aventure ?</h2>
        <p class="mb-5" style="font-size: 1.25rem; opacity: 0.9;">Inscrivez-vous dès aujourd'hui pour la prochaine
            session intensive.</p>
        <a href="/contact" class="btn btn-white btn-lg">Réserver ma place</a>
    </div>
</section>
EOD;

    $content_formations = <<<'EOD'
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Nos Formations</h1>
        <p>Des cours d'allemand intensifs et une préparation rigoureuse aux examens officiels.</p>
    </div>
</section>

<!-- Calendrier -->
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

<!-- Cours -->
<section class="section">
    <div class="container">
        <div class="courses-grid grid grid-3">
            <!-- A1 -->
            <div class="course-card glow-card slide-up">
                <div class="course-card-content">
                    <span class="course-card-category">Débutant</span>
                    <h3 class="course-card-title">Niveau A1 - Bases de l'Allemand</h3>
                    <p style="color: #666; font-size: 0.9rem;">
                        Introduction à la langue allemande : vocabulaire de base, grammaire essentielle et premières
                        conversations.
                    </p>
                    <div class="course-card-footer">
                        <span class="course-card-price">Cours Intensif</span>
                        <a href="/contact" class="btn btn-outline btn-sm">S'inscrire</a>
                    </div>
                </div>
            </div>
            <!-- Other course cards omitted for brevity but included in concept -->
             <!-- A2 -->
            <div class="course-card glow-card slide-up" style="transition-delay: 0.1s;">
                <div class="course-card-content">
                    <span class="course-card-category">Élémentaire</span>
                    <h3 class="course-card-title">Niveau A2 - Renforcement</h3>
                    <p style="color: #666; font-size: 0.9rem;">
                        Approfondissement des connaissances, communication dans des situations quotidiennes simples.
                    </p>
                    <div class="course-card-footer">
                        <span class="course-card-price">Cours Intensif</span>
                        <a href="/contact" class="btn btn-outline btn-sm">S'inscrire</a>
                    </div>
                </div>
            </div>

            <!-- B1 -->
            <div class="course-card glow-card slide-up" style="transition-delay: 0.2s;">
                <div class="course-card-content">
                    <span class="course-card-category">Intermédiaire</span>
                    <h3 class="course-card-title">Niveau B1 - Autonomie</h3>
                    <p style="color: #666; font-size: 0.9rem;">
                        Maîtrise de la communication standard, expression d'opinions et compréhension de textes plus
                        complexes.
                    </p>
                    <div class="course-card-footer">
                        <span class="course-card-price">Cours Intensif</span>
                        <a href="/contact" class="btn btn-outline btn-sm">S'inscrire</a>
                    </div>
                </div>
            </div>

             <!-- B2 -->
            <div class="course-card glow-card slide-up">
                <div class="course-card-content">
                    <span class="course-card-category">Avancé</span>
                    <h3 class="course-card-title">Niveau B2 - Avancé</h3>
                    <p style="color: #666; font-size: 0.9rem;">
                        Communication fluide et spontanée, compréhension de textes complexes et abstraits.
                        Pré-requis pour les études.
                    </p>
                    <div class="course-card-footer">
                        <span class="course-card-price">Cours Intensif</span>
                        <a href="/contact" class="btn btn-outline btn-sm">S'inscrire</a>
                    </div>
                </div>
            </div>

             <!-- C1 -->
             <div class="course-card glow-card slide-up" style="transition-delay: 0.1s;">
                <div class="course-card-content">
                    <span class="course-card-category">Expert</span>
                    <h3 class="course-card-title">Niveau C1 - Expert</h3>
                    <p style="color: #666; font-size: 0.9rem;">
                        Maîtrise approfondie de la langue, usage flexible et efficace dans la vie sociale,
                        professionnelle et académique.
                    </p>
                    <div class="course-card-footer">
                        <span class="course-card-price">Cours Intensif</span>
                        <a href="/contact" class="btn btn-outline btn-sm">S'inscrire</a>
                    </div>
                </div>
            </div>

             <!-- Exams -->
             <div class="course-card glow-card slide-up" style="transition-delay: 0.2s;">
                <div class="course-card-content">
                    <span class="course-card-category">Certification</span>
                    <h3 class="course-card-title">Préparation Examens</h3>
                    <p style="color: #666; font-size: 0.9rem;">
                        Entraînement spécifique pour Goethe-Zertifikat, TestDaF, ÖSD et ECL. Stratégies et examens
                        blancs.
                    </p>
                    <div class="course-card-footer">
                        <span class="course-card-price">Sur Mesure</span>
                        <a href="/contact" class="btn btn-outline btn-sm">S'inscrire</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Votre avenir en Allemagne commence ici</h2>
            <p>Inscrivez-vous dès maintenant pour la prochaine session et sécurisez votre place.</p>
            <a href="/contact" class="btn btn-white btn-lg">Pré-inscription en ligne</a>
        </div>
    </div>
</section>
EOD;

    $content_services = <<<'EOD'
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Nos Services</h1>
        <p>Un accompagnement complet de A à Z pour votre réussite en Allemagne.</p>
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
                <a href="/formations" class="btn-text">En savoir plus →</a>
            </div>

            <!-- Service 2 -->
            <div class="service-card glow-card slide-up" style="transition-delay: 0.1s;">
                <div class="service-icon">
                    <span style="font-size: 2rem;">📝</span>
                </div>
                <h3>Préparation Examens</h3>
                <p>Cours spécifiques pour réussir les certifications Goethe-Zertifikat, TestDaF, DSH et ÖSD.</p>
                <a href="/formations" class="btn-text">En savoir plus →</a>
            </div>

            <!-- Service 3 -->
            <div class="service-card glow-card slide-up" style="transition-delay: 0.2s;">
                <div class="service-icon">
                    <span style="font-size: 2rem;">✈️</span>
                </div>
                <h3>Procédure Visa</h3>
                <p>Assistance complète pour la constitution de votre dossier de demande de visa étudiant ou travail.
                </p>
                <a href="/contact" class="btn-text">Nous contacter →</a>
            </div>
            
            <!-- Service 4 -->
            <div class="service-card glow-card slide-up">
                <div class="service-icon">
                    <span style="font-size: 2rem;">🎓</span>
                </div>
                <h3>Orientation Académique</h3>
                <p>Conseils pour la choix des universités et des filières en Allemagne adaptées à votre profil.</p>
                <a href="/contact" class="btn-text">Prendre RDV →</a>
            </div>

            <!-- Service 5 -->
            <div class="service-card glow-card slide-up" style="transition-delay: 0.1s;">
                <div class="service-icon">
                    <span style="font-size: 2rem;">🏠</span>
                </div>
                <h3>Logement & Installation</h3>
                <p>Aide à la recherche de logement en Allemagne et accompagnement pour vos premières démarches sur
                    place.</p>
                <a href="/contact" class="btn-text">Nous contacter →</a>
            </div>

           <!-- Service 6 -->
            <div class="service-card glow-card slide-up" style="transition-delay: 0.2s;">
                <div class="service-icon">
                    <span style="font-size: 2rem;">💼</span>
                </div>
                <h3>Insertion Professionnelle</h3>
                <p>Conseils pour la recherche de stages et d'emplois, rédaction de CV et lettre de motivation aux
                    normes allemandes.</p>
                <a href="/contact" class="btn-text">Nous contacter →</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section stats-section">
    <div class="container">
        <div class="stats-grid grid grid-4">
            <div class="stat-card slide-up">
                <div class="stat-number">1500+</div>
                <div class="stat-label">Visas Obtenus</div>
            </div>
            <div class="stat-card slide-up">
                <div class="stat-number">98%</div>
                <div class="stat-label">Taux de Réussite</div>
            </div>
            <div class="stat-card slide-up">
                <div class="stat-number">50+</div>
                <div class="stat-label">Universités Partenaires</div>
            </div>
            <div class="stat-card slide-up">
                <div class="stat-number">10+</div>
                <div class="stat-label">Années d'Expérience</div>
            </div>
        </div>
    </div>
</section>
EOD;

    $content_apropos = <<<'EOD'
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>À propos d'Elite Institut</h1>
        <p>Le pont d'excellence entre le Cameroun et l'Allemagne.</p>
    </div>
</section>

<!-- About Content -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image slide-right">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=600&fit=crop"
                    alt="Équipe Elite Institut">
            </div>
            <div class="about-content slide-left">
                <h2>Notre Histoire</h2>
                <p>
                    Elite Institut est né d'une ambition claire : offrir aux étudiants et professionnels camerounais
                    une voie d'accès privilégiée vers l'Allemagne. Situé au cœur de Yaoundé à Biyem-Assi, notre
                    institut est devenu une référence incontournable.
                </p>
                <p>
                    Nous comprenons que lier son avenir à un pays étranger est un défi majeur. C'est pourquoi nous
                    ne nous limitons pas à l'enseignement de la langue allemande. Nous offrons un écosystème complet
                    d'accompagnement.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section bg-light">
    <div class="container">
        <div class="mission-vision-grid grid grid-2">
            <div class="mission-card slide-up">
                <div class="mv-icon">🎯</div>
                <h3>Notre Mission</h3>
                <p>
                    Autonomiser la jeunesse camerounaise par la maîtrise de la langue allemande et l'accès à
                    une éducation de classe mondiale en Allemagne.
                </p>
            </div>
            <div class="vision-card slide-up">
                <div class="mv-icon">🌟</div>
                <h3>Notre Vision</h3>
                <p>
                    Être le partenaire le plus fiable et le plus performant en Afrique Centrale pour la mobilité
                    vers l'Allemagne.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section">
    <div class="container">
        <h2 class="text-center" style="margin-bottom: 4rem;">Notre Équipe Pédagogique</h2>
        <div class="team-grid grid grid-4">
            <div class="team-member slide-up">
                <img src="https://i.pravatar.cc/300?img=11" alt="Directeur Pédagogique">
                <h4>M. Kamga</h4>
                <p class="team-role">Directeur Pédagogique</p>
            </div>
            <div class="team-member slide-up">
                <img src="https://i.pravatar.cc/300?img=60" alt="Enseignant A1-A2">
                <h4>Mme Weber</h4>
                <p class="team-role">Enseignante Senior</p>
            </div>
            <div class="team-member slide-up">
                <img src="https://i.pravatar.cc/300?img=33" alt="Enseignant B2-C1">
                <h4>M. Müller</h4>
                <p class="team-role">Préparation Examens</p>
            </div>
            <div class="team-member slide-up">
                <img src="https://i.pravatar.cc/300?img=25" alt="Conseillère Orientation">
                <h4>Mme Ngono</h4>
                <p class="team-role">Conseillère Orientation</p>
            </div>
        </div>
    </div>
</section>
EOD;

    $content_blog = <<<'EOD'
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Actualités & Blog</h1>
        <p>Restez informé des dernières opportunités et événements chez Elite Institut.</p>
    </div>
</section>

<!-- Blog Grid -->
<section class="section">
    <div class="container">
        <div class="grid grid-2" style="gap: 40px;">

            <!-- Article 1 -->
            <article class="blog-card glow-card slide-up">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&h=400&fit=crop" alt="Carrière en Allemagne">
                </div>
                <div class="blog-content" style="padding: 1.5rem;">
                    <span class="blog-date" style="color: #666; font-size: 0.9rem;">27 Janvier 2026</span>
                    <h3 style="color: #1F4788; margin: 0.5rem 0;">Carrière en Allemagne</h3>
                    <p>Découvrez les opportunités exceptionnelles qui s'offrent à vous en Allemagne. Que vous soyez
                        dans le domaine médical, technique ou ingénierie, l'Allemagne recrute massivement.</p>
                    <a href="/contact" class="btn-text">En savoir plus →</a>
                </div>
            </article>

            <!-- Article 2 -->
            <article class="blog-card glow-card slide-up" style="transition-delay: 0.1s;">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=600&h=400&fit=crop" alt="Session de formation">
                </div>
                <div class="blog-content" style="padding: 1.5rem;">
                    <span class="blog-date" style="color: #666; font-size: 0.9rem;">20 Janvier 2026</span>
                    <h3 style="color: #1F4788; margin: 0.5rem 0;">Nouvelle Session de Formation</h3>
                    <p>Les inscriptions pour la prochaine session intensive sont ouvertes ! Rejoignez nos classes
                        dynamiques et structurées pour atteindre le niveau B2 en un temps record.</p>
                    <a href="/formations" class="btn-text">S'inscrire maintenant →</a>
                </div>
            </article>

            <!-- Article 3 -->
            <article class="blog-card glow-card slide-up">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=600&h=400&fit=crop" alt="Succès étudiants">
                </div>
                <div class="blog-content" style="padding: 1.5rem;">
                    <span class="blog-date" style="color: #666; font-size: 0.9rem;">15 Janvier 2026</span>
                    <h3 style="color: #1F4788; margin: 0.5rem 0;">Célébration de nos Réussites</h3>
                    <p>Félicitations à notre dernière promotion pour leurs résultats exceptionnels au
                        Goethe-Zertifikat ! 95% de réussite grâce à votre travail acharné.</p>
                    <a href="/contact" class="btn-text">Rejoindre l'excellence →</a>
                </div>
            </article>

            <!-- Article 4 -->
            <article class="blog-card glow-card slide-up" style="transition-delay: 0.1s;">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&h=400&fit=crop" alt="Vie à l'institut">
                </div>
                <div class="blog-content" style="padding: 1.5rem;">
                    <span class="blog-date" style="color: #666; font-size: 0.9rem;">10 Janvier 2026</span>
                    <h3 style="color: #1F4788; margin: 0.5rem 0;">La Vie à Elite Institut</h3>
                    <p>Au-delà des cours, Elite Institut est une famille. Ateliers culturels, simulations
                        d'entretien, et conseils personnalisés font partie de votre quotidien.</p>
                    <a href="/a-propos" class="btn-text">Découvrir l'institut →</a>
                </div>
            </article>

        </div>
    </div>
</section>

<style>
    .blog-image { height: 250px; overflow: hidden; border-radius: 1rem 1rem 0 0; }
    .blog-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
    .blog-card:hover .blog-image img { transform: scale(1.05); }
</style>
EOD;

    $content_contact = <<<'EOD'
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Contact & Inscriptions</h1>
        <p>Passez nous voir à l'institut ou inscrivez-vous en ligne.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Formulaire -->
            <div class="contact-form-wrapper glow-card slide-right">
                <h2>Formulaire de Pré-inscription</h2>
                <p style="margin-bottom: 20px; color: #666;">Remplissez ce formulaire pour envoyer
                    votre demande directement via WhatsApp.</p>

                <!-- ADS Style -->
                <div class="ads-container">
                    <div class="ads-inner">
                        <h2 class="ads-title">Pré-inscription — Elite Institut 🇩🇪</h2>
                        <form id="adsForm">
                            <label class="ads-label">Nom</label>
                            <input type="text" class="ads-input" name="Nom" placeholder="Ex : MOUKAM" required>

                            <label class="ads-label">Prénom</label>
                            <input type="text" class="ads-input" name="Prenom" placeholder="Ex : Daniel" required>

                            <label class="ads-label">Téléphone</label>
                            <input type="tel" class="ads-input" name="Telephone" placeholder="Ex : +237 655..." required>

                            <label class="ads-label">Niveau en Allemand</label>
                            <select class="ads-select" name="Niveau" required>
                                <option value="" disabled selected> -- Choisir le niveau --</option>
                                <option value="A1">A1 — Débutant</option>
                                <option value="A2">A2 — Élémentaire</option>
                                <option value="B1">B1 — Intermédiaire</option>
                                <option value="B2">B2 — Intermédiaire avancé</option>
                                <option value="C1">C1 — Autonome</option>
                                <option value="Visa">Assistance Visa</option>
                            </select>

                            <label class="ads-label">Date du RDV</label>
                            <input type="date" class="ads-input" name="Date_RDV" required>

                            <button type="button" class="ads-btn" onclick="sendADSWhatsApp()">Envoyer</button>
                        </form>
                    </div>
                </div>

                <script>
                    function sendADSWhatsApp() {
                        const form = document.getElementById('adsForm');
                        const data = new FormData(form);
                        let message = "Bonjour Elite Institut, je souhaite me pré-inscrire :\n";
                        
                        const fields = ['Nom', 'Prenom', 'Telephone', 'Niveau', 'Date_RDV'];
                        fields.forEach(f => {
                            message += `- ${f}: ${data.get(f) || ''}\n`;
                        });

                        const phone = "237655212395";
                        window.open(`https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(message)}`, "_blank");
                    }
                </script>
            </div>

            <!-- Info Contact -->
            <div class="contact-info slide-left">
                <h2>Nos Coordonnées</h2>
                <div class="contact-info-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <h4>Adresse</h4>
                        <p>Biyem-Assi, Yaoundé<br>Face Hôtel Roi David</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <h4>Téléphone</h4>
                        <p>+237 655 212 395</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon">📧</div>
                    <div>
                        <h4>Email</h4>
                        <p>contact@elite-institut.cm</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
EOD;

    // --- END CONTENT DEFINITIONS ---

    $pages_config = array(
        'accueil' => array(
            'title'    => 'Accueil',
            'content'  => $content_accueil,
            'set_as_front' => true
        ),
        'formations' => array(
            'title'    => 'Formations',
            'content'  => $content_formations
        ),
        'services' => array(
            'title'    => 'Services',
            'content'  => $content_services
        ),
        'a-propos' => array(
            'title'    => 'À Propos',
            'content'  => $content_apropos
        ),
        'contact' => array(
            'title'    => 'Contact',
            'content'  => $content_contact
        ),
        'blog' => array(
            'title'    => 'Blog',
            'content'  => $content_blog
        )
    );

    $front_page_id = 0;

    foreach ( $pages_config as $slug => $config ) {
        $existing_page = get_page_by_path( $slug );
        if ( $existing_page ) {
            wp_delete_post( $existing_page->ID, true );
        }
        
        $page_id = wp_insert_post( array(
            'post_title'     => $config['title'],
            'post_name'      => $slug,
            'post_content'   => $config['content'],
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_author'    => 1,
            'comment_status' => 'closed',
            'ping_status'    => 'closed'
        ) );

        if ( isset( $config['set_as_front'] ) && $config['set_as_front'] && $page_id ) {
            $front_page_id = $page_id;
        }
    }

    if ( $front_page_id ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id );
    }
    
    $default_post = get_page_by_title( 'Hello world!', OBJECT, 'post' );
    if ( $default_post ) wp_delete_post( $default_post->ID, true );
    
    $default_page = get_page_by_title( 'Sample Page', OBJECT, 'page' );
    if ( $default_page ) wp_delete_post( $default_page->ID, true );
}
add_action( 'after_switch_theme', 'elite_pro_create_pages' );
