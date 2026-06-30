<?php

function strandgut_posted_on() {
	printf(
		esc_html__('Posted on %1$s by %2$s', 'strandgut'),
		esc_html(get_the_date()),
		sprintf(
			'<a href="%s">%s</a>',
			esc_url(get_author_posts_url(get_the_author_meta('ID'))),
			esc_html(get_the_author())
		)
	);
}

function strandgut_entry_comments() {
	if (!comments_open() && !get_comments_number()) {
		return;
	}
	?>
	<span class="entry-comments">
		<a href="<?php comments_link(); ?>">
			<?php
			comments_number(
				esc_html__('No Comments', 'strandgut'),
				esc_html__('1 Comment', 'strandgut'),
				esc_html__('% Comments', 'strandgut')
			);
			?>
		</a>
	</span>
	<?php
}