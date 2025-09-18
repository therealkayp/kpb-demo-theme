<?php
// Setup Theme Support Features
function kpb_theme_setup() {
    // Add featured image support
    add_theme_support('post-thumbnails');

    // Add title tag support
    add_theme_support('title-tag');

    // Add custom logo support
    add_theme_support('custom-logo');

    // Add custom favicon 
    add_theme_support( 'site-icon' );


    // Add automatic RSS feed links
    add_theme_support('automatic-feed-links');

    // Add HTML5 markup support
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    // Register navigation menu
    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'kpb-theme'),
    ));
}
add_action('after_setup_theme', 'kpb_theme_setup');

// Enqueue CSS & JS
function kpb_enqueue_scripts() {
    // Main CSS
    wp_enqueue_style('kpb-style', get_stylesheet_uri());

    // Additional CSS (custom or external)
    wp_enqueue_style('kpb-animations', get_template_directory_uri() . '/assets/css/animations.css');


      // Google Fonts
      wp_enqueue_style(
        'kpb-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@500;700&display=swap',
        false
    );

    // JS (you can add GSAP, Swiper.js, AOS, etc. here later)
    wp_enqueue_script('kpb-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'kpb_enqueue_scripts');



function enqueue_fontawesome() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'enqueue_fontawesome');


// Register Widget Area (Optional: for newsletter or footer widgets)
function kpb_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Newsletter', 'kpb-theme'),
        'id'            => 'footer-newsletter',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'kpb_widgets_init');

