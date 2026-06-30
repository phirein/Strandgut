</div> <!-- container -->
<footer class="container">
    <div class="copyright">
        <p>&copy; <?php echo esc_html(date('Y')); ?>
        <span class="site-title"><?php bloginfo('name'); ?></span>. <?php esc_html_e('All Rights Reserved.', 'strandgut'); ?></p>
    </div>
    <?php if (get_theme_mod('strandgut_show_love', false)) : ?>
	<div class="site-credits">
		<?php if (get_theme_mod('strandgut_show_love_classicpress', false)) : ?>
			<span class="powered">
				<?php
				printf(
					/* translators: %s: linked "ClassicPress.net" */
					esc_html__('Proudly powered by %s', 'strandgut'),
					'<a href="https://www.classicpress.net/">ClassicPress.net</a>'
				);
				?>
			</span>
		<?php endif; ?>
        <?php if (get_theme_mod('strandgut_show_love_theme', false)) : ?>
			<span class="theme">
				<?php
				printf(
					/* translators: %s: linked theme name */
					esc_html__('Theme: %s', 'strandgut'),
					'<a href="https://directory.classicpress.net/themes/strandgut">Strandgut</a>'
				);
				?>
			</span>
		<?php endif; ?>
    </div>
<?php endif; ?>
</footer>


<?php wp_footer(); ?>
</body>
</html>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const nav = document.querySelector(".main-nav");
    const btn = document.querySelector(".nav-toggle");

    btn.addEventListener('click', function () {
	var isOpen = nav.classList.toggle('open');
	var icon = btn.querySelector('.dashicons');

	icon.classList.toggle('dashicons-menu', !isOpen);
	icon.classList.toggle('dashicons-no', isOpen);
	btn.setAttribute('aria-expanded', isOpen);
});

});
</script>