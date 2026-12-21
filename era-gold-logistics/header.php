<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/egl-favicon.svg">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="brand-mark">EG</span>
            <span class="brand-name">ERA GOLD<span>LOGISTICS</span></span>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => false,
                'menu_class' => 'nav-list'
            ));
            ?>
            <?php if (!has_nav_menu('primary')): ?>
            <ul class="nav-list">
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                <li><a href="<?php echo esc_url(home_url('/track-shipment/')); ?>">Track Shipment</a></li>
                <li><a href="<?php echo esc_url(home_url('/our-services/')); ?>">Services</a></li>
                <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About</a></li>
                <li><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact</a></li>
            </ul>
            <?php endif; ?>
        </nav>

        <a class="header-cta" href="<?php echo esc_url(home_url('/track-shipment/')); ?>">Track Parcel <span>→</span></a>
    </div>
</header>
