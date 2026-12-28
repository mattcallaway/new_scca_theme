<?php
/** Dynamic, Command Center-managed Coalitions directory (/resources/coalitions/). */
if (!function_exists('scca_coalitions_list')) { require get_theme_file_path('index.php'); return; }

get_header();
$cfg=scca_coalitions_config();
$partners=scca_coalitions_list(false);
?>
<div class="wrap campaigns-hub coalitions-hub">
<header class="campaigns-head">
    <div class="ey">Working together · Sonoma County Conservation Action</div>
    <h1><?php echo esc_html(get_the_title() ?: 'Coalitions'); ?></h1>
    <?php if ($cfg['intro']!==''): ?>
        <div class="campaigns-intro"><?php echo wpautop(esc_html($cfg['intro'])); ?></div>
    <?php endif; ?>
</header>

<?php if ($partners): ?>
    <section class="public-band" style="margin-top:20px">
        <h2>Coalition partners</h2>
        <div>
        <?php foreach ($partners as $p):
            $pid=$p->ID;
            $url=scca_link(scca_info($pid,'url'));
            $label=scca_info($pid,'label')?:'Visit website';
            $vol=scca_link(scca_info($pid,'partner_volunteer_url'));
            $desc=$p->post_excerpt?:sca_summary($p);
            $places=scca_activity_terms($pid,'scca_location');
            $tags=scca_activity_terms($pid,'scca_issue_tag');
            $meta=array_merge(array_values($places),array_values($tags));
        ?>
            <article>
                <h3><a href="<?php echo esc_url(get_permalink($pid)); ?>"><?php echo esc_html($p->post_title); ?></a></h3>
                <?php if ($meta): ?><p class="campaign-meta"><?php echo esc_html(implode(' · ',$meta)); ?></p><?php endif; ?>
                <?php if ($desc): ?><p><?php echo esc_html($desc); ?></p><?php endif; ?>
                <p class="campaign-routes">
                    <?php if ($url): ?><a href="<?php echo esc_url($url); ?>" rel="noopener"><strong><?php echo esc_html($label); ?> ↗</strong></a><?php endif; ?>
                    <?php if ($vol): ?><a href="<?php echo esc_url($vol); ?>" rel="noopener">Get involved ↗</a><?php endif; ?>
                </p>
            </article>
        <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php
if ($cfg['show_archive'] && have_posts()):
    the_post();
    $legacy=trim((string)get_the_content());
    if ($legacy!==''): ?>
    <details class="campaign-archive" <?php echo $partners?'':'open'; ?>>
        <summary>Historical coalitions &amp; partner list</summary>
        <div class="reading"><?php echo apply_filters('the_content',$legacy); ?></div>
    </details>
    <?php endif;
endif; ?>
</div>
<?php get_footer(); ?>
