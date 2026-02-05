<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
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
                <a href="<?php echo home_url('/'); ?>" class="nav-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/image/515504760_122102520572971479_1082612844375224233_n (1).jpg"
                        alt="Elite Institut Logo">
                    <span>Elite Institut</span>
                </a>

                <div class="nav-menu">
                    <ul class="nav-links">
                        <li><a href="<?php echo home_url('/'); ?>" class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>">Accueil</a></li>
                        <li><a href="<?php echo home_url('/formations'); ?>" class="nav-link <?php echo is_page('formations') ? 'active' : ''; ?>">Formations</a></li>
                        <li><a href="<?php echo home_url('/services'); ?>" class="nav-link <?php echo is_page('services') ? 'active' : ''; ?>">Services</a></li>
                        <li><a href="<?php echo home_url('/blog'); ?>" class="nav-link <?php echo is_page('blog') ? 'active' : ''; ?>">Blog</a></li>
                        <li><a href="<?php echo home_url('/a-propos'); ?>" class="nav-link <?php echo is_page('a-propos') ? 'active' : ''; ?>">À propos</a></li>
                        <li><a href="<?php echo home_url('/contact'); ?>" class="nav-link <?php echo is_page('contact') ? 'active' : ''; ?>">Contact</a></li>
                    </ul>

                    <div class="nav-actions">
                        <a href="<?php echo home_url('/contact'); ?>#pre-inscription"
                            class="btn btn-primary btn-sm btn-pulse">Pré-inscription</a>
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
