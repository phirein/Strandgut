<?php

if (post_password_required()) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if (have_comments()) : ?>

		<h2 class="comments-title">
			<?php
			$strandgut_comment_count = get_comments_number();
 
			printf(
				/* translators: %s: number of comments */
				esc_html(_n('%s Comment', '%s Comments', $strandgut_comment_count, 'strandgut')),
				number_format_i18n($strandgut_comment_count)
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments([
				'style'      => 'ol',
				'short_ping' => true,
			]);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

	<?php endif; ?>

	<?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
		<p class="no-comments"><?php esc_html_e('Comments are closed.', 'strandgut'); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>

</div>