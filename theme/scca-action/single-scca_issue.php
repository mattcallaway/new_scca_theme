<?php
/** Customizable, modular single Campaign / Issue page (scca_issue). */
if (!function_exists('scca_campaign_module')) { require get_theme_file_path('index.php'); return; }

get_header();
while (have_posts()): the_post();
$id=get_the_ID();
if (function_exists('scca_test_only') && scca_test_only($id)) continue;
$open=scca_open($id);
$data=scca_campaign_module($id);
if (!$data) continue;
$mod=$data['module'];
$scope=$data['scope'];
$layout=$mod['layout'];
$has_img=!post_password_required() && function_exists('sca_has_photo') && sca_has_photo($id);
$meta_parts=[];
if ($mod['places']) $meta_parts[]=implode(', ',array_values($mod['places']));
if ($mod['tags']) $meta_parts[]=implode(' · ',array_values($mod['tags']));
$campaigns_url=sca_route('Campaigns','campaigns')?:get_post_type_archive_link('scca_issue');
?>
<div class="wrap campaigns-hub campaign-single">
<header class="campaigns-head">
    <p class="campaign-crumbs">
        <a href="<?php echo esc_url($campaigns_url); ?>">← All campaigns</a>
        <?php if ($scope['label']): ?>
            &nbsp;·&nbsp; <a href="<?php echo esc_url(scca_activity_url($scope['place'],$scope['topic'])); ?>">← Back to <?php echo esc_html($scope['label']); ?></a>
        <?php endif; ?>
    </p>
    <?php if ($meta_parts): ?><div class="ey"><?php echo esc_html(implode(' · ',$meta_parts)); ?></div><?php endif; ?>
    <h1><?php the_title(); ?></h1>
    <?php if (scca_info($id,'sample')): ?>
        <p class="scca-status"><strong>Fictional staging example. No live participation.</strong></p>
    <?php elseif (!$open): ?>
        <p class="scca-status"><strong>Inactive campaign · participation links closed</strong></p>
    <?php endif; ?>
</header>

<?php if (post_password_required()): ?>
    <div class="reading"><?php echo get_the_password_form(); ?></div>
<?php else: ?>
    <div class="campaign-lead<?php echo $has_img?' with-photo':''; ?>">
        <div class="campaign-copy">
            <?php
            $raw=trim((string)get_post_field('post_content',$id));
            if (!$open || scca_info($id,'sample')) {
                echo wpautop(function_exists('scca_closed_text')?scca_closed_text($raw):esc_html(wp_strip_all_tags($raw)));
            } elseif ($raw!=='') {
                $rendered=(function_exists('has_blocks') && has_blocks($raw) && function_exists('do_blocks'))?do_blocks($raw):wpautop($raw);
                echo '<div class="campaign-text">'.wp_kses_post($rendered).'</div>';
            } elseif ($summary=sca_summary(get_post($id))) {
                echo '<p>'.esc_html($summary).'</p>';
            }
            if ($open && $layout['callout']!=='') {
                echo '<aside class="campaign-callout">'.wpautop(esc_html($layout['callout'])).'</aside>';
            }
            if ($open && ($end=scca_info($id,'end'))) {
                echo '<p class="campaign-meta">Active through '.esc_html($end).' (Pacific)</p>';
            }
            ?>
        </div>
        <?php if ($has_img): ?>
            <figure class="documentary"><?php echo get_the_post_thumbnail($id,'large',['loading'=>'eager']); ?></figure>
        <?php endif; ?>
    </div>

    <?php
    $limits=$layout['limits']??[];
    $cap=function($list,$key) use ($limits){
        $n=(int)($limits[$key]??0);
        return $n>0?array_slice($list,0,$n):$list;
    };
    foreach ($layout['order'] as $sec):
        if ($sec==='actions' && $open && $mod['actions']): ?>
            <section class="public-band campaign-band" id="campaign-actions">
                <h2>Take action &amp; email campaigns</h2>
                <div>
                <?php foreach ($cap($mod['actions'],'actions') as $row):
                    $cta=scca_destination($row['id'],$scope);
                    $dest=$cta?$cta[0]:scca_public_link($row['id'],$scope);
                    $cta_label=$cta?$cta[1]:'Take action';
                    $end_str=scca_info($row['id'],'end');
                    $end_dt=$end_str!==''?date_create_immutable($end_str):false;
                ?>
                    <article>
                        <h3><a href="<?php echo esc_url(scca_public_link($row['id'],$scope)); ?>"><?php echo esc_html($row['title']); ?></a></h3>
                        <?php if ($end_dt): ?><p class="campaign-meta"><strong>Open through <?php echo esc_html($end_dt->format('M j, Y')); ?></strong></p><?php endif; ?>
                        <?php if ($row['text']): ?><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($row['text']),40)); ?></p><?php endif; ?>
                        <p><a class="go" href="<?php echo esc_url($dest); ?>"><?php echo esc_html($cta_label); ?> →</a></p>
                    </article>
                <?php endforeach; ?>
                </div>
            </section>
        <?php elseif ($sec==='items' && $mod['items']): ?>
            <section class="public-band campaign-band" id="campaign-meetings">
                <h2>Upcoming agenda items &amp; meetings</h2>
                <div>
                <?php foreach ($cap($mod['items'],'items') as $row):
                    $target=$row['parent']?:$row['id'];
                    $anchor=$row['parent']?$row['id']:0;
                    $dt=!empty($row['date'])?date_create_immutable($row['date']):false;
                ?>
                    <article>
                        <?php if ($dt): ?><time><?php echo esc_html($dt->format('D, M j, Y')); ?><?php if (!empty($row['body'])) echo ' · '.esc_html($row['body']); ?></time><?php endif; ?>
                        <h3><a href="<?php echo esc_url(scca_public_link($target,$scope,$anchor)); ?>"><?php echo esc_html(trim(($row['number']?$row['number'].' ':'').$row['title'])); ?></a></h3>
                        <?php if ($row['text']): ?><p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($row['text']),36)); ?></p><?php endif; ?>
                    </article>
                <?php endforeach; ?>
                </div>
            </section>
        <?php elseif ($sec==='events' && $open && $mod['events']): ?>
            <section class="public-band campaign-band" id="campaign-events">
                <h2>Upcoming events</h2>
                <div>
                <?php foreach ($cap($mod['events'],'events') as $row):
                    $dt=!empty($row['date'])?date_create_immutable($row['date']):false;
                ?>
                    <article>
                        <?php if ($dt): ?><time><?php echo esc_html($dt->format('D, M j, Y')); ?></time><?php endif; ?>
                        <h3><a href="<?php echo esc_url(scca_public_link($row['id'],$scope)); ?>"><?php echo esc_html($row['title']); ?></a></h3>
                        <?php if ($place=scca_info($row['id'],'place')): ?><p class="campaign-meta"><?php echo esc_html($place); ?></p><?php endif; ?>
                    </article>
                <?php endforeach; ?>
                </div>
            </section>
        <?php elseif ($sec==='timeline' && ($mod['timeline'] || $mod['outcomes'])):
            $combined=[];
            foreach ($mod['timeline'] as $ms) $combined[]=['kind'=>'milestone']+$ms;
            foreach ($mod['outcomes'] as $out) $combined[]=['kind'=>'outcome','date'=>'Verified result','title'=>$out['title'],'note'=>$out['result'],'url'=>$out['source']];
        ?>
            <section class="public-band campaign-band" id="campaign-timeline">
                <h2>Timeline &amp; recent results</h2>
                <div>
                    <ol class="campaign-timeline">
                    <?php foreach ($cap($combined,'timeline') as $entry): ?>
                        <li>
                            <?php if ($entry['date']!==''): ?><span class="campaign-meta"><strong><?php echo esc_html($entry['date']); ?></strong> · </span><?php endif; ?>
                            <?php if ($entry['title']!==''): ?><strong><?php echo esc_html($entry['title']); ?></strong><?php endif; ?>
                            <?php if ($entry['note']!==''): ?><p><?php echo esc_html($entry['note']); ?></p><?php endif; ?>
                            <?php if ($entry['url']!==''): ?><p><a href="<?php echo esc_url($entry['url']); ?>" rel="noopener"><?php echo $entry['kind']==='outcome'?'Official record ↗':'Source / reference ↗'; ?></a></p><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                    </ol>
                </div>
            </section>
        <?php elseif ($sec==='articles' && $mod['articles']): ?>
            <section class="public-band campaign-band" id="campaign-articles">
                <h2>Related articles &amp; updates</h2>
                <div>
                <?php foreach ($cap($mod['articles'],'articles') as $row):
                    $dt=!empty($row['date'])?date_create_immutable($row['date']):false;
                ?>
                    <article>
                        <?php if ($dt): ?><time><?php echo esc_html($dt->format('F j, Y')); ?></time><?php endif; ?>
                        <h3><a href="<?php echo esc_url(scca_public_link($row['id'],$scope)); ?>"><?php echo esc_html($row['title']); ?></a></h3>
                    </article>
                <?php endforeach; ?>
                </div>
            </section>
        <?php elseif ($sec==='partners' && $open && $mod['partners']): ?>
            <section class="public-band campaign-band" id="campaign-partners">
                <h2>Working together</h2>
                <div>
                    <ul class="campaign-links">
                    <?php foreach ($cap($mod['partners'],'partners') as $partner): ?>
                        <li><a href="<?php echo esc_url(get_permalink($partner->ID)); ?>"><strong><?php echo esc_html($partner->post_title); ?></strong></a></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            </section>
        <?php elseif ($sec==='links' && $mod['links']): ?>
            <section class="public-band campaign-band" id="campaign-links">
                <h2>External links &amp; resources</h2>
                <div>
                    <ul class="campaign-links">
                    <?php foreach ($cap($mod['links'],'links') as $ext): ?>
                        <li><a href="<?php echo esc_url($ext['url']); ?>" rel="noopener"><strong><?php echo esc_html($ext['label']); ?> ↗</strong></a><?php if ($ext['note']!=='') echo ' — '.esc_html($ext['note']); ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            </section>
        <?php endif;
    endforeach; ?>

    <?php
    if (function_exists('scca_related_campaigns')) {
        $rel_campaigns=scca_related_campaigns($id);
        if ($rel_campaigns): ?>
        <section class="public-band campaign-band" id="campaign-related">
            <h2><?php echo count($rel_campaigns)===1?'Related campaign':'Related campaigns'; ?></h2>
            <div>
            <?php foreach ($rel_campaigns as $cp): ?>
                <article>
                    <h3><a href="<?php echo esc_url(get_permalink($cp->ID)); ?>"><?php echo esc_html($cp->post_title); ?> →</a></h3>
                    <?php if ($sum=sca_summary($cp)): ?><p><?php echo esc_html($sum); ?></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
            </div>
        </section>
    <?php endif;
    } ?>

    <footer class="campaign-foot">
        <p class="campaign-routes">
            <a href="<?php echo esc_url($mod['hub_url']); ?>">Explore all related local activity →</a>
            <a href="<?php echo esc_url($campaigns_url); ?>">← Back to all campaigns</a>
        </p>
    </footer>
<?php endif; ?>
</div>
<?php endwhile; get_footer(); ?>
