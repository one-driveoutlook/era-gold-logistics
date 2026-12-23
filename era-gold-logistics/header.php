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

<header class="site-header egl-nav-enhanced">
    <div class="container header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="brand-mark">EG</span>
            <span class="brand-name">ERA GOLD<span>LOGISTICS</span></span>
        </a>

        <button type="button" class="egl-burger" aria-label="Toggle Menu" onclick="document.querySelector('.main-nav').classList.toggle('is-open')">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" aria-label="Main navigation">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'nav-list'
                ));
            } else {
                $cur = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
                $items = array(
                    '' => 'Home',
                    'track-shipment' => 'Track Shipment',
                    'our-services' => 'Services',
                    'about-us' => 'About',
                    'contact-us' => 'Contact',
                );
                echo '<ul class="nav-list">';
                foreach ($items as $slug => $label) {
                    $active = ($cur === $slug) ? ' class="current-menu-item"' : '';
                    $href = $slug === '' ? home_url('/') : home_url('/' . $slug . '/');
                    echo '<li' . $active . '><a href="' . esc_url($href) . '">' . esc_html($label) . '</a></li>';
                }
                echo '</ul>';
            }
            ?>
        </nav>

        <a class="header-cta" href="<?php echo esc_url(home_url('/track-shipment/')); ?>">Track Parcel <span>→</span></a>
    </div>
</header>
