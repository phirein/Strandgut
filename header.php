<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>



    <div class="container">
    <header>

        <?php
        $strandgut_show_logo  = get_theme_mod('strandgut_logo_left', false) && has_custom_logo();
        $strandgut_show_title = !get_theme_mod('strandgut_hide_title_description', false);
        ?>
        <?php if ($strandgut_show_logo || $strandgut_show_title) : ?>
            <div class="site-branding">

                <?php if ($strandgut_show_logo) : ?>
                    <div class="site-logo">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php endif; ?>

                <?php if ($strandgut_show_title) : ?>
                    <div class="site-text">
                        <div class="site-title"><a href="<?php echo esc_url(home_url()); ?>"><?php bloginfo('name'); ?></a></div>
                        <?php
                        $strandgut_description = get_bloginfo('description');
                        if ($strandgut_description && !get_theme_mod('strandgut_hide_description', false)) :
                            ?>
                            <div class="site-description">
                                <?php echo esc_html($strandgut_description); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        <?php endif; ?>
    </header>
    </div>
    <div class="container main">
        
    <?php
        $strandgut_header_image  = '';
        $strandgut_header_width  = '';
        $strandgut_header_height = '';

        if (is_page() && has_post_thumbnail()) {
            $strandgut_thumb = wp_get_attachment_image_src(get_post_thumbnail_id(), 'strandgut-header');

            if ($strandgut_thumb) {
                list($strandgut_header_image, $strandgut_header_width, $strandgut_header_height) = $strandgut_thumb;
            }
        } elseif (get_header_image()) {
            $strandgut_header_image  = get_header_image();
            $strandgut_header_width  = get_custom_header()->width;
            $strandgut_header_height = get_custom_header()->height;
        }

        if ($strandgut_header_image) :
        ?>
	<div class="custom-header">
		<img src="<?php echo esc_url($strandgut_header_image); ?>" width="<?php echo esc_attr($strandgut_header_width); ?>" height="<?php echo esc_attr($strandgut_header_height); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
	</div>
<?php endif; ?>

    <?php get_template_part('nav'); ?>