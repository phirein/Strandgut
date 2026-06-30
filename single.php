<?php get_header(); ?>

	<div class="layout">
		<div class="content">

			<?php while (have_posts()) : the_post(); ?>

				<article <?php post_class('entry'); ?>>

					<h1 class="entry-title"><?php the_title(); ?></h1>

					<div class="entry-meta">
						<?php strandgut_posted_on(); ?>
					</div>


					<?php if (has_post_thumbnail()) : ?>
						<div class="entry-thumbnail">
							<?php the_post_thumbnail('large'); ?>
						</div>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						the_content();

						wp_link_pages([
							'before' => '<div class="page-links">' . esc_html__('Pages:', 'strandgut') . ' ',
							'after'  => '</div>',
						]);
						?>
					</div>

					<div class="entry-footer">
							<?php if (has_category()) : ?>
								<span class="entry-categories"><?php esc_html_e('Categories:', 'strandgut'); ?> <?php the_category(', '); ?></span>
							<?php endif; ?>
 
							<?php if (has_tag()) : ?>
								<span class="entry-tags"><?php esc_html_e('Tags:', 'strandgut'); ?> <?php the_tags('', ', '); ?></span>
							<?php endif; ?>
 
							<?php strandgut_entry_comments(); ?>
						</div>

				</article>

				<nav class="post-navigation">
					<div class="nav-previous"><?php previous_post_link('%link', '&larr; %title'); ?></div>
					<div class="nav-next"><?php next_post_link('%link', '%title &rarr;'); ?></div>
				</nav>

				<?php if (comments_open() || get_comments_number()) : ?>
					<?php comments_template(); ?>
				<?php endif; ?>

			<?php endwhile; ?>

		</div>

		<?php get_sidebar(); ?>
	</div>

<?php get_footer(); ?>