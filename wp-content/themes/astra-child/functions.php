<?php
/**
 * Astra Child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra Child
 * @since 1.0.0
 */

define( 'CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.0' );

function theme_enqueue_styles() {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') );

	wp_enqueue_style( 'unna-css', '//fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap' );
	wp_enqueue_style( 'fontawesome-css', '//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css' );
	wp_enqueue_style( 'bootstrap-css', '//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' );
	wp_enqueue_style( 'aos-css', get_stylesheet_directory_uri() . '/assets/css/aos.css' );
	wp_enqueue_style( 'swiper-css', get_stylesheet_directory_uri() . '/assets/css/swiper.min.css' );
	wp_enqueue_style( 'main-css', get_stylesheet_directory_uri() . '/assets/css/main.css' );
	// wp_enqueue_style( 'main2-css', get_stylesheet_directory_uri() . '/assets/css/main2.css' );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );

function my_custom_scripts() {
	// Optional: Replace WordPress jQuery with CDN version
	// wp_deregister_script( 'jquery' );
	// wp_enqueue_script( 'jquery', '//cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js', array(), null, true );

	wp_enqueue_script( 'bootstrap', '//cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js', array(), null, true );

	// Otherwise, rely on WordPress default jQuery:
	wp_enqueue_script( 'swiper', get_stylesheet_directory_uri() . '/assets/js/swiper.min.js', array('jquery'), null, true );
	wp_enqueue_script( 'bootstrap', get_stylesheet_directory_uri() . '/assets/js/swiper.min.js', array('jquery'), null, true );
	wp_enqueue_script( 'aos', get_stylesheet_directory_uri() . '/assets/js/aos.js', array('jquery'), null, true );
	wp_enqueue_script( 'main', get_stylesheet_directory_uri() . '/assets/js/main.js', array('jquery'), null, true );
}
add_action( 'wp_enqueue_scripts', 'my_custom_scripts' );
