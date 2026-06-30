<?php
/*
Template Name: Full Width
*/
get_header(); ?>

<div class="layout full-width">

    <div class="content">
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('entry'); ?>>
                <h1 class="entry-title"><?php the_title(); ?></h1>
                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages([
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'strandgut') . ' ',
                        'after'  => '</div>',
                    ]);
                    ?>
                </div>

            <?php if (comments_open() || get_comments_number()) : ?>
                <?php comments_template(); ?>
            <?php endif; ?>
            </article>
        <?php endwhile; ?>
    </div>

</div>

<?php get_footer(); ?>