<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
	<label for="search-field" class="screen-reader-text"><?php esc_html_e('Search for:', 'strandgut'); ?></label>
	<input
		type="search"
		id="search-field"
		class="search-field"
		placeholder="<?php echo esc_attr__('Search …', 'strandgut'); ?>"
		value="<?php echo esc_attr(get_search_query()); ?>"
		name="s"
	/>
	<button type="submit" class="search-submit"><?php esc_html_e('Search', 'strandgut'); ?></button>
</form>