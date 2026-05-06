<?php
// Підключення стилів
function portfolio_theme_assets() {
    // Підключаємо основний style.css
    wp_enqueue_style('portfolio-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'portfolio_theme_assets');

// Реєстрація меню
function portfolio_theme_setup() {
    register_nav_menus(array(
        'primary' => 'Головне меню'
    ));
}
add_action('after_setup_theme', 'portfolio_theme_setup');
?>