<?php
/** Dynamic, Command Center-managed Campaigns page (/campaigns/). */
if (!function_exists('scca_campaigns_data')) { require get_theme_file_path('index.php'); return; }

get_header();
$bundle=scca_campaigns_data();
$cfg=$bundle['config'];
$general_external=$bundle['general_external']??[];
$modules=$bundle['modules'];
$scope=$bundle['scope'];
?>
<div class="wrap campaigns-hub">
<header class="campaigns-head">
    <div class="ey">Ongoing work · Sonoma County Conservation Action</div>
    <h1><?php echo esc_html(get_the_title() ?: 'Campaigns'); ?></h1>
    <?php if ($cfg['intro']!==''): ?>
        <div class="campaigns-intro"><?php echo wpautop(esc_html($cfg['intro'])); ?></div>
    <?php endif; ?>
    <?php if (count($modules)>1): ?>
        <nav class="campaigns-jump" aria-label="Active campaigns">
            <?php foreach ($modules as $mod): $p=$mod['post']; ?>
                <a href="#campaign-<?php echo esc_attr($p->post_name ?: $p->ID); ?>"><?php echo esc_html($p->post_title); ?>&nbsp;↓</a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
</header>

<?php if (!$modules): ?>
    <section class="campaign-empty">
        <p>Active campaigns are being updated in the Command Center. In the meantime, explore current public decisions and local updates.</p>
        <p><a class="go" href="<?php echo esc_url(home_url('/#meetings')); ?>">Meetings to Watch →</a>
        <a href="<?php echo esc_url(scca_activity_url()); ?>">Explore local activity →</a></p>
    </section>
<?php else: ?>
    <?php foreach ($modules as $mod):
        $p=$mod['post'];
        $pid=$p->ID;
        $has_img=function_exists('sca_has_photo') && sca_has_photo($pid);
        $meta_parts=[];
        if ($mod['places']) $meta_parts[]=implode(', ',array_values($mod['places']));
        if ($mod['tags']) $meta_parts[]=implode(' · ',array_values($mod['tags']));
    ?>
    <section class="campaign-module" id="campaign-<?php echo esc_attr($p->post_name ?: $pid); ?>">
        <div class="campaign-lead<?php echo $has_img?' with-photo':''; ?>">
            <div class="campaign-copy">
                <?php if ($meta_parts): ?><div class="ey"><?php echo esc_html(implode(' · ',$meta_parts)); ?></div><?php endif; ?>
                <h2><a href="<?php echo esc_url(get_permalink($pid)); ?>"><?php echo esc_html($p->post_title); ?></a></h2>
                <?php
                $body=trim((string)$p->post_content);
                if ($body!=='') {
                    $rendered=(function_exists('has_blocks') && has_blocks($body) && function_exists('do_blocks'))?do_blocks($body):wpautop($body);
                    echo '<div class="campaign-text">'.wp_kses_post($rendered).'</div>';
                } elseif ($summary=sca_summary($p)) echo '<p>'.esc_html($summary).'</p>';
                ?>
            </div>
            <?php if ($has_img): ?>
                <figure class="documentary"><?php echo get_the_post_thumbnail($pid,'large',['loading'=>'lazy']); ?></figure>
            <?php endif; ?>
        </div>

        <?php
        $has_stream=$mod['actions'] || $mod['items'] || $mod['events'] || $mod['articles'] || $mod['outcomes'];
        if ($has_stream): ?>
        <div class="campaign-streams">
            <?php if ($mod['actions']): ?>
            <div class="campaign-stream">
                <h3>Take action</h3>
                <ul>
                <?php foreach (array_slice($mod['actions'],0,4) as $row):
                    $cta=scca_destination($row['id'],$scope);
                    $dest=$cta?$cta[0]:scca_public_link($row['id'],$scope);
                    $end_str=scca_info($row['id'],'end');
                    $end_dt=$end_str!==''?date_create_immutable($end_str):false;
                ?>
                    <li>
                        <a href="<?php echo esc_url($dest); ?>"><strong><?php echo esc_html($row['title']); ?></strong></a>
                        <?php if ($end_dt) echo '<span class="campaign-meta"> · through '.esc_html($end_dt->format('M j, Y')).'</span>'; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if ($mod['items']): ?>
            <div class="campaign-stream">
                <h3>Upcoming agenda items &amp; meetings</h3>
                <ul>
                <?php foreach (array_slice($mod['items'],0,5) as $row):
                    $target=$row['parent']?:$row['id'];
                    $anchor=$row['parent']?$row['id']:0;
                    $dt=!empty($row['date'])?date_create_immutable($row['date']):false;
                ?>
                    <li>
                        <?php if ($dt) echo '<span class="campaign-meta">'.esc_html($dt->format('M j')).' · </span>'; ?>
                        <a href="<?php echo esc_url(scca_public_link($target,$scope,$anchor)); ?>"><?php echo esc_html(trim(($row['number']?$row['number'].' ':'').$row['title'])); ?></a>
                        <?php if (!empty($row['body'])) echo '<span class="campaign-meta"> — '.esc_html($row['body']).'</span>'; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if ($mod['events']): ?>
            <div class="campaign-stream">
                <h3>Upcoming events</h3>
                <ul>
                <?php foreach (array_slice($mod['events'],0,4) as $row):
                    $dt=!empty($row['date'])?date_create_immutable($row['date']):false;
                ?>
                    <li>
                        <?php if ($dt) echo '<span class="campaign-meta">'.esc_html($dt->format('M j, Y')).' · </span>'; ?>
                        <a href="<?php echo esc_url(scca_public_link($row['id'],$scope)); ?>"><?php echo esc_html($row['title']); ?></a>
                    </li>
                <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if ($mod['articles']): ?>
            <div class="campaign-stream">
                <h3>Related articles &amp; updates</h3>
                <ul>
                <?php foreach (array_slice($mod['articles'],0,4) as $row):
                    $dt=!empty($row['date'])?date_create_immutable($row['date']):false;
                ?>
                    <li>
                        <?php if ($dt) echo '<span class="campaign-meta">'.esc_html($dt->format('M j, Y')).' · </span>'; ?>
                        <a href="<?php echo esc_url(scca_public_link($row['id'],$scope)); ?>"><?php echo esc_html($row['title']); ?></a>
                    </li>
                <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if ($mod['outcomes']): ?>
            <div class="campaign-stream">
                <h3>Recent results</h3>
                <ul>
                <?php foreach (array_slice($mod['outcomes'],0,4) as $out): ?>
                    <li>
                        <strong><?php echo esc_html($out['title']); ?>:</strong> <?php echo esc_html($out['result']); ?>
                        <?php if ($out['source']) echo ' <a href="'.esc_url($out['source']).'" rel="noopener">Official record ↗</a>'; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <footer class="campaign-foot">
            <?php if ($mod['links']): ?>
                <div class="campaign-ext-foot">
                    <h3>External links &amp; resources</h3>
                    <ul class="campaign-links">
                    <?php foreach ($mod['links'] as $ext): ?>
                        <li><a href="<?php echo esc_url($ext['url']); ?>" rel="noopener"><strong><?php echo esc_html($ext['label']); ?> ↗</strong></a><?php if ($ext['note']!=='') echo ' — '.esc_html($ext['note']); ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if ($mod['partners']): ?>
                <p class="campaign-meta"><strong>Working with:</strong>
                <?php $plinks=[]; foreach ($mod['partners'] as $partner) $plinks[]='<a href="'.esc_url(get_permalink($partner->ID)).'">'.esc_html($partner->post_title).'</a>'; echo implode(', ',$plinks); ?>
                </p>
            <?php endif; ?>
            <p class="campaign-routes">
                <a href="<?php echo esc_url(get_permalink($pid)); ?>">Full issue background →</a>
                <a href="<?php echo esc_url($mod['hub_url']); ?>">All related activity →</a>
            </p>
        </footer>
    </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php if ($general_external): ?>
<section class="public-band campaigns-resources">
    <h2>External resources</h2>
    <div>
        <ul class="campaign-links">
        <?php foreach ($general_external as $ext): ?>
            <li><a href="<?php echo esc_url($ext['url']); ?>" rel="noopener"><strong><?php echo esc_html($ext['label']); ?> ↗</strong></a><?php if ($ext['note']!=='') echo ' — '.esc_html($ext['note']); ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<?php
if ($cfg['show_archive'] && have_posts()):
    the_post();
    $legacy=trim((string)get_the_content());
    if ($legacy!==''): ?>
    <details class="campaign-archive">
        <summary>Past campaigns &amp; archive</summary>
        <div class="reading"><?php echo apply_filters('the_content',$legacy); ?></div>
    </details>
    <?php endif;
endif; ?>
</div>
<?php get_footer(); ?>
