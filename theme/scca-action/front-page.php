<?php
if(!function_exists('scca_config')){require get_theme_file_path('index.php');return;}
get_header();
$cfg=scca_config();
$today=scca_clock()->format('Y-m-d');
$lead=null;
if($cfg['lead'] && $cfg['from']<=$today && scca_open($cfg['lead']) && (!$cfg['until'] || $cfg['until']>=$today)){
    $lead=get_post($cfg['lead']);
} else {
    foreach(scca_records('scca_issue') as $candidate){
        if((int)$cfg['lead']!==$candidate->ID){$lead=$candidate;break;}
    }
}
$types=scca_types();
$week=scca_week();
$start=scca_clock()->modify('monday this week');
?>
<section class="hero"><div class="wrap lead">
<div class="pitch">
<div class="kicker"><?php echo $lead && scca_info($lead->ID,'sample')?'Staging example · ':''; ?>Sonoma County</div>
<h1><?php echo $lead?sca_title($lead):'Local environmental action starts here'; ?></h1>
<?php if($lead && scca_when($lead->ID))echo '<strong>'.esc_html(scca_when($lead->ID)).'</strong>'; ?>
<p><?php echo esc_html($cfg['intro']?:($lead?sca_summary($lead):'Follow local decisions, explore environmental issues and find ways to get involved with Sonoma County Conservation Action.')); ?></p>
<div class="calls">
<?php if($lead){$cta=scca_destination($lead->ID); ?>
<a class="scca-button" href="<?php echo esc_url($cta?$cta[0]:get_permalink($lead)); ?>"><?php echo esc_html($cta?preg_replace('/^\[Demo\] /','',$cta[1]):'View details'); ?> <span aria-hidden="true">→</span></a>
<?php if($cta)echo '<a href="'.esc_url(get_permalink($lead)).'">View details</a>';
}else echo '<a class="scca-button" href="#meetings">Meetings to Watch ↓</a>'; ?>
</div></div>
<div class="land"><?php if($lead && has_post_thumbnail($lead))echo get_the_post_thumbnail($lead,'large',['loading'=>'eager']);else{ ?><img src="<?php echo esc_url(get_theme_file_uri('river.svg')); ?>" alt="" width="740" height="520"><?php } ?></div>
</div></section>
<?php  ?>
<div class="wrap board">
<section id="meetings"><div class="sectionhead"><h2>Meetings to Watch</h2><a href="<?php echo esc_url(get_post_type_archive_link('scca_meeting')); ?>">All meetings →</a></div>
<p class="period"><?php echo esc_html($start->format('M j').' – '.$start->modify('+6 days')->format('M j, Y')); ?> · Pacific time</p>
<?php if(!$week)echo '<p>No upcoming selections posted for this week.</p>';foreach($week as $r)sca_row($r); ?>
</section>
<?php foreach($cfg['order'] as $kind){
    $type='scca_'.$kind;
    $rows=array_filter(scca_records($type,5),function($r) use ($lead){return !$lead || $lead->ID!==$r->ID;});
    if(!$rows)continue;
    printf('<section><div class="sectionhead"><h2>%s</h2><a href="%s">View all →</a></div>',esc_html($types[$type]),esc_url(get_post_type_archive_link($type)));
    foreach(array_slice($rows,0,4) as $r)sca_row($r);
    echo '</section>';
} ?>
</div>
<?php if($cfg['join']||$cfg['donate']){ ?><section class="support"><div class="wrap"><h2>Member support powers our work</h2><?php sca_support('join');sca_support('donate'); ?></div></section><?php }
if(is_page() && have_posts()){the_post();echo '<div class="reading wrap">';the_content();echo '</div>';}
get_footer();
