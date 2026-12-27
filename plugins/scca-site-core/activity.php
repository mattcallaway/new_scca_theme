<?php
/** A public projection of approved activity. Internal records keep their private routes. */
defined('ABSPATH') || exit;

add_action('init',function(){
    foreach (['post','scca_event','scca_meeting'] as $type) register_taxonomy_for_object_type('scca_issue_tag',$type);
    register_taxonomy('scca_location',['post','scca_meeting','scca_event'],[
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
        && !scca_info($post->ID,'sample') && !scca_info($post->ID,'paused');
}

function scca_activity_meeting($m,$today) {
    if (!scca_activity_gate($m) || $m->post_type!=='scca_meeting') return false;
    $date=scca_info($m->ID,'date');
    if (!scca_valid_date($date)) return false;
    $state=get_post_meta($m->ID,'_scca_org_status',true);
    return in_array($state,['','scheduled'],true) || ($date<$today && in_array($state,['held','pending'],true));
}

function scca_activity_places($p) {
    $areas=(array)get_post_meta($p->ID,'_scca_org_areas',true);
    if ($p->post_type==='scca_meeting') {
        $body=(int)get_post_meta($p->ID,'_scca_org_body',true);
        if ($body && get_post_type($body)==='scca_body' && in_array(get_post_status($body),['publish','draft'],true)) {
            // Inherit only known directory keys. Never display a private body's title or notes.
            $areas=(array)get_post_meta($body,'_scca_org_areas',true);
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

function scca_activity_topics() {
    return ['water'=>'Water','open-space'=>'Open Space','smart'=>'SMART','transit'=>'Transit',
        'climate'=>'Climate','housing'=>'Housing','land-use'=>'Land Use','trees'=>'Trees','habitat'=>'Habitat'];
}

// Keep dates from the occurrence rather than the time of a historical import.
function scca_activity_data() {
    static $cache;
    if ($cache!==null) return $cache;
    $today=scca_clock()->format('Y-m-d');
    $topics=scca_activity_topics();
    $rows=$meetings=$covered=[];
    $published=['post_status'=>'publish','has_password'=>false,'posts_per_page'=>-1,'ignore_sticky_posts'=>true];
    $records=get_posts($published+['post_type'=>['scca_meeting','scca_action','scca_issue','scca_event','scca_item']]);
    foreach ($records as $p) {
        if ($p->post_type==='scca_meeting' && scca_activity_meeting($p,$today)) $meetings[$p->ID]=$p;
    }
    // Skip untagged news at query time, including the entire legacy archive before backfill.
    $posts=get_posts($published+['post_type'=>'post','tax_query'=>['relation'=>'OR',
        ['taxonomy'=>'scca_issue_tag','operator'=>'EXISTS'],['taxonomy'=>'scca_location','operator'=>'EXISTS']]]);
    foreach (array_merge($records,$posts) as $p) {
        if (!scca_activity_gate($p)) continue;
        $id=$p->ID;
        $kind=$p->post_type;
        $parent=0;
        $date=get_post_time('Y-m-d',false,$p);
        $sort=get_post_time('H:i:s',false,$p);
        $number=$body=$why=$source='';
        $title=$p->post_title;
        $places=scca_activity_places($p);
        $tags=scca_activity_terms($id,'scca_issue_tag');
        $text=$p->post_excerpt?:$p->post_content;
        if ($kind==='scca_item') {
            $parent=(int)get_post_meta($id,'_scca_org_meeting',true);
            $m=$meetings[$parent]??null;
            if (!scca_activity_item_ready($p,$m,$today)) continue;
            $data=scca_structure_read($id);
            $number=$data['number']??'';
            $text=$data['summary']??'';
            $why=$data['why']??'';
            $source=$data['source']??'';
            $body=preg_replace('/\s*·\s*'.preg_quote(scca_info($parent,'date'),'/').'(?=\s|$)/u','',$m->post_title);
            $date=scca_info($parent,'date');
            $sort=scca_info($parent,'time');
            $places=scca_activity_places($m);
            $covered[$parent]=true;
        } elseif ($kind==='scca_meeting') {
            if (!isset($meetings[$id])) continue;
            $date=scca_info($id,'date');
            $sort=scca_info($id,'time');
        } elseif ($kind==='scca_event') {
            $date=scca_info($id,'date');
            if (!scca_valid_date($date)) continue;
            $sort=scca_info($id,'time');
        } elseif (in_array($kind,['scca_action','scca_issue'],true)) {
            $end=scca_info($id,'end');
            if (!scca_open($id) || ($end!=='' && !scca_valid_date($end))) continue;
            if ($kind==='scca_action' && $end==='') continue;
        }
        if (!$places && !$tags) continue;
        $topics+=$tags;
        $rows[$id]=compact('id','kind','title','date','sort','places','tags','text','why','body','number','source','parent');
    }
    natcasesort($topics);
    return $cache=compact('rows','topics','covered','today');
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
    if ($valid) foreach ($data['rows'] as $row) {
        if ($place!=='' && !isset($row['places'][$place])) continue;
        if ($topic!=='' && !isset($row['tags'][$topic])) continue;
        if ($row['kind']==='scca_meeting' && isset($data['covered'][$row['id']]) && !$topic) continue;
        if ($row['kind']==='scca_action') $alerts[]=$row;
        elseif ($row['date']>=$data['today'] && in_array($row['kind'],['scca_meeting','scca_item','scca_event'],true)) $upcoming[]=$row;
        else $recent[]=$row;
    }
    $desc=function($a,$b){return [$b['date'],$b['sort'],$b['id']]<=>[$a['date'],$a['sort'],$a['id']];};
    usort($alerts,$desc);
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
