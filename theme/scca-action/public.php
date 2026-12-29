<?php
defined('ABSPATH') || exit;

function sca_link_to($url,$label,$class=''){
    if ($url && !is_wp_error($url)) printf('<a href="%s" class="%s">%s</a>',esc_url($url),esc_attr($class),esc_html($label));
}

// Reuse the assigned menu as a route directory. Never rewrite stored menu items.
function sca_routes(){
    static $routes;
    if (isset($routes)) return $routes;
    $routes=[];
    $location=get_nav_menu_locations()['primary']??0;
    foreach ($location?(wp_get_nav_menu_items($location)?:[]):[] as $entry) {
        if ($entry->type==='post_type' && function_exists('scca_eligible') && !scca_eligible($entry->object_id)) continue;
        if (!$entry->url || $entry->url==='#') continue;
        $title=wp_strip_all_tags($entry->title);
        $routes[$title]=$entry->url;
    }
    return $routes;
}
function sca_route($label,$slug=''){
    foreach (sca_routes() as $key=>$url) if (!strcasecmp($key,$label)) return $url;
    return $slug?sca_local_page_url($slug):'';
}
function sca_utilities(){
    sca_link_to(sca_local_page_url('news')?:sca_route('News','news'),'News');
    foreach (['Elections'=>'elections','Contact Us'=>'contact-us'] as $name=>$slug)
        sca_link_to(sca_route($name,$slug),$name);
    sca_support('join');
}
function sca_task_nav(){
    $home=home_url('/');
    $groups=[
        'Take Action'=>[get_post_type_archive_link('scca_action'),[]],
        'Meetings'=>[$home.'#meetings',[
            'Full government calendar'=>sca_local_page_url('city-county-board-calendar'),
            'SCCA meeting archive'=>get_post_type_archive_link('scca_meeting'),
            'Find by place'=>$home.'#local-finder']],
        'Issues'=>[scca_activity_url(),['Issue background'=>get_post_type_archive_link('scca_issue')]],
        'Campaigns'=>[sca_route('Campaigns','campaigns')?:get_post_type_archive_link('scca_issue'),function_exists('scca_campaigns_config')?(function(){
            $sub=[];
            $cfg=scca_campaigns_config();
            $ids=$cfg['featured']?:array_map(function($p){return $p->ID;},scca_records('scca_issue'));
            foreach ($ids as $cid) {
                if (get_post_type($cid)==='scca_issue' && scca_open($cid)) $sub[get_the_title($cid)]=get_permalink($cid);
            }
            return $sub;
        })():[]],
        'Get Involved'=>[sca_route('Get Involved','get-involved')?:get_post_type_archive_link('scca_event'),[
            'Events'=>sca_route('Events','events')?:get_post_type_archive_link('scca_event'),
            'Coalitions'=>sca_route('Coalitions','resources/coalitions'),
            'Join or renew'=>scca_config()['join']??'']],
        'About'=>[sca_route('About Us','about-us')?:$home.'#scca-about',[]]
    ];
    $known=[$home];
    foreach ($groups as $g) $known=array_merge($known,[$g[0]],array_values($g[1]));
    foreach (sca_routes() as $label=>$url) {
        if (in_array($url,$known,true)) continue;
        $group='About';
        if (preg_match('/campaign|forest|toxic|creek|plastic|turf|victor|elect|water quality/i',$label)) $group='Campaigns';
        elseif (preg_match('/team|volunteer|partner|coalition|organization|support|renew/i',$label)) $group='Get Involved';
        elseif (preg_match('/government|agenda|calendar/i',$label)) $group='Meetings';
        elseif (preg_match('/health|environment/i',$label)) $group='Issues';
        elseif (preg_match('/petition|comment|action/i',$label)) $group='Take Action';
        $groups[$group][1][$label]=$url;
    }
    echo '<ul>';
    foreach ($groups as $name=>$g) {
        $children=array_filter($g[1]);
        echo $children?'<li class="menu-item menu-item-has-children">':'<li class="menu-item">';
        sca_link_to($g[0],$name);
        if ($children) {
            echo '<ul class="sub-menu">';
            foreach ($children as $label=>$url) {echo '<li>';sca_link_to($url,$label);echo '</li>';}
            echo '</ul>';
        }
        echo '</li>';
    }
    echo '</ul>';
}

function sca_public_home($s,$lead,$news,$action,$org,$history,$archive){
    $cfg=scca_config();
    $local=$s['filtered'];
    $types=$s['by_type'];
    $featured=null;
    $alert=$s['alerts'][0]??null;
    $preview=!$local && sca_preview_content();
    if ($local) {
        $lead=$org=$action=$history=null;
        $featured=$alert??$s['upcoming'][0]??$s['recent'][0]??null;
        $news=array_filter(array_map('get_post',array_keys($types['post']??[])));
    } else {
        if (!$action && $alert) $action=get_post($alert['id']);
        if (!$action) $action=scca_records('scca_action',1)[0]??null;
        if (!$lead && $action && $action->post_type==='scca_action') $lead=$action;
    }
    $used=[];
    $id=$featured?($featured['parent']?:$featured['id']):($lead->ID??0);
    if ($id) $used[$id]=true;
    $scope=$s['label']?:($local?'Selection unavailable':'Across Sonoma County');
    $link=$id?scca_public_link($id,$s,!empty($featured['parent'])?$featured['id']:0):'';
    $isAlert=$id && get_post_type($id)==='scca_action';
    $photo=$id && !$featured && sca_has_photo($id)?get_the_post_thumbnail($id,'large',['loading'=>'eager','fetchpriority'=>'high']):'';
    $train=!$photo && $preview && $lead && $lead->post_name==='smart-gives-the-green-light-to-a-geyserville-station' && is_file(__DIR__.'/study-train.webp');
    if ($train)
        $photo='<img src="'.esc_url(get_theme_file_uri('study-train.webp')).'" alt="SMART train at a station platform">';
    echo '<div class="wrap public-home'.($local?' scoped':'').'">';
    if ($preview) echo '<div class="preview-label">Staging preview · test content may be visible</div>';
    $chosen=(int)$cfg['lead'];
    if (!$local && $chosen && get_post_type($chosen)==='scca_meeting' && get_post_status($chosen)==='publish'
        && !get_post_field('post_password',$chosen) && !scca_test_only($chosen) && !scca_info($chosen,'paused')
        && $cfg['from']<=scca_clock()->format('Y-m-d') && (!$cfg['until'] || $cfg['until']>=scca_clock()->format('Y-m-d'))
        && scca_info($chosen,'date')>=scca_clock()->format('Y-m-d') && in_array(scca_info($chosen,'org_status'),['changed','cancelled'],true)) {
        echo '<aside class="priority"><strong>Meeting '.esc_html(scca_info($chosen,'org_status')).'</strong> ';
        sca_link_to(get_permalink($chosen),get_the_title($chosen).' →');echo '</aside>';
    } elseif ($action && $action->ID!==$id && $action->post_type==='scca_action' && ($act_end=scca_info($action->ID,'end'))!=='' && $act_end<=scca_clock()->modify('+7 days')->format('Y-m-d')) {
        $used[$action->ID]=true;
        $end_dt=date_create_immutable($act_end);
        echo '<aside class="priority"><strong>Take action'.($end_dt?' · through '.esc_html($end_dt->format('M j, Y')):'').'</strong> ';
        sca_link_to(get_permalink($action),$action->post_title.' →');echo '</aside>';
    }
    echo '<div class="opening'.($photo?' with-photo':'').'"><section class="feature">';
    if ($id) {
        $kicker=$featured?sca_hub_badge($featured):($isAlert?'Take action · through '.scca_info($id,'end'):get_the_date('F j, Y',$id));
        echo '<div class="ey">'.esc_html($local?$scope.' · '.$kicker:$kicker).'</div>';
        echo '<h1>';sca_link_to($link,$featured['title']??get_the_title($id));echo '</h1>';
        if ($photo) echo '<div class="feature-copy">';
        if (!empty($featured['body'])) echo '<strong>'.esc_html($featured['body']).'</strong>';
        if ($when=scca_when($id)) echo '<p>'.esc_html($when).'</p>';
        $copy=$featured?wp_trim_words(wp_strip_all_tags($featured['text']),48):(((int)$cfg['lead']===$id && $cfg['intro'])?$cfg['intro']:sca_summary($lead));
        if ($copy) echo '<p>'.esc_html($copy).'</p>';
        if (!empty($featured['why'])) echo '<p><b>Why it matters</b> '.esc_html($featured['why']).'</p>';
        $cta=$isAlert?scca_destination($id,$s):[];
        if ($cta) sca_link_to($cta[0],$cta[1].' →','go');
        else {
            $labels=['scca_meeting'=>'Meeting details','scca_issue'=>'Explore this issue','scca_event'=>'Event details','scca_partner'=>'About this partner'];
            sca_link_to($link,($labels[get_post_type($id)]??'Read the update').' →','go');
        }
    } else {
        echo '<h1>'.esc_html($local?$scope:'Local decisions in Sonoma County').'</h1>';
        if ($local) sca_hub_empty($s);
        elseif ($preview) sca_lorem();
        else echo '<p>Follow local environmental issues, find public meetings and get involved with Sonoma County Conservation Action.</p>';
    }
    if ($local && !$alert && $featured) echo '<p class="quiet">No open action for this selection.</p>';
    echo '<a href="#meetings" class="jump">Meetings to Watch ↓</a>'.($photo?'</div>':'').'</section>';
    echo '<section id="local-finder" aria-labelledby="scope-title"><h2 id="scope-title">What’s happening in your community?</h2>';
    sca_hub_picker($s);
    if ($s['valid']) {
        echo '<p><strong>'.esc_html($scope).'</strong><br>'.count($s['groups']).' upcoming meeting'.(count($s['groups'])===1?'':'s').' · '.count($s['alerts']).' open action'.(count($s['alerts'])===1?'':'s').'</p>';
        foreach ([$s['upcoming'],$s['recent']] as $i=>$candidates) {
            $r=null;
            foreach ($candidates as $candidate) {
                if (!isset($used[$candidate['parent']?:$candidate['id']])) { $r=$candidate; break; }
            }
            if (!$r) continue;
            $r_dt=!empty($r['date'])?date_create_immutable($r['date']):false;
            echo '<p class="finder-note">'.($i?'Recent':'Coming up').($r_dt?' · '.esc_html($r_dt->format('M j, Y')):'').'<br>';
            sca_link_to(scca_public_link($r['parent']?:$r['id'],$s,$r['parent']?$r['id']:0),$r['title']);echo '</p>';
        }
        sca_link_to(scca_activity_url($s['place'],$s['topic']),$local?'All updates · '.$scope.' →':'Explore all local activity →');
    }
    echo '</section>';
    if ($photo) {
        echo '<figure class="documentary">'.$photo;
        if ($caption=$train?'Sonoma-Marin Area Rail Transit · SCCA archives':get_the_post_thumbnail_caption($id)) echo '<figcaption>'.esc_html(wp_strip_all_tags($caption)).'</figcaption>';
        echo '</figure>';
    }
    echo '</div>';
    sca_decision_list($s,$preview,$featured['id']??$id);
    $order=$cfg['order'];
    foreach ($order as $kind) {
        $type='scca_'.$kind;
        if ($local) {
            $rows=$kind==='partner'?$s['partners']:array_filter(array_map('get_post',array_keys($types[$type]??[])));
        } else {
            $rows=scca_records($type);
            if ($kind==='issue' && function_exists('scca_campaigns_config')) {
                $ordered=[];
                foreach (scca_campaigns_config()['featured'] as $cid) {
                    if (get_post_type($cid)==='scca_issue') $ordered[]=get_post($cid);
                }
                if ($ordered) $rows=array_merge($ordered,$rows);
            }
            if ($kind==='partner' && $org) array_unshift($rows,$org);
            if ($kind==='action' && $action) array_unshift($rows,$action);
        }
        $list=[];
        foreach ($rows as $p) {
            if (!$p || isset($used[$p->ID]) || !scca_eligible($p->ID)) continue;
            $list[]=$p;$used[$p->ID]=true;
            if (count($list)===3) break;
        }
        if (!$list && !$preview) continue;
        $names=['issue'=>'Issues and campaigns','action'=>sca_label('action'),'partner'=>'Working together','event'=>'Upcoming events'];
        echo '<section class="public-band"><h2>'.esc_html($names[$kind]).'</h2>';
        if (!$list) sca_lorem();
        foreach ($list as $rank=>$p) {
            echo '<article><h3>';sca_link_to(scca_public_link($p->ID,$s),$p->post_title);echo '</h3>';
            if (isset($s['partner_work'][$p->ID])) {
                $work=$s['partner_work'][$p->ID];
                echo '<p>Working together on ';
                sca_link_to(scca_public_link($work['parent']?:$work['id'],$s,$work['parent']?$work['id']:0),$work['title']);
                echo '</p>';
            }
            if ($when=scca_when($p->ID)) echo '<strong>'.esc_html($when).'</strong>';
            if ($p->post_type==='scca_action') echo '<strong>Through '.esc_html(scca_info($p->ID,'end')).'</strong>';
            if ($p->post_type==='scca_event' && ($location=scca_info($p->ID,'place'))) echo '<p>'.esc_html($location).'</p>';
            if (($kind!=='issue' || !$rank) && ($summary=sca_summary($p))) echo '<p>'.esc_html($summary).'</p>';
            if ($cta=scca_destination($p->ID,$s)) sca_link_to($cta[0],$cta[1].' →');
            echo '</article>';
        }
        if ($list) {
            $more_url=$local?scca_activity_url($s['place'],$s['topic']):($kind==='partner'?(sca_route('Coalitions','resources/coalitions')?:get_post_type_archive_link($type)):($kind==='issue'?(sca_route('Campaigns','campaigns')?:get_post_type_archive_link($type)):get_post_type_archive_link($type)));
            $more_label=$local?'All matching updates →':($kind==='issue'?'Explore campaigns →':'Explore '.strtolower(scca_types()[$type]).' →');
            sca_link_to($more_url,$more_label);
        }
        echo '</section>';
    }
    if ($history && !isset($used[$history->ID])) {
        echo '<section class="public-band"><h2>'.esc_html(sca_label('history')).'</h2>';
        sca_link_to(get_permalink($history),$history->post_title.' →');echo '</section>';
    }
    $stories=array_filter($news,function($p)use($used){return !isset($used[$p->ID]);});
    if ($stories) {
        echo '<section class="public-band"><h2>'.esc_html($local?'Recent updates · '.$scope:sca_label('news')).'</h2>';
        foreach (array_slice($stories,0,3) as $p) {
            $thumb=sca_has_photo($p->ID)?get_the_post_thumbnail($p,'thumbnail',['loading'=>'lazy']):'';
            echo '<article class="report">'.$thumb.'<div><time>'.esc_html(get_the_date('F j, Y',$p)).'</time><h3>';
            sca_link_to(scca_public_link($p->ID,$s),$p->post_title);echo '</h3></div></article>';
        }
        sca_link_to($local?scca_activity_url($s['place'],$s['topic']):($archive?get_permalink($archive):sca_route('News','news')),$local?'More local activity →':'All news →');
        echo '</section>';
    }
    echo '<section class="support-band" id="scca-about"><h2>'.esc_html(sca_label('organize')).'</h2><p>Member support helps Sonoma County Conservation Action follow local decisions and keep residents informed.</p>';
    sca_support('join');sca_link_to(sca_route('Get Involved','get-involved'),'Find a volunteer role →');
    echo '</section></div>';
}

function sca_decision_list($s,$preview,$priority){
    echo '<section class="decisions" id="meetings"><div class="ey">Upcoming decisions · Pacific time</div><h2>Meetings to Watch</h2>';
    $ids=array_slice($s['watched'],0,4);
    if (!$ids) {
        echo '<p>No featured meetings for '.esc_html($s['label']?:'this view').'.</p>';
        if ($s['groups']) sca_link_to(scca_activity_url($s['place'],$s['topic']),'Browse matching activity →');
        if ($preview) sca_lorem();
    }
    foreach ($ids as $id) {
        $group=$s['groups'][$id];
        $d_str=scca_info($id,'date');
        $when=$d_str!==''?date_create_immutable($d_str):false;
        if (!$when) continue;
        $url=scca_public_link($id,$s);
        echo '<article class="sitting"><div class="calendar-day">'.esc_html($when->format('M')).'<b>'.esc_html($when->format('j')).'</b></div><div>';
        sca_link_to($url,get_the_title($id),'body-link');
        echo '<div class="schedule">'.esc_html(scca_when($id)).'</div>';
        $item=reset($group['items']);
        if ($item) {
            echo '<h3>';sca_link_to($url.'#agenda-'.$item['id'],trim($item['number'].' '.$item['title']));echo '</h3>';
            if ($item['id']!==$priority) echo '<p>'.esc_html(wp_trim_words($item['text'],38)).'</p>';
            if ($item['id']!==$priority && $item['why']) echo '<p><b>Why it matters</b> '.esc_html(wp_trim_words($item['why'],32)).'</p>';
        } elseif (!$s['topic'] && $priority!==$id) {
            $intro=scca_info($id,'item')?:sca_summary($group['meeting']);
            if ($intro) echo '<p>'.esc_html($intro).'</p>';
            if ($why=scca_info($id,'why')) echo '<p>'.esc_html($why).'</p>';
        }
        $more=count($group['items'])-1;
        echo '</div><div class="routes">';
        sca_link_to($url,$more>0?'Meeting details + '.$more.' more':'Meeting details →');
        if (strpos(scca_info($id,'org_source_key'),'scca-demo:')!==0 && ($source=scca_link(scca_info($id,'source')))) sca_link_to($source,'Official agenda ↗');
        if ($cta=scca_destination($id,$s)) sca_link_to($cta[0],$cta[1].' →');
        elseif ($item && function_exists('scca_item_alert') && ($linked=scca_item_alert($item,$s)) && $linked['id']!==$priority)
            sca_link_to(scca_public_link($linked['id'],$s),$linked['title'].' →');
        echo '</div></article>';
    }
    if (count($s['watched'])>4 || count($s['groups'])>count($ids)) {
        sca_link_to(scca_activity_url($s['place'],$s['topic']),'More local activity →');
    }
    if (!$s['filtered'] && !$ids && shortcode_exists('mid_meetings_this_week')) {
        $weekly=trim(do_shortcode('[mid_meetings_this_week]'));
        if ($weekly && strpos($weekly,'[mid_meetings_this_week]')===false) echo '<details><summary>Government calendar · uncurated weekly list</summary>'.$weekly.'</details>';
    }
    // Legacy footer widgets may otherwise append the same weekly list a second time.
    add_filter('pre_do_shortcode_tag',function($result,$tag){
        return $tag==='mid_meetings_this_week' && $result===false?'':$result;
    },10,2);
    sca_link_to(sca_local_page_url('city-county-board-calendar'),'Full government calendar · all issues →');
    sca_link_to(get_post_type_archive_link('scca_meeting'),'SCCA meeting archive →');
    echo '</section>';
}
