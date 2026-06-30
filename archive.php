<?php get_header(); ?>

	<div class="layout">
		<div class="content">

			<header class="archive-header">
				<h1 class="archive-title"><?php the_archive_title(); ?></h1>

				<?php if (get_the_archive_description()) : ?>
					<div class="archive-description">
						<?php echo get_the_archive_description(); ?>
					</div>
				<?php endif; ?>
			</header>

			<?php if (have_posts()) : ?>

				<?php while (have_posts()) : the_post(); ?>

					<article <?php post_class('entry'); ?>>

						<h2 class="entry-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>

						<div class="entry-meta">
							<?php strandgut_posted_on(); ?>
						</div>

						<?php if (has_post_thumbnail()) : ?>
							<div class="entry-thumbnail">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail('medium'); ?>
								</a>
							</div>
						<?php endif; ?>

						<div class="entry-summary">
							<?php the_excerpt(); ?>
						</div>

							<div class="entry-read-more">
							<a href="<?php the_permalink(); ?>"><?php esc_html_e('Read More →', 'strandgut'); ?></a>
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

				<?php endwhile; ?>

				<div class="pagination">
					<?php
					the_posts_pagination([
						'prev_text' => __('← Older', 'strandgut'),
						'next_text' => __('Newer →', 'strandgut'),
					]);
					?>
				</div>

			<?php else : ?>

				<p><?php esc_html_e('No posts found.', 'strandgut'); ?></p>

			<?php endif; ?>

		</div>

		<?php get_sidebar(); ?>
	</div>

<?php get_footer(); ?>