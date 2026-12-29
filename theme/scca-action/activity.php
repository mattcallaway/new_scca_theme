<?php
defined('ABSPATH') || exit;

function sca_topic_label($slug,$label){
    return ['ceqa'=>'CEQA','citybus'=>'CityBus','smart'=>'SMART'][$slug]??$label;
}
function sca_hub_request(){
    return function_exists('scca_activity_selection') && is_front_page() && ($_GET['scca_hub']??'')==='1';
}
function sca_hub_selection(){
    static $selection;
    if (isset($selection)) return $selection;
    $s=function_exists('scca_scope')?scca_scope(scca_selection_input()):scca_activity_selection($_GET,scca_activity_data());
    if ($s['topic']!=='') {
        $name=sca_topic_label($s['topic'],scca_activity_data()['topics'][$s['topic']]);
        $s['label']=$s['place']!==''?$name.' in '.scca_jurisdictions()[$s['place']]:$name;
    }
    return $selection=$s;
}
add_filter('pre_get_document_title',function($title){
    if (!is_front_page() || !function_exists('scca_scope') || (!sca_hub_request() && !isset($_GET['scca_place']) && !isset($_GET['scca_topic']))) return $title;
    $s=sca_hub_selection();
    return (!$s['valid']?'Selection unavailable':($s['label']?:'Local activity')).' | '.get_bloginfo('name');
});
add_action('wp',function(){
    if (!sca_hub_request()) return;
    remove_action('wp_head','rel_canonical');
    add_action('wp_head',function(){
        $s=sca_hub_selection();
        if ($s['valid']) printf('<link rel="canonical" href="%s">'."\n",esc_url(scca_activity_url($s['place'],$s['topic'],sca_hub_page())));
    });
});
function sca_hub_page(){
    return max(1,min(10000,(int)($_GET['scca_slice']??1)));
}
function sca_hub_picker($s,$full=false){
    $data=scca_activity_data();
    $target=$full?'local-activity':'local-finder';
    echo '<form class="local-picker" method="get" action="'.esc_url(home_url('/').'#'.$target).'">';
    if ($full) echo '<input type="hidden" name="scca_hub" value="1">';
    foreach (['place'=>['City, town or county','All jurisdictions',scca_jurisdictions()],'topic'=>['Issue','All issues',$data['topics']]] as $key=>$field) {
        echo '<label><span>'.esc_html($field[0]).'</span><select name="scca_'.$key.'"><option value="">'.esc_html($field[1]).'</option>';
        foreach ($field[2] as $slug=>$label) {
            printf('<option value="%s"%s>%s</option>',esc_attr($slug),selected($slug,$s[$key],false),esc_html($key==='topic'?sca_topic_label($slug,$label):$label));
        }
        echo '</select></label>';
    }
    echo '<button type="submit">Show updates</button></form>';
    if (!$s['valid'] || $s['place'] || $s['topic']) echo '<a class="clear-scope" href="'.esc_url($full?scca_activity_url():home_url('/#local-finder')).'">Clear both filters</a>';
}
function sca_hub_badge($r){
    $map=['post'=>'News','scca_item'=>'Agenda item','scca_action'=>'Action alert','scca_issue'=>'Issue background',
        'scca_event'=>'Event','scca_meeting'=>'Meeting'];
    $type=$map[$r['kind']]??'Update';
    $date=(string)($r['date']??'');
    if ($r['kind']==='scca_action') {
        $type.=' · Through';
        $date=scca_info($r['id'],'end');
    } elseif (!empty($r['number'])) $type.=' '.$r['number'];
    $dt=$date!==''?date_create_immutable($date,scca_clock()->getTimezone()):false;
    return $dt?$type.($r['kind']==='scca_action'?' ':' · ').$dt->format('M j, Y'):$type;
}
function sca_hub_row($r,$brief=false){
    $item=$r['kind']==='scca_item';
    $link=get_permalink($r['parent']?:$r['id']);
    if (function_exists('scca_public_link')) $link=scca_public_link($r['parent']?:$r['id'],sca_hub_selection(),$item?$r['id']:0);
    $heading=$brief?'h3':'h2';
    $text=wp_strip_all_tags(strip_shortcodes($r['text']),true);
    echo '<article class="activity-row" id="activity-'.intval($r['id']).'">';
    echo '<div class="activity-kind">'.esc_html(sca_hub_badge($r)).'</div>';
    if ($r['body']!=='') echo '<small>'.esc_html($r['body']).'</small>';
    echo '<'.$heading.'>';
    if (!$brief && !$item) echo '<a href="'.esc_url($link).'">'.esc_html($r['title']).'</a>';
    else echo esc_html($r['title']);
    echo '</'.$heading.'>';
    if ($item && !$brief && $r['date']<scca_clock()->format('Y-m-d')) {
        echo '<small>Past meeting · This summary describes the proposal at the time.</small>';
    }
    if ($text!=='') echo '<p>'.esc_html($item && !$brief?$text:wp_trim_words($text,$brief?23:45)).'</p>';
    if ($brief) {echo '</article>'; return;}
    if ($item) {
        if ($r['why']!=='') echo '<p><strong>Why it matters</strong><br>'.esc_html($r['why']).'</p>';
        if (function_exists('scca_item_alert') && ($alert=scca_item_alert($r,sca_hub_selection()))) {
            echo '<p><a href="'.esc_url(scca_public_link($alert['id'],sca_hub_selection())).'">'.esc_html($alert['title']).' →</a></p>';
        }
        if ($r['source'] && strpos(scca_info($r['parent'],'org_source_key'),'scca-demo:')!==0 && scca_link($r['source'])) echo '<a href="'.esc_url($r['source']).'">Source document ↗</a> · ';
        echo '<a href="'.esc_url($link).'">Meeting details →</a>';
    } else {
        $cta=$r['kind']==='scca_action'?scca_destination($r['id']):[];
        if ($cta) echo '<a class="btn" href="'.esc_url($cta[0]).'">'.esc_html($cta[1]).' →</a>';
        else echo '<a href="'.esc_url($link).'">Read '.esc_html($r['kind']==='post'?'article':'details').' →</a>';
    }
    echo '<div class="activity-links">';
    foreach ($r['places'] as $slug=>$label) echo '<a href="'.esc_url(scca_activity_url($slug)).'">'.esc_html($label).'</a>';
    foreach ($r['tags'] as $slug=>$label) echo '<a href="'.esc_url(scca_activity_url('',$slug)).'">'.esc_html(sca_topic_label($slug,$label)).'</a>';
    echo '</div></article>';
}
function sca_hub_empty($s){
    echo '<p>'.esc_html(!$s['valid']?'This selection is unavailable. Try a different place or issue.':
        ($s['label']?'No published updates yet for '.$s['label'].'.':'No tagged updates yet. Check the meetings calendar for local decisions.')).'</p>';
    if ($s['place'] && $s['topic']) {
        echo '<p><a href="'.esc_url(scca_activity_url($s['place'])).'">All issues here</a> · <a href="'.esc_url(scca_activity_url('',$s['topic'])).'">This issue countywide</a></p>';
    }
    if ($url=sca_local_page_url('city-county-board-calendar')) echo '<a href="'.esc_url($url).'">Full calendar · all issues →</a>';
}
function sca_hub_result($s){
    echo '<div id="local-result" aria-live="polite" aria-atomic="true" data-place="'.esc_attr($s['place']).'" data-topic="'.esc_attr($s['topic']).'">';
    $url=scca_activity_url($s['place'],$s['topic']);
    if ($s['alerts']) {
        $a=$s['alerts'][0];
        echo '<div class="activity-alert"><strong>'.esc_html(sca_hub_badge($a)).'</strong>';
        echo '<a href="'.esc_url(get_permalink($a['id'])).'">'.esc_html($a['title']).' →</a></div>';
    }
    $row=$s['recent'][0]??$s['upcoming'][0]??null;
    foreach ($s['recent'] as $candidate) {
        if (in_array($candidate['kind'],['post','scca_item'],true)) {
            $row=$candidate;
            break;
        }
    }
    if ($s['upcoming'] && $row['id']!==$s['upcoming'][0]['id']) {
        $next=$s['upcoming'][0];
        echo '<p class="local-next"><strong>Coming up · '.esc_html($next['date']).'</strong><br><a href="'.esc_url($url).'">'.esc_html($next['title']).'</a></p>';
    }
    if ($row) sca_hub_row($row,true);
    elseif (!$s['alerts']) sca_hub_empty($s);
    if ($s['valid']) {
        $label=($row || $s['alerts']?'Read more':'View all activity').($s['label']?' · '.$s['label']:'');
        echo '<a class="more" aria-label="'.esc_attr($label).'" href="'.esc_url($url).'">'.($row || $s['alerts']?'Read more':'View all activity').' →</a>';
    }
    echo '</div>';
}
function sca_hub_full(){
    $s=sca_hub_selection();
    $page=sca_hub_page();
    $url=scca_activity_url($s['place'],$s['topic']);
    echo '<div class="wrap local-hub" id="local-activity"><header><a href="'.esc_url(function_exists('scca_return_args')?add_query_arg(scca_return_args($s),home_url('/#local-finder')):home_url('/#local-finder')).'">← Home</a><div class="ey">Local activity</div>';
    echo '<h1>'.esc_html(!$s['valid']?'Selection unavailable':($s['label']?:'Across Sonoma County')).'</h1></header>';
    sca_hub_picker($s,true);
    echo '<div class="hub-layout"><div>';
    if ($s['valid'] && $s['topic']!=='' && function_exists('scca_related_campaigns')) {
        $rel=scca_related_campaigns(0,$s['topic']);
        if ($rel) {
            echo '<section class="campaign-callout related-campaigns"><h2>'.(count($rel)===1?'Related campaign':'Related campaigns').'</h2>';
            foreach ($rel as $cp) {
                echo '<p><strong><a href="'.esc_url(get_permalink($cp->ID)).'">'.esc_html($cp->post_title).' →</a></strong>';
                if ($sum=sca_summary($cp)) echo '<br>'.esc_html($sum);
                echo '</p>';
            }
            echo '</section>';
        }
    }
    $all=array_merge($s['alerts'],$s['upcoming'],$s['recent']);
    $total=count($all);
    if ($total) echo '<p>'.intval($total).' published updates · '.count($s['groups']??[]).' upcoming meetings</p>';
    $slice=array_slice($all,($page-1)*10,10);
    if (!$total) sca_hub_empty($s);
    elseif (!$slice) echo '<p><a href="'.esc_url($url).'">Return to the first page</a></p>';
    else {
        $prior='';
        foreach ($slice as $row) {
            $label=$row['kind']==='scca_action'?'Take action':(in_array($row,$s['upcoming'],true)?'On the calendar':'Recent activity');
            if ($label!==$prior) echo '<div class="hub-divider">'.esc_html($label).'</div>';
            $prior=$label;
            sca_hub_row($row);
        }
        if ($total>10) {
            echo '<nav class="hub-pager" aria-label="Activity pages">';
            if ($page>1) echo '<a href="'.esc_url(scca_activity_url($s['place'],$s['topic'],$page-1)).'">← Previous</a>';
            echo '<span>Page '.$page.' of '.intval(ceil($total/10)).'</span>';
            if ($page*10<$total) echo '<a href="'.esc_url(scca_activity_url($s['place'],$s['topic'],$page+1)).'">Next →</a>';
            echo '</nav>';
        }
    }
    echo '</div><aside><h2>Keep exploring</h2>';
    if ($s['place']) echo '<a href="'.esc_url(scca_activity_url($s['place'])).'">All '.esc_html(scca_jurisdictions()[$s['place']]).' activity</a>';
    if ($s['topic'] && $s['place']) echo '<a href="'.esc_url(scca_activity_url('',$s['topic'])).'">'.esc_html(sca_topic_label($s['topic'],scca_activity_data()['topics'][$s['topic']])).' across the county</a>';
    echo '<a href="'.esc_url(scca_activity_url()).'">All places and issues</a>';
    if ($cal=sca_local_page_url('city-county-board-calendar')) echo '<a href="'.esc_url($cal).'">Full calendar · all issues →</a>';
    if ($join=sca_local_page_url('get-involved')) echo '<a href="'.esc_url($join).'">Volunteer with SCCA →</a>';
    echo '</aside></div></div>';
}

// Return only a fresh public summary when changing either picker.
add_action('template_redirect',function(){
    if (!is_front_page() || !function_exists('scca_activity_selection') || ($_GET['scca_panel']??'')!=='activity') return;
    nocache_headers();
    header('Content-Type: text/html; charset=UTF-8');
    sca_hub_result(sca_hub_selection());
    exit;
},2);

add_filter('the_content',function($html){
    if (!function_exists('scca_activity_places') || !is_singular(['post','scca_meeting','scca_event','scca_action','scca_issue'])
        || !is_main_query() || !in_the_loop() || post_password_required() || is_feed() || is_admin()) return $html;
    $post=get_post();
    $places=scca_activity_places($post);
    $tags=scca_activity_terms($post->ID,'scca_issue_tag');
    if (!$places && !$tags) return $html;
    $links=[];
    foreach ($places as $slug=>$name) $links[]='<a href="'.esc_url(scca_activity_url($slug)).'">'.esc_html($name).'</a>';
    foreach ($tags as $slug=>$name) $links[]='<a href="'.esc_url(scca_activity_url('',$slug)).'">'.esc_html(sca_topic_label($slug,$name)).'</a>';
    return $html.'<nav aria-label="Related activity"><strong>Explore local activity</strong><p>'.implode(' · ',$links).'</p></nav>';
},40);
