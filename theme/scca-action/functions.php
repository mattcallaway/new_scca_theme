<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    foreach(['title-tag','post-thumbnails','responsive-embeds','wp-block-styles','align-wide','custom-logo','automatic-feed-links'] as $support)add_theme_support($support);
    register_nav_menu('primary','Primary navigation');
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('scca-action',get_stylesheet_uri(),[],wp_get_theme()->get('Version'));
    wp_enqueue_script('scca-toggle',get_theme_file_uri('menu.js'),[],'0.1.0',true);
});
function sca_nav(){
    if(has_nav_menu('primary'))wp_nav_menu(['theme_location'=>'primary','container'=>false,'depth'=>1]);
    elseif(function_exists('scca_types')){
        echo '<ul>';
        foreach(scca_types() as $type=>$label)printf('<li><a href="%s">%s</a></li>',esc_url(get_post_type_archive_link($type)),esc_html($label));
        echo '</ul>';
    }else wp_page_menu(['depth'=>1,'show_home'=>true]);
}
function sca_support($name){
    $cfg=function_exists('scca_config')?scca_config():[];
    if(!empty($cfg[$name]))printf('<a class="%s" href="%s">%s</a>',$name==='donate'?'scca-button':'renew',esc_url($cfg[$name]),$name==='donate'?'Donate':'Join or renew');
}
function sca_summary($r){
    return wp_trim_words(wp_strip_all_tags(strip_shortcodes($r->post_excerpt?:$r->post_content)),32);
}
function sca_title($r){
    $title=get_the_title($r);
    return esc_html(str_starts_with($title,'[Demo] ')?substr($title,7):$title);
}
function sca_row($r){
    $id=$r->ID;
    echo '<article class="entry">';
    if($when=scca_when($id))echo '<div class="when">'.esc_html($when).'</div>';
    if(scca_info($id,'sample'))echo '<small>Staging example</small>';
    echo '<h3><a href="'.esc_url(get_permalink($r)).'">'.sca_title($r).'</a></h3>';
    if($item=scca_info($id,'item'))echo '<strong>'.esc_html($item).'</strong>';
    echo '<p>'.esc_html(sca_summary($r)).'</p>';
    if($why=scca_info($id,'why'))echo '<p>'.esc_html($why).'</p>';
    $issue=(int)scca_info($id,'issue');
    if($issue && $r->post_type==='scca_meeting' && scca_open($issue))echo '<a href="'.esc_url(get_permalink($issue)).'">Issue background</a> ';
    if($url=scca_info($id,'source'))echo '<a href="'.esc_url($url).'">Official agenda</a> ';
    if($cta=scca_destination($id))echo '<a href="'.esc_url($cta[0]).'">'.esc_html($cta[1]).' →</a>';
    echo '</article>';
}
