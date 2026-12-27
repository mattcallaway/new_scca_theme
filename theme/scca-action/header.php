<!doctype html><html <?php language_attributes(); ?>><head>
<meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<?php if(function_exists("scca_slots")): ?><div class="wrap subline"><strong><?php echo esc_html(wp_date("l, F j, Y",null,scca_clock()->getTimezone())); ?></strong><div><?php sca_directory(); ?></div></div><?php endif; ?>
<header class="mast"><div class="wrap bar">
<?php if(has_custom_logo())the_custom_logo();else { ?>
<a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php if(file_exists(get_theme_file_path('logo.webp'))){ ?><img width="1388" height="480" src="<?php echo esc_url(get_theme_file_uri('logo.webp')); ?>" alt="Sonoma County Conservation Action"><?php }else echo 'SCCA'; ?></a>
<?php } ?>
<nav id="primary" aria-label="Primary"><?php sca_nav(); ?></nav>
<details class="find"><summary aria-label="Search"><span aria-hidden="true"></span></summary><?php get_search_form(); ?></details>
<?php sca_support('donate'); ?>
<button id="toggle" aria-expanded="false" aria-controls="primary" hidden>Menu</button>
</div></header><main id="main">
