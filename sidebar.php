<aside class="sidebar">
    <?php if (is_active_sidebar('main-sidebar')) {
        dynamic_sidebar('main-sidebar');
    } elseif (current_user_can('edit_theme_options')) {
        esc_html_e('No widgets yet — add some under Appearance → Widgets.', 'strandgut');
    } ?>
</aside>