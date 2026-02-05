<?php
/*
Template Name: Blog
*/
get_header(); ?>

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
                        <img src="<?php echo get_template_directory_uri(); ?>/image/529407513_122102520272971479_8304350689423043097_n.jpg"
                            alt="Opportunité de carrière">
                    </div>
                    <div class="blog-content">
                        <span class="blog-date">27 Janvier 2026</span>
                        <h3>Carrière en Allemagne</h3>
                        <p>Découvrez les opportunités exceptionnelles qui s'offrent à vous en Allemagne. Que vous soyez
                            dans le domaine médical, technique ou ingénierie, l'Allemagne recrute massivement. Elite
                            Institut vous accompagne pour valider vos compétences linguistiques et réussir votre
                            intégration professionnelle.</p>
                        <a href="<?php echo home_url('/contact'); ?>" class="btn-text">En savoir plus →</a>
                    </div>
                </article>

                <!-- Article 2 -->
                <article class="blog-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/image/537200101_122110420670971479_1981050267467208593_n.jpg"
                            alt="Session de formation">
                    </div>
                    <div class="blog-content">
                        <span class="blog-date">20 Janvier 2026</span>
                        <h3>Nouvelle Session de Formation</h3>
                        <p>Les inscriptions pour la prochaine session intensive sont ouvertes ! Rejoignez nos classes
                            dynamiques et structurées pour atteindre le niveau B2 en un temps record. Nos enseignants
                            certifiés vous guident pas à pas vers la réussite aux examens officiels.</p>
                        <a href="<?php echo home_url('/formations'); ?>" class="btn-text">S'inscrire maintenant →</a>
                    </div>
                </article>

                <!-- Article 3 -->
                <article class="blog-card glow-card slide-up">
                    <div class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/image/599247173_122134104584971479_8735238011285506228_n.jpg" alt="Succès étudiants">
                    </div>
                    <div class="blog-content">
                        <span class="blog-date">15 Janvier 2026</span>
                        <h3>Célébration de nos Réussites</h3>
                        <p>Félicitations à notre dernière promotion pour leurs résultats exceptionnels au
                            Goethe-Zertifikat ! 95% de réussite grâce à votre travail acharné et notre méthodologie
                            éprouvée. Votre rêve allemand commence ici.</p>
                        <a href="<?php echo home_url('/contact'); ?>" class="btn-text">Rejoindre l'excellence →</a>
                    </div>
                </article>

                <!-- Article 4 -->
                <article class="blog-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/image/599509832_122134103240971479_3527732107393781347_n.jpg" alt="Vie à l'institut">
                    </div>
                    <div class="blog-content">
                        <span class="blog-date">10 Janvier 2026</span>
                        <h3>La Vie à Elite Institut</h3>
                        <p>Au-delà des cours, Elite Institut est une famille. Ateliers culturels, simulations
                            d'entretien, et conseils personnalisés font partie de votre quotidien pour vous préparer au
                            mieux à la vie en Allemagne.</p>
                        <a href="<?php echo home_url('/a-propos'); ?>" class="btn-text">Découvrir l'institut →</a>
                    </div>
                </article>
                <!-- Article 5 -->
                <article class="blog-card glow-card slide-up">
                    <div class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/image/600402534_122134104626971479_8760124553997394621_n.jpg" alt="Préparation Visa">
                    </div>
                    <div class="blog-content">
                        <span class="blog-date">05 Janvier 2026</span>
                        <h3>Assistance Visa Complète</h3>
                        <p>Ne laissez pas les démarches administratives freiner votre projet. Notre service d'assistance
                            visa vous guide dans la constitution de votre dossier, la prise de rendez-vous et la
                            préparation de l'entretien à l'ambassade.</p>
                        <a href="<?php echo home_url('/services'); ?>" class="btn-text">Nos services →</a>
                    </div>
                </article>
                <!-- Article 6 -->
                <article class="blog-card glow-card slide-up" style="transition-delay: 0.1s;">
                    <div class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/image/600527883_122134103282971479_1860322242377768567_n.jpg" alt="Partenariats">
                    </div>
                    <div class="blog-content">
                        <span class="blog-date">01 Janvier 2026</span>
                        <h3>Nos Partenaires en Allemagne</h3>
                        <p>Grâce à notre réseau solide de partenaires en Allemagne, nous facilitons votre admission dans
                            les universités et votre placement en entreprise ou en formation professionnelle
                            (Ausbildung).</p>
                        <a href="<?php echo home_url('/contact'); ?>" class="btn-text">Nous contacter →</a>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <style>
        .blog-card {
            background: white;
            border-radius: var(--radius-xl);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .blog-image {
            height: 300px;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background-color: #f0f0f0;
            transition: transform 0.3s ease;
        }

        .blog-card:hover .blog-image img {
            transform: scale(1.05);
        }

        .blog-content {
            padding: var(--spacing-lg);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .blog-date {
            font-size: 0.9rem;
            color: var(--color-gray-500);
            margin-bottom: var(--spacing-xs);
        }

        .blog-content h3 {
            margin-bottom: var(--spacing-sm);
            color: var(--color-primary);
        }

        .blog-content p {
            margin-bottom: var(--spacing-md);
            flex-grow: 1;
        }
    </style>

<?php get_footer(); ?>
