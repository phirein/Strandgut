<?php

function strandgut_cp_setup() {

	if (!function_exists('classicpress_version')) {
		add_theme_support('html5', [
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption'
		]);
	}

	// classic theme supports
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');

	add_theme_support('post-formats', ['aside', 'gallery', 'image', 'quote', 'video', 'audio', 'link']);

	// logo, selectable via Site Identity in the Customizer
	add_theme_support('custom-logo', [
		'height'      => 80,
		'width'       => 80,
		'flex-height' => true,
		'flex-width'  => true,
	]);

	add_theme_support('custom-header', [
		'width'       => 1000,
		'height'      => 350,
		'flex-width'  => true,
		'flex-height' => true,
		'header-text' => false,
	]);

	register_nav_menus([
		'primary' => __('Primary Menu', 'strandgut'),
	]);

	add_image_size('strandgut-header', 1000, 350, true);
}



add_action('after_setup_theme', 'strandgut_cp_setup');

/**
 * Make theme available for translation.
 */
function strandgut_cp_load_textdomain() {
	load_theme_textdomain('strandgut', get_template_directory() . '/languages');
}

add_action('after_setup_theme', 'strandgut_cp_load_textdomain');

function strandgut_cp_assets() {

	wp_enqueue_style('theme-style', get_stylesheet_uri());

	// optional: comment form styles from core
	wp_enqueue_style('comment-reply');

	// get dashicons
	wp_enqueue_style('dashicons');

}

add_action('wp_enqueue_scripts', 'strandgut_cp_assets');


function strandgut_cp_widgets_init() {

	register_sidebar([
		'name'          => __('Main Sidebar', 'strandgut'),
		'id'            => 'main-sidebar',
		'description'   => __('Main sidebar for widgets', 'strandgut'),
		'before_widget' => '<div class="widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	]);

}

add_action('widgets_init', 'strandgut_cp_widgets_init');

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';