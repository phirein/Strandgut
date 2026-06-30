<?php get_header(); ?>

	<div class="layout">
		<div class="content">

			<header class="archive-header">
				<h1 class="archive-title"><?php esc_html_e('Page Not Found', 'strandgut'); ?></h1>

				<div class="archive-description">
					<?php esc_html_e('The page you were looking for could not be found. It might have been moved or no longer exists.', 'strandgut'); ?>
				</div>
			</header>

			<?php get_search_form(); ?>

		</div>

		<?php get_sidebar(); ?>
	</div>

<?php get_footer(); ?>