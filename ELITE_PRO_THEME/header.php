<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-container">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/logo-main.jpg" alt="Elite Institut Logo">
                    <span>Elite Institut</span>
                </a>

                <div class="nav-menu">
                    <ul class="nav-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link <?php if(is_front_page()) echo 'active'; ?>">Accueil</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/formations' ) ); ?>" class="nav-link <?php if(is_page('formations')) echo 'active'; ?>">Formations</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="nav-link <?php if(is_page('services')) echo 'active'; ?>">Services</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="nav-link <?php if(is_page('blog')) echo 'active'; ?>">Blog</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/a-propos' ) ); ?>" class="nav-link <?php if(is_page('a-propos')) echo 'active'; ?>">À propos</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="nav-link <?php if(is_page('contact')) echo 'active'; ?>">Contact</a></li>
                    </ul>

                    <div class="nav-actions">
                        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>#pre-inscription" class="btn btn-primary btn-sm">Pré-inscription</a>
                    </div>
                </div>

                <button class="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>
