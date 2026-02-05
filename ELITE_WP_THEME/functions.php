<?php
function elite_enqueue_styles() {
    wp_enqueue_style( 'google-font-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap' );
    wp_enqueue_style( 'main-style', get_template_directory_uri() . '/css/main.css' );
    wp_enqueue_style( 'animations-style', get_template_directory_uri() . '/css/animations.css' );
    
    // Check if we are on homepage to load home.css
    if ( is_front_page() ) {
        wp_enqueue_style( 'home-style', get_template_directory_uri() . '/css/home.css' );
    } else {
        wp_enqueue_style( 'pages-style', get_template_directory_uri() . '/css/pages.css' );
    }
}
add_action( 'wp_enqueue_scripts', 'elite_enqueue_styles' );

function elite_enqueue_scripts() {
    // Correctly enqueue the main.js file
    wp_enqueue_script( 'elite-main-js', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'elite_enqueue_scripts' );

add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );
?>
