<nav class="main-nav <?php echo get_header_image() ? ' has-header-image' : ''; ?>">

    <div class="nav-inner">

        <div class="nav-left">
            <?php wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'menu'
            ]); ?> 
        </div>

        <button class="nav-toggle" aria-label="Navigation">
            <span class="dashicons dashicons-menu"></span>
        </button>

    </div>

</nav>