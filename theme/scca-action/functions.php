<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    foreach(['title-tag','post-thumbnails','responsive-embeds','wp-block-styles','align-wide','custom-logo','automatic-feed-links'] as $support)add_theme_support($support);
    register_nav_menu('primary','Primary navigation');
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('scca-action',get_stylesheet_uri(),[],wp_get_theme()->get('Version'));
    wp_enqueue_style("scca-hybrid",get_theme_file_uri("hybrid.css"),["scca-action"],wp_get_theme()->get("Version"));
    wp_enqueue_script('scca-toggle',get_theme_file_uri('menu.js'),[],wp_get_theme()->get('Version'),true);
});
function sca_nav(){
    if (function_exists('scca_scope')) { sca_task_nav(); return; }
    if(has_nav_menu('primary'))wp_nav_menu(['theme_location'=>'primary','container'=>false,'depth'=>0]);
    elseif(function_exists('scca_types')){
        echo '<ul>';
        foreach(scca_types() as $type=>$label)printf('<li><a href="%s">%s</a></li>',esc_url(get_post_type_archive_link($type)),esc_html($label));
        echo '</ul>';
    }else wp_page_menu(['depth'=>1,'show_home'=>true]);
}
function sca_support($name){
    $cfg=function_exists('scca_config')?scca_config():[];
    if($name==='donate' && empty($cfg[$name]))$cfg[$name]=sca_local_page_url('donate');
    if(!empty($cfg[$name]))printf('<a class="%s" href="%s">%s</a>',$name==='donate'?'scca-button':'renew',esc_url($cfg[$name]),$name==='donate'?'Donate':'Join or renew');
}
function sca_summary($r){
    return wp_trim_words(wp_strip_all_tags(strip_shortcodes($r->post_excerpt?:$r->post_content)),32);
}
function sca_title($r){
    $title=get_the_title($r);
    return esc_html(strpos($title,'[Demo] ')===0?substr($title,7):$title);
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

function sca_label($key){
    if(!function_exists('scca_labels')) return get_bloginfo('name');
    return scca_config()['labels'][$key]??scca_labels()[$key];
}
function sca_directory(){
    $pages=['board'=>['scca-board-staff','Board & Staff'],'history'=>['about-us/scca-history','History'],'land'=>['land-acknowledgement','Land Acknowledgment'],'contact'=>['contact-us','Contact']];
    foreach(['news','board','history','land','contact'] as $k){
        $id=scca_config()['slots'][$k]??0;
        if(scca_eligible($id)) printf('<a href="%s">%s</a>',esc_url(get_permalink($id)),esc_html(get_the_title($id)));
        elseif(!$id && isset($pages[$k]) && ($href=sca_local_page_url($pages[$k][0])))
            printf('<a href="%s">%s</a>',esc_url($href),esc_html($pages[$k][1]));
    }
}
function sca_preview_content(){
    if (!function_exists('wp_get_environment_type') || !function_exists('scca_placeholder') || !scca_placeholder()) return false;
    $home=strtolower((string)wp_parse_url(home_url('/'),PHP_URL_HOST));
    $site=strtolower((string)wp_parse_url(site_url('/'),PHP_URL_HOST));
    if ($home==='' || $home!==$site || preg_match('/(?:^|\.)scconservationaction\.org\.?$/D',$home)) return false;
    $test_environment=in_array(wp_get_environment_type(),['local','development','staging'],true);
    $marker=__DIR__.'/staging-preview.php';
    if(is_file($marker)){
        $host=require $marker;
        return $host===$home && ($test_environment || (function_exists('scca_desk_demo_allowed') && scca_desk_demo_allowed()));
    }
    return $test_environment;
}
function sca_lorem(){
    if(sca_preview_content()) echo '<p class="placeholder"><small>Placeholder</small> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>';
}
function sca_slot($key,$fallback=''){
    $id=scca_config()['slots'][$key]??0;
    if(scca_eligible($id))return get_post($id);
    return $fallback?(scca_records($fallback,1)[0]??null):null;
}
function sca_cta($r,$class='more'){
    $cta=scca_destination($r->ID);
    $url=$cta?$cta[0]:get_permalink($r);
    printf('<a class="%s" href="%s">%s →</a>',esc_attr($class),esc_url($url),esc_html($cta?$cta[1]:sca_label('more')));
}
function sca_copy($r){
    if(!$r || !sca_summary($r)){sca_lorem();return;}
    echo '<p>'.esc_html(sca_summary($r)).'</p>';
}
add_filter('the_content',function($content){
    if(is_singular() && in_the_loop() && is_main_query() && !post_password_required() && trim(get_post_field('post_content',get_the_ID()))===''){
        ob_start();sca_lorem();$content.=ob_get_clean();
    }
    return $content;
});

add_filter('the_content',function($content){
    if(!function_exists('scca_slots') || !is_page() || !in_the_loop() || !is_main_query() || post_password_required()
        || get_the_ID()!==(int)(scca_config()['slots']['news']??0))return $content;
    $items=get_posts(['posts_per_page'=>10,'has_password'=>false,'meta_query'=>[['key'=>'_scca_original','compare'=>'NOT EXISTS'],['key'=>'_scca_original','value'=>''],'relation'=>'OR']]);
    $links='';
    foreach($items as $item){
        if($item->post_name==='hello-world' && $item->post_title==='Hello world!') continue;
        $links.='<li><a href="'.esc_url(get_permalink($item)).'">'.sca_title($item).'</a></li>';
    }
    return ($links?'<h2>Recent posts</h2><ul>'.$links.'</ul>':'').'<label>Filter this archive <input type="search" id="scca-filter"></label><div id="scca-stories">'.$content.'</div>';
},20);

function sca_recovery_links(){
    $news=function_exists('scca_eligible') ? sca_slot('news') : null;
    $category=get_category_by_slug('news');
    $url=$news ? get_permalink($news) : ($category ? get_category_link($category) : '');
    if(!$url || is_wp_error($url))$url=get_post_type_archive_link('post');
    echo '<p><a href="'.esc_url(home_url('/')).'">Home</a>';
    if($url && $url!==home_url('/'))echo ' · <a href="'.esc_url($url).'">News</a>';
    echo '</p>';
}

// Some builder templates call wp_footer() without loading theme footer.php.
function sca_render_footer_once(){
    static $rendered=false;
    if($rendered || is_admin())return;
    $rendered=true;
    get_template_part('footer','content');
}
add_action('wp_footer','sca_render_footer_once',1);

// Register the historic location before Nimble schedules its rendering hooks.
add_action('wp',function(){
    if(is_page(4663) && current_user_can('manage_options') && sca_preview_content()
        && !post_password_required() && function_exists('Nimble\\register_location')){
        \Nimble\register_location('__before_main_wrapper',array('priority'=>10));
    }
});

function sca_local_page_url($path){
    $page=get_page_by_path($path);
    return $page && $page->post_status==='publish' && !$page->post_password
        && (!function_exists('scca_test_only') || !scca_test_only($page->ID)) ? get_permalink($page) : '';
}
function sca_has_photo($id){
    $thumb=get_post_thumbnail_id($id);
    if(!$thumb) return false;
    $file=get_attached_file($thumb);
    return $file && is_file($file);
}

// The legacy widget lists an entire calendar week, including elapsed days.
function sca_week_context($markup,$today){
    preg_match_all('~\b(\d{1,2})/(\d{1,2})/(\d{4})\b~',wp_strip_all_tags($markup),$dates,PREG_SET_ORDER);
    if(!$dates)return 'Weekly calendar';
    foreach($dates as $parts){
        if(!checkdate((int)$parts[1],(int)$parts[2],(int)$parts[3]) ||
            sprintf('%04d-%02d-%02d',$parts[3],$parts[1],$parts[2]) >= $today)return 'This week';
    }
    return 'Earlier this week';
}

if(is_admin() && sca_preview_content() && is_file(__DIR__.'/visitor-preview.php')){
    require_once __DIR__.'/visitor-preview.php';
}

require_once __DIR__.'/activity.php';
add_action('wp_enqueue_scripts',function(){
    if (!function_exists('scca_activity_selection') || !is_front_page()) return;
    wp_enqueue_style('scca-local',get_theme_file_uri('activity.css'),['scca-hybrid'],wp_get_theme()->get('Version'));
    wp_enqueue_script('scca-local',get_theme_file_uri('activity.js'),[],wp_get_theme()->get('Version'),true);
});

require_once __DIR__.'/public.php';
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('scca-public',get_theme_file_uri('public.css'),['scca-hybrid'],wp_get_theme()->get('Version'));},30);
