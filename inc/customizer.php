<?php

/**
 * Sanitize a Customizer checkbox value to a strict boolean.
 */
function strandgut_sanitize_checkbox($checked) {
	return (isset($checked) && true === $checked) ? true : false;
}

function strandgut_sanitize_sidebar_align($value) {
	return in_array($value, ['left', 'right'], true) ? $value : 'right';
}

function strandgut_cp_customize_register($wp_customize) {

	$wp_customize->add_section('strandgut_footer', [
		'title'    => __('Footer', 'strandgut'),
		'priority' => 150,
	]);

	// colors reused throughout the theme
	$colors = [
		'color_background' => ['label' => __('Background Color', 'strandgut'), 'default' => '#ece9e5'],
		'color_site_background' => ['label' => __('Site Background Color', 'strandgut'), 'default' => '#ffffff'],
		'color_text'        => ['label' => __('Text Color', 'strandgut'), 'default' => '#2c3338'],
		'color_nav'         => ['label' => __('Navigation Color', 'strandgut'), 'default' => '#233a49'],
		'color_sidebar'     => ['label' => __('Sidebar Color', 'strandgut'), 'default' => '#e8ecef'],
		'color_link'        => ['label' => __('Link Color', 'strandgut'), 'default' => '#72aee6'],
		'color_site_title'  => ['label' => __('Site Title Color', 'strandgut'), 'default' => '#f4762d'],
	];

	foreach ($colors as $id => $color) {
		$wp_customize->add_setting($id, [
			'default'           => $color['default'],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		]);

		$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, [
			'label'    => $color['label'],
			'section'  => 'colors',
			'settings' => $id,
		]));
	}

	// logo and title visibility, grouped with the existing Site Identity section
	$wp_customize->add_setting('strandgut_logo_left', [
		'default'           => false,
		'sanitize_callback' => 'strandgut_sanitize_checkbox',
		'transport'         => 'refresh',
	]);

	$wp_customize->add_control('strandgut_logo_left', [
		'label'    => __('Show logo to the left of the site title', 'strandgut'),
		'section'  => 'title_tagline',
		'type'     => 'checkbox',
		'priority' => 9,
	]);

	$wp_customize->add_setting('strandgut_hide_description', [
		'default'           => false,
		'sanitize_callback' => 'strandgut_sanitize_checkbox',
		'transport'         => 'refresh',
	]);

	$wp_customize->add_control('strandgut_hide_description', [
		'label'    => __('Hide site description', 'strandgut'),
		'section'  => 'title_tagline',
		'type'     => 'checkbox',
		'priority' => 10,
	]);

	$wp_customize->add_setting('strandgut_hide_title_description', [
		'default'           => false,
		'sanitize_callback' => 'strandgut_sanitize_checkbox',
		'transport'         => 'refresh',
	]);

	$wp_customize->add_control('strandgut_hide_title_description', [
		'label'    => __('Hide site title and description', 'strandgut'),
		'section'  => 'title_tagline',
		'type'     => 'checkbox',
		'priority' => 11,
	]);

	// Show Love / credits in the footer
	$wp_customize->add_setting('strandgut_show_love', [
		'default'           => false,
		'sanitize_callback' => 'strandgut_sanitize_checkbox',
		'transport'         => 'refresh',
	]);

	$wp_customize->add_control('strandgut_show_love', [
		'label'       => __('Credits', 'strandgut'),
		'description' => __('Add a small credit line in the footer for the theme and/or ClassicPress.', 'strandgut'),
		'section'     => 'strandgut_footer',
		'type'        => 'checkbox',
	]);

	$wp_customize->add_setting('strandgut_show_love_theme', [
		'default'           => false,
		'sanitize_callback' => 'strandgut_sanitize_checkbox',
		'transport'         => 'refresh',
	]);

	$wp_customize->add_control('strandgut_show_love_theme', [
		/* translators: %s: theme name */
		'label'           => sprintf(__('Show "Theme: %s"', 'strandgut'), 'Strandgut'),
		'section'         => 'strandgut_footer',
		'type'            => 'checkbox',
		'active_callback' => 'strandgut_show_love_is_active',
	]);

	$wp_customize->add_setting('strandgut_show_love_classicpress', [
		'default'           => false,
		'sanitize_callback' => 'strandgut_sanitize_checkbox',
		'transport'         => 'refresh',
	]);

	$wp_customize->add_control('strandgut_show_love_classicpress', [
		'label'           => __('Show "Proudly powered by ClassicPress"', 'strandgut'),
		'section'         => 'strandgut_footer',
		'type'            => 'checkbox',
		'active_callback' => 'strandgut_show_love_is_active',
	]);


    /* Layout */

    $wp_customize->add_section('strandgut_layout', [
	'title'    => __('Layout', 'strandgut'),
	'priority' => 130,
    ]);

    $wp_customize->add_setting('strandgut_layout_width', [
        'default'           => 1000,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ]);

    $wp_customize->add_control('strandgut_layout_width', [
        'label'       => __('Layout Width (px)', 'strandgut'),
        'description' => __('Maximum width of the site container.', 'strandgut'),
        'section'     => 'strandgut_layout',
        'type'        => 'number',
        'input_attrs' => ['min' => 600, 'max' => 1600, 'step' => 10],
    ]);

    $wp_customize->add_setting('strandgut_border_width', [
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ]);

    $wp_customize->add_control('strandgut_border_width', [
        'label'       => __('Border Width (px)', 'strandgut'),
        'description' => __('Border around the layout (content area, header and navigation).', 'strandgut'),
        'section'     => 'strandgut_layout',
        'type'        => 'number',
        'input_attrs' => ['min' => 0, 'max' => 60, 'step' => 5],
    ]);

    $wp_customize->add_setting('strandgut_sidebar_align', [
        'default'           => 'right',
        'sanitize_callback' => 'strandgut_sanitize_sidebar_align',
        'transport'         => 'refresh',
    ]);

    $wp_customize->add_control('strandgut_sidebar_align', [
        'label'   => __('Sidebar Position', 'strandgut'),
        'description' => __('Choose which side the sidebar appears on.', 'strandgut'),
        'section' => 'strandgut_layout',
        'type'    => 'radio',
        'choices' => [
            'left'  => __('Left', 'strandgut'),
            'right' => __('Right', 'strandgut'),
        ],
    ]);
}
function strandgut_show_love_is_active($control) {
	return (bool) $control->manager->get_setting('strandgut_show_love')->value();
}



add_action('customize_register', 'strandgut_cp_customize_register');
function strandgut_cp_custom_properties_css() {

	$css_vars = [
		'--color-background' => get_theme_mod('color_background', '#ece9e5'),
		'--color-site-background' => get_theme_mod('color_site_background', '#ffffff'),
		'--color-text'       => get_theme_mod('color_text', '#2c3338'),
		'--color-nav'        => get_theme_mod('color_nav', '#233a49'),
		'--color-sidebar'    => get_theme_mod('color_sidebar', '#e8ecef'),
		'--color-link'       => get_theme_mod('color_link', '#72aee6'),
		'--color-site-title' => get_theme_mod('color_site_title', '#f4762d'),
		'--layout-width'     => get_theme_mod('strandgut_layout_width', 1000) . 'px',
		'--border-width'     => get_theme_mod('strandgut_border_width', 20) . 'px',
	];

	$css = ':root {';

	foreach ($css_vars as $name => $value) {
		$css .= sprintf('%s: %s;', $name, esc_html($value));
	}

	$css .= '}';

	wp_add_inline_style('theme-style', $css);
}

add_action('wp_enqueue_scripts', 'strandgut_cp_custom_properties_css');


function strandgut_body_classes($classes) {
	if (!is_page_template('page-fullwidth.php')) {
		$classes[] = 'sidebar-' . get_theme_mod('strandgut_sidebar_align', 'right');
	}

	return $classes;
}

add_filter('body_class', 'strandgut_body_classes');