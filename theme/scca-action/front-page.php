<?php
if(!function_exists('scca_slots')){require get_theme_file_path('index.php');return;}
$finder=function_exists('scca_activity_selection') && function_exists('sca_hub_home');
if ($finder && sca_hub_request()) {
    get_header();
    sca_hub_full();
    get_footer();
    return;
}
$sca_calendar=get_page_by_path('city-county-board-calendar');
$sca_calendar_url=$sca_calendar && $sca_calendar->post_status==='publish' && !$sca_calendar->post_password
    ? get_permalink($sca_calendar) : false;
get_header();
$c=scca_config();
$today=scca_clock()->format('Y-m-d');
$chosen=$c['lead'] && scca_eligible($c['lead']) && $c['from']<=$today && (!$c['until'] || $today<=$c['until']);
$lead=$chosen?get_post($c['lead']):null;
if(!$lead)foreach(scca_records('scca_issue') as $issue)if($issue->ID!=(int)$c['lead']){$lead=$issue;break;}
$news=get_posts(['posts_per_page'=>6,'has_password'=>false,'post__not_in'=>array_filter([(int)$c['lead'],(int)get_option('page_on_front')])]);
$news=array_values(array_filter($news,function($post){
    return !($post->post_name==='hello-world' && $post->post_title==='Hello world!');
}));
// Ordinary posts have no reliable event deadline. Keep them in dated news.
$action=sca_slot('action','scca_action');
$org=sca_slot('organize','scca_partner');
$history=sca_slot('history');
$archive=sca_slot('news');
$show=sca_preview_content();
if ($finder) {
    if (empty($c['slots']['action'])) $action=null;
    if (empty($c['slots']['organize'])) $org=null;
}
// Use an explicitly assigned history item only. Keep participation slots independent.
if(!$lead && $history && $history->ID !== (int)$c['lead'])$lead=$history;
if($lead && $history && $history->ID === $lead->ID)$history=null;
$study=false;
$comment_url=$volunteer_url='';
if($show && is_file(__DIR__.'/study-train.webp')){
    if(!$lead && empty($c['lead'])){
        $story=get_page_by_path('smart-gives-the-green-light-to-a-geyserville-station',OBJECT,'post');
        if($story && $story->post_status==='publish' && !$story->post_password){
            $lead=$story;
            $study=true;
        }
    }
    if(!$finder && !$action && empty($c['slots']['action']))$comment_url='https://www.srcity.org/3360/Participate-in-Public-Meetings';
    if(!$finder && !$org && empty($c['slots']['organize']))$volunteer_url=sca_local_page_url('get-involved');
}
$placed=wp_list_pluck(array_filter([$lead,$history,$action,$org]),'ID');
$news=array_filter($news,function($post)use($placed){
    return !in_array($post->ID,$placed,true);
});
$meetings=array_filter(scca_records('scca_meeting'),function($r){return scca_info($r->ID,'watch');});
?>
<div class="wrap hybrid">
<?php if(current_user_can('manage_options') && !$lead): ?>
<p class="setup-note"><a href="<?php echo esc_url(admin_url('admin.php?page=scca')); ?>">Set up the homepage</a> · Choose a published page or check the starter import report. Only administrators see this message.</p>
<?php endif; ?>
<div class="deck">
<section class="lead">
<?php if($study): ?>
<div class="ey">North County / Transit · <?php echo esc_html(get_the_date('M j, Y',$lead)); ?></div>
<h1><a href="<?php echo esc_url(get_permalink($lead)); ?>">What’s next for a SMART station in Geyserville?</a></h1>
<p>SMART approved planning for a station near Highway 128 and Remmel Road. Construction still needs funding and a separate go-ahead.</p>
<?php else: ?>
<div class="ey"><?php echo esc_html($lead && scca_info($lead->ID,'credit')?scca_info($lead->ID,'credit'):sca_label('eyebrow')); ?></div>
<h1><?php if($lead)printf('<a href="%s">%s</a>',esc_url(get_permalink($lead)),sca_title($lead));else echo esc_html($show?'Lorem ipsum dolor sit amet':get_bloginfo('name')); ?></h1>
<?php if($lead && scca_when($lead->ID))echo '<strong>'.esc_html(scca_when($lead->ID)).'</strong>';
if($chosen && $c['intro'])echo '<p>'.esc_html($c['intro']).'</p>';elseif($lead || $show)sca_copy($lead);
else { ?><p>Browse recent reporting and local government decisions.</p>
<a href="#meetings">Government decisions →</a><?php } ?>
<?php endif; ?>
<div class="shortcut">
<?php if($finder): ?><a class="btn" href="#meetings">Meetings to Watch ↓</a><?php endif; ?>
<?php if($comment_url): ?><a class="btn" href="<?php echo esc_url($comment_url); ?>">City comments →</a><?php endif; ?>
<?php if($volunteer_url): ?><a class="more" href="<?php echo esc_url($volunteer_url); ?>">Volunteer →</a><?php endif; ?><?php if($action)sca_cta($action,'btn');if($org)sca_cta($org); ?></div>
</section>
<div class="visual"><?php if($study): ?>
<figure><img src="<?php echo esc_url(get_theme_file_uri('study-train.webp')); ?>" alt="SMART train at a station platform" fetchpriority="high"><figcaption>Sonoma-Marin Area Rail Transit · SCCA archives</figcaption></figure>
<a class="more" href="<?php echo esc_url(get_permalink($lead)); ?>">Read the full station update →</a>
<?php elseif($lead):echo get_the_post_thumbnail($lead,'large',['loading'=>'eager']);sca_cta($lead);endif; ?></div>
<div class="act">
<?php if ($finder) sca_hub_home(); ?>
<?php foreach(['action'=>$action,'organize'=>$org] as $key=>$r):
if(!$r && (!$show || $finder))continue; ?>
<section class="<?php echo $key==='action'?'participate':'org'; ?>">
<div class="ey"><?php echo esc_html(sca_label($key)); ?></div>
<?php if($key==='action' && $comment_url): ?>
<h2>Speak at Santa Rosa City Council</h2><p>Choose an agenda item, explain how it affects your neighborhood and tell the council what you want changed.</p>
<a class="btn" href="<?php echo esc_url($comment_url); ?>">Santa Rosa comments →</a>
<?php elseif($key==='organize' && $volunteer_url): ?>
<h2>Be a local watchdog</h2>
<div class="people"><?php foreach(['p2','p6','p7'] as $pic)printf('<img src="%s" alt="">',esc_url(get_theme_file_uri('study-'.$pic.'.webp'))); ?></div>
<p>Follow a board or commission, staff an outreach table or help run a community event.</p>
<a class="more" href="<?php echo esc_url($volunteer_url); ?>">Find a volunteer role →</a>
<?php else:
if($r){printf('<h2><a href="%s">%s</a></h2>',esc_url(get_permalink($r)),sca_title($r));
echo get_the_post_thumbnail($r,'medium');
if(scca_info($r->ID,'end')) echo '<strong>Through '.esc_html(scca_info($r->ID,'end')).' PT</strong>';}
sca_copy($r);if($r)sca_cta($r,$key==='action'?'btn':'more');endif; ?>
</section><?php endforeach; ?>
<?php if ($finder && ($join=sca_local_page_url('get-involved'))): ?><p class="local-join"><a href="<?php echo esc_url($join); ?>">Volunteer with SCCA →</a></p><?php endif; ?>
</div>
<section class="dec" id="meetings"><div class="ey">Pacific time</div><h2><?php echo esc_html($meetings ? sca_label('decisions') : 'Meetings to Watch'); ?></h2>
<?php
// Render the restored widget in the decision column when no staff picks exist.
$weekly='';
if(!$meetings && shortcode_exists('mid_meetings_this_week')){
    $weekly=trim(do_shortcode('[mid_meetings_this_week]'));
}
if($weekly!=='' || $meetings){
    add_filter('pre_do_shortcode_tag',function($result,$tag){
        return $tag==='mid_meetings_this_week' && $result===false ? '' : $result;
    },10,2);
}
if(!$meetings && $show){
    echo '<p class="sample-note">Layout preview · No selected meetings</p>';
    foreach(['Lorem ipsum dolor sit amet','Consectetur adipiscing elit','Sed do eiusmod tempor'] as $sample){
        echo '<div class="date"><strong><i>DATE</i>—</strong><div><b>'.esc_html($sample).'</b><small>Placeholder · Time pending</small></div></div>';
    }
}
if($weekly!==''){
    echo '<details class="weekly-list"><summary>'.esc_html(sca_week_context($weekly,$today)).'</summary>'.$weekly.'</details>';
}elseif(!$meetings){
    if(!$show)echo '<p>No upcoming selections. Check the official calendars for agendas and changes.</p>';
    echo '<p><a href="https://sonoma-county.legistar.com/Calendar.aspx">Sonoma County calendar ↗</a></p><p><a href="https://www.srcity.org/1375/Council-Meeting-Agendas-Minutes-Videos">Santa Rosa council agendas ↗</a></p>';
}
foreach(array_slice($meetings,0,4) as $r):
$when=new DateTimeImmutable(scca_info($r->ID,'date'),new DateTimeZone('America/Los_Angeles')); ?>
<div class="date"><strong><i><?php echo esc_html(strtoupper($when->format('M'))); ?></i><?php echo esc_html($when->format('j')); ?></strong>
<div><a href="<?php the_permalink($r); ?>"><?php echo sca_title($r); ?> →</a>
<small><?php echo esc_html($when->format('Y').' · '.(scca_info($r->ID,'time')?:'Time pending')); ?></small>
<p><?php echo esc_html(scca_info($r->ID,'item')?:sca_summary($r)); ?></p>
<?php if($why=scca_info($r->ID,'why'))echo '<p>'.esc_html($why).'</p>';
if($src=scca_info($r->ID,'source'))echo '<a href="'.esc_url($src).'">Agenda ↗</a> ';
if(scca_destination($r->ID))sca_cta($r); ?></div></div>
<?php endforeach; ?>

<a class="more" href="<?php echo esc_url($sca_calendar_url ?: get_post_type_archive_link('scca_meeting')); ?>"><?php echo esc_html(sca_label('calendar')); ?> →</a></section>
</div>
<?php if($news || $show || $archive): ?>
<section class="stream"><div class="row"><h2><?php echo esc_html(sca_label('news')); ?></h2>
<?php $news_url=$archive ? get_permalink($archive) : '';
if(!$news_url && empty($c['slots']['news']) && ($cat=get_category_by_slug('news')))$news_url=get_category_link($cat);
if($news_url && !is_wp_error($news_url))printf('<a href="%s">All news →</a>',esc_url($news_url)); ?></div>
<div class="cols"><?php if(!$news && $show)sca_lorem();foreach(array_slice($news,0,3) as $r){
printf('<article class="story">%s<small>%s</small><h3><a href="%s">%s</a></h3></article>',get_the_post_thumbnail($r,'thumbnail'),esc_html(get_the_date('F j, Y',$r)),esc_url(scca_info($r->ID,'original')?:get_permalink($r)),sca_title($r));
} ?></div></section><?php endif; ?>
<?php if($history || $show): ?><section class="past"><?php if($history)echo get_the_post_thumbnail($history,'medium_large'); ?><div><div class="ey"><?php echo esc_html(sca_label('history')); ?></div>
<?php if($history)echo '<h2>'.sca_title($history).'</h2>';sca_copy($history);if($history)sca_cta($history); ?></div></section><?php endif; ?>
<div class="lower">
<?php foreach($c['order'] as $kind){
    $type='scca_'.$kind;
    $rows=array_filter(scca_records($type,6),function($r)use($lead,$action,$org){return !in_array($r->ID,wp_list_pluck(array_filter([$lead,$action,$org]),'ID'),true);});
    if(!$rows && (!$show || ($kind==='action' && $action)))continue;
    printf('<section><div class="sectionhead"><h2>%s</h2><a href="%s">View all →</a></div>',esc_html(scca_types()[$type]),esc_url(get_post_type_archive_link($type)));
    if(!$rows)sca_lorem();
    foreach(array_slice($rows,0,3) as $r)sca_row($r);
    echo '</section>';
} ?>
</div>
<?php if(is_page() && have_posts()){the_post();if(trim(get_the_content()))the_content();} ?>
</div>
<?php get_footer(); ?>
