<!doctype html><html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<?php if(function_exists("scca_slots")): ?><div class="wrap subline"><strong>Sonoma County &nbsp; / &nbsp; <?php echo esc_html(wp_date("l, F j, Y",null,scca_clock()->getTimezone())); ?></strong><div><?php sca_directory(); ?></div></div><?php endif; ?>
<header class="mast" data-logo-fallback="<?php echo esc_url(get_theme_file_uri('logo.webp')); ?>"><div class="wrap bar">
<a class="brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><img class="custom-logo" width="1024" height="354" src="https://scconservationaction.org/wp-content/uploads/2017/08/scca_logo_final_color-High-Res-1024x354.jpg" alt="Sonoma County Conservation Action" loading="eager" decoding="async"></a>
<nav id="primary" aria-label="Primary"><?php sca_nav(); ?></nav>
<details class="find"><summary aria-label="Search"><span aria-hidden="true"></span></summary><?php get_search_form(); ?></details>
<?php sca_support('donate'); ?>
<a class="menu-fallback" href="#primary">Menu</a>
<button id="toggle" aria-expanded="false" aria-controls="primary" hidden>Menu</button>
</div></header><main id="main">
