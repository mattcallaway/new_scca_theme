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

if($lead && $history && $history->ID === $lead->ID)$history=null;
if (current_user_can('manage_options') && !function_exists('scca_scope')) echo '<p class="wrap">Install SCCA Site Core 0.4 to enable local activity.</p>';
if (function_exists('scca_scope')) sca_public_home(sca_hub_selection(),$lead,$news,$action,$org,$history,$archive);
else {
    echo '<div class="wrap reading"><h1>'.esc_html(get_bloginfo('name')).'</h1>';
    if ($lead) sca_row($lead);
    foreach ($news as $story) sca_row($story);
    echo '</div>';
}
get_footer();
