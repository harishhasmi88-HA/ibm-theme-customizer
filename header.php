<div class="site-logo">
<?php if ( get_theme_mod('mytheme_logo') ) : ?>
    <img src="<?php echo esc_url(get_theme_mod('mytheme_logo')); ?>" alt="<?php bloginfo('name'); ?>">
<?php else : ?>
    <h1 class="site-title"><?php bloginfo('name'); ?></h1>
<?php endif; ?>
</div>
