<?php
/** A public projection of approved activity. Internal records keep their private routes. */
defined('ABSPATH') || exit;

add_action('init',function(){
    foreach (['post','scca_event','scca_meeting','scca_partner'] as $type) register_taxonomy_for_object_type('scca_issue_tag',$type);
    register_taxonomy('scca_location',['post','scca_meeting','scca_event','scca_partner'],[
        'labels'=>['name'=>__('SCCA locations','scca-site-core'),'singular_name'=>__('SCCA location','scca-site-core')],
        'hierarchical'=>true,'public'=>false,'rewrite'=>false,'query_var'=>false,
        'show_ui'=>true,'show_in_rest'=>true,'show_admin_column'=>true,
        'capabilities'=>['assign_terms'=>'edit_others_posts','manage_terms'=>'do_not_allow','edit_terms'=>'do_not_allow','delete_terms'=>'do_not_allow']
    ]);
},12);

// Install the directory on an editor visit. Do not tag any existing post on upgrade.
add_action('admin_init',function(){
    if (!current_user_can('edit_others_posts') || wp_doing_ajax()) return;
    $places=scca_jurisdictions();
    if (get_option('scca_location_keys')===array_keys($places)) return;
    foreach ($places as $slug=>$label) {
        if (get_term_by('slug',$slug,'scca_location')) continue;
        if (is_wp_error(wp_insert_term($label,'scca_location',['slug'=>$slug]))) return;
    }
    update_option('scca_location_keys',array_keys($places),false);
});

function scca_activity_terms($id,$tax) {
    $terms=get_the_terms($id,$tax);
    if (!$terms || is_wp_error($terms)) return [];
    return wp_list_pluck($terms,'name','slug');
}

function scca_activity_gate($post) {
    return $post && $post->post_status==='publish' && $post->post_password===''
        && !scca_test_only($post->ID) && !scca_info($post->ID,'sample') && !scca_info($post->ID,'paused');
}

function scca_activity_meeting($m,$today) {
    if (!scca_activity_gate($m) || $m->post_type!=='scca_meeting') return false;
    $date=scca_info($m->ID,'date');
    if (!scca_valid_date($date) || ($date >= $today && !scca_open($m->ID))) return false;
    $state=get_post_meta($m->ID,'_scca_org_status',true);
    return in_array($state,['','scheduled'],true) || ($date<$today && in_array($state,['held','pending'],true));
}

function scca_activity_places($p) {
    $areas=(array)get_post_meta($p->ID,'_scca_org_areas',true);
    if ($p->post_type==='scca_meeting') {
        $body=(int)get_post_meta($p->ID,'_scca_org_body',true);
        if ($body && get_post_type($body)==='scca_body' && in_array(get_post_status($body),['publish','draft'],true)) {
            // Inherit only known directory keys. Never display a private body's title or notes.
            $body_areas=array_filter((array)get_post_meta($body,'_scca_org_areas',true),'is_string');
            if ($body_areas) $areas=$body_areas;
        }
    }
    $explicit=scca_activity_terms($p->ID,'scca_location');
    return array_intersect_key(scca_jurisdictions(),$explicit?:array_flip(array_filter($areas,'is_string')));
}

function scca_activity_item_ready($p,$m,$today) {
    return scca_activity_gate($p) && scca_activity_meeting($m,$today)
        && (int)get_post_meta($p->ID,'_scca_org_meeting',true)===$m->ID
        && get_post_meta($p->ID,'_scca_public_item',true)==='1';
}

function scca_sort_time($id) {
    $time=scca_info($id,'time');
    if ($time==='00:00' && !scca_info($id,'midnight_verified')) return '99';
    return preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D',$time)?$time:'99';
}

function scca_activity_topics() {
    return ['water'=>'Water','open-space'=>'Open Space','smart'=>'SMART','transit'=>'Transit',
        'climate'=>'Climate','housing'=>'Housing','land-use'=>'Land Use','trees'=>'Trees','habitat'=>'Habitat'];
}

function scca_activity_bust() {
    static $bumped=false;
    $GLOBALS['scca_act_gen']=($GLOBALS['scca_act_gen']??0)+1;
    if ($bumped) return;
    $bumped=true;
    update_option('scca_activity_ver',(string)((int)get_option('scca_activity_ver',0)+1),false);
}
foreach (['save_post','before_delete_post','trashed_post','untrashed_post','set_object_terms','edited_term','delete_term','updated_post_meta','added_post_meta','deleted_post_meta','add_option_scca_config','update_option_scca_config'] as $scca_hook) {
    add_action($scca_hook,'scca_activity_bust');
}

// Keep dates from the occurrence rather than the time of a historical import.
function scca_activity_data() {
    static $cache=[];
    $today=scca_clock()->format('Y-m-d');
    $ver=(string)get_option('scca_activity_ver','0');
    $gen=(int)($GLOBALS['scca_act_gen']??0);
    $staging=function_exists('scca_desk_demo_allowed') && scca_desk_demo_allowed()?'1':'0';
    $ckey='scca_act_'.md5($ver.'|'.$today.'|'.$staging);
    $lkey=$ckey.':'.$gen;
    if (isset($cache[$lkey])) return $cache[$lkey];
    if ($gen===0) {
        $stored=get_transient($ckey);
        if (is_array($stored) && isset($stored['rows'],$stored['meetings'])) {
            return $cache[$lkey]=$stored;
        }
    }
    $topics=scca_activity_topics();
    $rows=$meetings=$covered=$children=$m_meta=[];
    $published=['post_status'=>'publish','has_password'=>false,'posts_per_page'=>-1,'ignore_sticky_posts'=>true];
    $records=get_posts($published+['post_type'=>['scca_meeting','scca_action','scca_issue','scca_event','scca_item']]);
    foreach ($records as $p) {
        if ($p->post_type==='scca_meeting' && scca_activity_meeting($p,$today)) {
            $meetings[$p->ID]=$p;
            $md=scca_info($p->ID,'date');
            $m_meta[$p->ID]=[
                'date'=>$md,
                'sort'=>scca_sort_time($p->ID),
                'places'=>scca_activity_places($p),
                'body'=>preg_replace('/\s*·\s*'.preg_quote($md,'/').'(?=\s|$)/u','',$p->post_title),
            ];
        }
    }
    // Skip untagged news at query time, including the entire legacy archive before backfill.
    $posts=get_posts($published+['post_type'=>'post','tax_query'=>['relation'=>'OR',
        ['taxonomy'=>'scca_issue_tag','operator'=>'EXISTS'],['taxonomy'=>'scca_location','operator'=>'EXISTS']]]);
    foreach (array_merge($records,$posts) as $p) {
        if (!scca_activity_gate($p)) continue;
        $id=$p->ID;
        $kind=$p->post_type;
        $parent=0;
        $date=$sort=$number=$body=$why=$source='';
        $title=$p->post_title;
        $tags=scca_activity_terms($id,'scca_issue_tag');
        $text=$p->post_excerpt?:$p->post_content;
        if ($kind==='scca_item') {
            $parent=(int)get_post_meta($id,'_scca_org_meeting',true);
            $m=$meetings[$parent]??null;
            if (!$m || get_post_meta($id,'_scca_public_item',true)!=='1') continue;
            $number=(string)get_post_meta($id,'_scca_org_number',true);
            $text=(string)get_post_meta($id,'_scca_org_summary',true);
            $why=(string)get_post_meta($id,'_scca_org_why',true);
            $source=(string)get_post_meta($id,'_scca_org_source',true);
            $mm=$m_meta[$parent];
            $body=$mm['body'];
            $date=$mm['date'];
            $sort=$mm['sort'];
            $places=$mm['places'];
            $children[$parent][$id]=compact('id','kind','title','date','sort','places','tags','text','why','body','number','source','parent');
        } elseif ($kind==='scca_meeting') {
            if (!isset($meetings[$id])) continue;
            $mm=$m_meta[$id];
            $date=$mm['date'];
            $sort=$mm['sort'];
            $places=$mm['places'];
        } elseif ($kind==='scca_event') {
            $date=scca_info($id,'date');
            if (!scca_valid_date($date) || ($date>=$today && !scca_open($id))) continue;
            $sort=scca_sort_time($id);
            $places=scca_activity_places($p);
        } elseif (in_array($kind,['scca_action','scca_issue'],true)) {
            $end=scca_info($id,'end');
            if (!scca_open($id) || ($end!=='' && !scca_valid_date($end))) continue;
            if ($kind==='scca_action' && $end==='') continue;
            $date=get_post_time('Y-m-d',false,$p);
            $sort=get_post_time('H:i:s',false,$p);
            $places=scca_activity_places($p);
        } else {
            $date=get_post_time('Y-m-d',false,$p);
            $sort=get_post_time('H:i:s',false,$p);
            $places=scca_activity_places($p);
        }
        if (!$places && !$tags) continue;
        if ($parent) $covered[$parent]=true;
        $topics+=$tags;
        $rows[$id]=compact('id','kind','title','date','sort','places','tags','text','why','body','number','source','parent');
    }
    natcasesort($topics);
    $result=compact('rows','topics','covered','today','children','meetings');
    if ($gen===0) set_transient($ckey,$result,900);
    return $cache[$lkey]=$result;
}

function scca_activity_selection($input,$data) {
    $directory=scca_jurisdictions();
    $place=$input['scca_place']??'';
    $topic=$input['scca_topic']??'';
    $valid=is_string($place) && is_string($topic)
        && ($place==='' || isset($directory[$place])) && ($topic==='' || isset($data['topics'][$topic]));
    $label=$valid?implode(' · ',array_filter([$directory[$place]??'',$data['topics'][$topic]??''])):'';
    if (!$valid) $place=$topic='';
    $alerts=$upcoming=$recent=[];
    $matches=[];
    if ($valid && $topic) foreach ($data['rows'] as $row) {
        if ($row['parent'] && isset($row['tags'][$topic]) && (!$place || isset($row['places'][$place]))) $matches[$row['parent']]=true;
    }
    if ($valid) foreach ($data['rows'] as $row) {
        if ($place!=='' && !isset($row['places'][$place])) continue;
        if ($topic!=='' && !isset($row['tags'][$topic])) continue;
        if ($row['kind']==='scca_meeting' && ((isset($data['covered'][$row['id']]) && !$topic) || isset($matches[$row['id']]))) continue;
        if ($row['kind']==='scca_action') $alerts[]=$row;
        elseif ($row['date']>=$data['today'] && in_array($row['kind'],['scca_meeting','scca_item','scca_event'],true)) $upcoming[]=$row;
        else $recent[]=$row;
    }
    $desc=function($a,$b){return [$b['date'],$b['sort'],$b['id']]<=>[$a['date'],$a['sort'],$a['id']];};
    $pin=(int)(scca_config()['slots']['action']??0);
    usort($alerts,function($a,$b)use($pin,$desc){
        $left=[$a['id']!==$pin,scca_info($a['id'],'end')];
        $right=[$b['id']!==$pin,scca_info($b['id'],'end')];
        return ($left<=>$right)?:$desc($a,$b);
    });
    usort($recent,$desc);
    usort($upcoming,function($a,$b){
        return [$a['date'],$a['sort']?:'99',$a['id']]<=>[$b['date'],$b['sort']?:'99',$b['id']];
    });
    return compact('place','topic','valid','label','alerts','upcoming','recent');
}

function scca_activity_url($place='',$topic='',$page=1) {
    $args=['scca_hub'=>1];
    if ($place!=='') $args['scca_place']=$place;
    if ($topic!=='') $args['scca_topic']=$topic;
    if ($page>1) $args['scca_slice']=$page;
    return add_query_arg($args,home_url('/'));
}

require_once __DIR__.'/activity-admin.php';

// Gutenberg needs the taxonomy endpoint. Keep the full staff vocabulary editor-only.
add_filter('rest_pre_dispatch',function($result,$server,$request){
    if (preg_match('~^/wp/v2/scca_issue_tag(?:/|$)~',$request->get_route()) && !current_user_can('edit_others_posts')) {
        return new WP_Error('scca_tag_access','Editor access required.',['status'=>rest_authorization_required_code()]);
    }
    return $result;
},10,3);
