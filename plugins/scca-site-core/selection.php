<?php
/** A public, read-only selection shared by the visitor and editor screens. */
defined('ABSPATH') || exit;

function scca_test_only($id) {
    return $id && !scca_desk_demo_allowed() && in_array((int)$id,scca_fixture_ids(),true);
}

function scca_selection_input() {
    $input=wp_unslash($_GET);
    $seen=[];
    foreach (explode('&',$_SERVER['QUERY_STRING']??'') as $pair) {
        $key=urldecode(explode('=',$pair,2)[0]);
        if (!preg_match('/^scca_(place|topic)(?:\[|$)/',$key,$match)) continue;
        if (isset($seen[$match[1]]) || strpos($key,'[')!==false) $input['scca_'.$match[1]]=[];
        $seen[$match[1]]=true;
    }
    return $input;
}

function scca_scope($input) {
    $data=scca_activity_data();
    $s=scca_activity_selection($input,$data);
    $s['filtered']=!$s['valid'] || $s['place']!=='' || $s['topic']!=='';
    if ($s['topic']) {
        $label=$data['topics'][$s['topic']];
        $s['label']=$label.($s['place']?' in '.scca_jurisdictions()[$s['place']]:'');
    }
    $s['partner_work']=$s['groups']=$s['watched']=$s['partners']=$s['by_type']=[];
    if (!$s['valid']) return $s;
    foreach (array_merge($s['alerts'],$s['upcoming'],$s['recent']) as $row) {
        $id=$row['id'];
        $s['by_type'][$row['kind']][$id]=$row;
        if (in_array($row['kind'],['scca_action','scca_issue','scca_item'],true)
            && (!$row['parent'] || $row['date']>=$data['today'])) {
            if (!scca_info($id,'public_partners')) continue;
            $links=(array)get_post_meta($id,'_scca_org_partners',true);
            $links[]=scca_info($id,'partner');
            foreach (array_filter(array_map('absint',$links)) as $ref) {
                if (get_post_type($ref)==='scca_partner' && scca_open($ref) && !scca_info($ref,'sample')) {
                    $s['partners'][$ref]=get_post($ref);
                    if (!isset($s['partner_work'][$ref])) $s['partner_work'][$ref]=$row;
                }
            }
        }
    }
    $groups=[];
    foreach ($data['meetings'] as $id=>$m) {
        $date=scca_info($id,'date');
        if ($date<$data['today']) continue;
        $items=$data['children'][$id]??[];
        if ($s['filtered']) {
            $items=array_intersect_key($items,$s['by_type']['scca_item']??[]);
            if (!$items && !isset($s['by_type']['scca_meeting'][$id])) continue;
        }
        uasort($items,function($a,$b){
            return strnatcasecmp($a['number']?:'~',$b['number']?:'~') ?: ($a['id']<=>$b['id']);
        });
        $groups[$id]=['meeting'=>$m,'items'=>$items,'sort'=>[$date,scca_sort_time($id),$id]];
    }
    uasort($groups,function($a,$b){return $a['sort']<=>$b['sort'];});
    $s['groups']=$groups;
    foreach ($groups as $id=>$group) if (scca_info($id,'watch')) $s['watched'][]=$id;
    return $s;
}

function scca_return_args($s) {
    return array_filter(['scca_place'=>$s['place'],'scca_topic'=>$s['topic']],'strlen');
}

function scca_public_link($id,$s,$item=0) {
    $url=add_query_arg(scca_return_args($s),get_permalink($id));
    return $url.($item?'#agenda-'.absint($item):'');
}

// The same explicitly related, scope-compatible ask appears in the row and on its detail page.
function scca_item_alert($row,$s,$used=[]) {
    if (!$row['parent'] || !scca_open($row['parent']) || scca_info($row['parent'],'sample')
        || strpos(scca_info($row['parent'],'org_source_key'),'scca-demo:')===0) return null;
    $actions=array_filter(array_map('absint',(array)get_post_meta($row['id'],'_scca_org_actions',true)));
    foreach ($s['alerts'] as $a) {
        $parent=(int)scca_info($a['id'],'requires_meeting');
        if ($parent && $parent!==$row['parent']) continue;
        if (in_array($a['id'],$actions,true) && !isset($used[$a['id']])
            && array_intersect_key($a['places'],$row['places']) && array_intersect_key($a['tags'],$row['tags'])) return $a;
    }
    return null;
}

function scca_meeting_page($id,$body) {
    $data=scca_activity_data();
    $s=scca_scope(scca_selection_input());
    $status=scca_info($id,'org_status');
    $past=scca_valid_date(scca_info($id,'date')) && scca_info($id,'date')<$data['today'];
    $active=isset($data['meetings'][$id]) && !$past;
    $demo=strpos(scca_info($id,'org_source_key'),'scca-demo:')===0 || scca_info($id,'sample');
    $msg=['changed'=>'Schedule changed · check the latest official notice',
        'cancelled'=>'Meeting cancelled','held'=>'Meeting has passed','pending'=>'Schedule unconfirmed'];
    ob_start();
    if ($s['label']) echo '<a class="scope-return" href="'.esc_url(scca_activity_url($s['place'],$s['topic'])).'">← Back to '.esc_html($s['label']).'</a>';
    if ($demo) echo '<p><strong>Fictional test · no meeting to attend</strong></p>';
    if (!$active) {
        $label=$msg[$status]??'Meeting inactive';
        if ($past && !in_array($status,['cancelled','changed'],true)) $label='Past meeting · check official records for the outcome';
        echo '<p class="scca-status"><strong>'.esc_html($label).'</strong></p>';
    }
    echo '<p><strong>'.esc_html(scca_when($id)?:'Date to be confirmed').'</strong></p>';
    if ($active && !$demo && ($place=scca_info($id,'place'))) echo '<p>'.esc_html($place).'</p>';
    if (!$demo && ($source=scca_link(scca_info($id,'source')))) echo '<p><a href="'.esc_url($source).'">Official agenda ↗</a></p>';
    $items=$data['children'][$id]??[];
    if ($s['filtered']) {
        $items=array_intersect_key($items,$s['by_type']['scca_item']??[]);
        echo '<p><a href="'.esc_url(get_permalink($id)).'">See the entire meeting and all approved items →</a></p>';
    }
    if ($items) {
        uasort($items,function($a,$b){return strnatcasecmp($a['number']?:'~',$b['number']?:'~') ?: ($a['id']<=>$b['id']);});
        echo '<h2>Items SCCA is following</h2>';
        if (count($items)>1) {
            echo '<ul>';
            foreach ($items as $row) echo '<li><a href="#agenda-'.$row['id'].'">'.esc_html(trim($row['number'].' '.$row['title'])).'</a></li>';
            echo '</ul>';
        }
        $used=[];
        foreach ($items as $row) {
            $key=$row['id'];
            echo '<section class="agenda-detail" id="agenda-'.$key.'" tabindex="-1"><h3>'.esc_html(trim($row['number'].' '.$row['title'])).'</h3>';
            echo wpautop(esc_html($row['text']));
            if ($row['why']) echo '<strong>Why it matters</strong>'.wpautop(esc_html($row['why']));
            if ($row['source'] && !$demo && scca_link($row['source'])) echo '<p><a href="'.esc_url($row['source']).'">Source document ↗</a></p>';
            if ($active && !$demo && ($a=scca_item_alert($row,$s,$used))) {
                $used[$a['id']]=true;
                echo '<p><a class="scca-button" href="'.esc_url(scca_public_link($a['id'],$s)).'">'.esc_html($a['title']).'</a></p>';
            }
            foreach ($row['tags'] as $slug=>$name) echo '<a href="'.esc_url(scca_activity_url('',$slug)).'">'.esc_html($name).'</a> ';
            echo '</section>';
        }
    } elseif (!$s['topic'] && $active && ($title=scca_info($id,'item'))) {
        echo '<h2>'.esc_html($title).'</h2>'.wpautop(esc_html(scca_info($id,'why')));
    }
    $issue=(int)scca_info($id,'issue');
    if ($active && !$demo && $issue && get_post_type($issue)==='scca_issue' && scca_open($issue)
        && (!$s['filtered'] || isset($s['by_type']['scca_issue'][$issue]))) {
        echo '<h2>Ongoing issue</h2><p>Separate from the published agenda</p><a href="'.esc_url(scca_public_link($issue,$s)).'">'.esc_html(get_the_title($issue)).'</a>';
    }
    if ($active && !$demo && ($cta=scca_destination($id,$s))) echo '<p><a class="scca-button" href="'.esc_url($cta[0]).'">'.esc_html($cta[1]).'</a></p>';
    // A closed occurrence keeps readable history without old forms or active links.
    $closed_body=function_exists('scca_closed_projection') && scca_closed_projection(get_post($id))?$body:esc_html(wp_strip_all_tags($body));
    return ob_get_clean().($s['filtered']?'':($active && !$demo?$body:wpautop($closed_body)));
}

function scca_preview_scope() {
    $s=scca_scope(scca_selection_input());
    echo '<section><h2>What visitors can find</h2><p>Check the same selection and four meeting positions as the homepage. This preview does not publish anything.</p>';
    echo '<form class="desk-tools" method="get"><input type="hidden" name="page" value="scca"><input type="hidden" name="tab" value="preview">';
    foreach (['place'=>['City, town or county',scca_jurisdictions()],'topic'=>['Issue',scca_activity_data()['topics']]] as $key=>$field) {
        echo '<label>'.$field[0].' <select name="scca_'.$key.'"><option value="">All</option>';
        foreach ($field[1] as $slug=>$title) echo '<option value="'.esc_attr($slug).'" '.selected($s[$key],$slug,false).'>'.esc_html($title).'</option>';
        echo '</select></label>';
    }
    echo '<button class="desk-btn primary">Preview</button></form>';
    if (!$s['valid']) { echo '<p>Selection unavailable. Choose another place or issue.</p></section>';return; }
    echo '<p>'.count($s['groups']).' upcoming meetings · '.count($s['watched']).' marked · '.count($s['alerts']).' open alerts</p>';
    scca_desk_link('View homepage ↗',add_query_arg(scca_return_args($s),home_url('/')),'desk-btn');
    scca_desk_link('View hub ↗',scca_activity_url($s['place'],$s['topic']),'desk-btn');
    foreach ($s['alerts'] as $row) echo '<p>'.esc_html($row['title'].' · through '.scca_info($row['id'],'end').' · '.wp_parse_url(scca_info($row['id'],'url'),PHP_URL_HOST)).'</p>';
    foreach (scca_records('scca_action') as $action) {
        if (isset($s['by_type']['scca_action'][$action->ID])) continue;
        if (!$s['filtered']) echo '<p>'.esc_html($action->post_title).' · No approved place or issue for discovery</p>';
    }
    foreach (get_posts(['post_type'=>'scca_action','posts_per_page'=>-1,'has_password'=>false]) as $action) {
        if (scca_open($action->ID)) continue;
        $reason=!scca_valid_date(scca_info($action->ID,'end'))?'Set an end date':(!scca_link(scca_info($action->ID,'url'))?'Check HTTPS destination':'Check pause, deadline or linked meeting');
        echo '<p>';scca_desk_link($action->post_title,get_edit_post_link($action->ID,'raw'));echo ' · '.esc_html($reason).'</p>';
    }
    echo '<h2>Homepage order</h2>';
    foreach (array_slice($s['watched'],0,4) as $i=>$id) echo '<p>'.($i+1).'. '.esc_html(get_the_title($id).' · '.scca_when($id)).'</p>';
    echo '</section><section><h2>Meeting checks</h2>';
    list($meetings,$items)=scca_desk_records();
    foreach ($meetings as $id=>$m) {
        $pos=array_search($id,$s['watched'],true);
        $reason=implode(' · ',scca_desk_state($m));
        if (isset($s['groups'][$id])) {
            $reason=$pos===false?'Eligible · Show on homepage is off':($pos<4?'On homepage':'Outside first four').' · '.($pos+1).' of '.count($s['watched']);
            $reason.=' · '.count($s['groups'][$id]['items']).' matching public items';
        } elseif (scca_open($id)) $reason='Outside selection · check location and approved tags';
        if (scca_info($id,'time')==='00:00' && !scca_info($id,'midnight_verified')) $reason.=' · Check midnight against official notice';
        $body=(int)scca_info($id,'org_body');
        $explicit=scca_activity_terms($id,'scca_location');
        if ($body && $explicit && array_diff_key($explicit,array_flip((array)get_post_meta($body,'_scca_org_areas',true)))) $reason.=' · Check location override against body';
        if (!scca_link(scca_info($id,'source'))) $reason.=' · Check official agenda link';
        echo '<article>';scca_desk_link($m->post_title,get_edit_post_link($id,'raw'));
        echo '<p>'.esc_html($reason.' · '.(implode(', ',scca_activity_places($m))?:'No location').' · '.(scca_activity_terms($id,'scca_location')?'explicit locations':'body or stored areas')).'</p>';
        if (!empty($items[$id])) {
            echo '<details><summary>Inspect items and suggestions</summary>';
            foreach ($items[$id] as $item) {
                $tags=scca_activity_terms($item->ID,'scca_issue_tag');
                $pending=array_diff(scca_desk_suggestions($item->ID),array_keys($tags));
                echo '<p>';scca_desk_link($item->post_title,get_edit_post_link($item->ID,'raw'));
                echo '<br>'.esc_html($item->post_status.' · '.(scca_info($item->ID,'public_item')?'Approved':'Needs approval').' · Assigned '.(implode(', ',$tags)?:'none').' · Suggested only '.(implode(', ',$pending)?:'none')).'</p>';
            }
            echo '</details>';
        }
        echo '</article>';
    }
    echo '</section>';
}

// Prevent shared caches from reusing one visitor's filters on another request.
add_action('template_redirect',function(){
    if (is_front_page() || is_singular(array_keys(scca_types())) || isset($_GET['scca_place']) || isset($_GET['scca_topic'])) nocache_headers();
},1);
