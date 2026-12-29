<?php
defined('ABSPATH') || exit;

function scca_desk_actions() {
    return [
        'activate'=>'Publish & activate', 'pause'=>'Pause', 'resume'=>'Resume',
        'show'=>'Show on homepage', 'hide'=>'Remove from homepage',
        'tags'=>'Approve suggested tags', 'approve'=>'Publish agenda items to hubs',
        'withdraw'=>'Hide agenda items from hubs'
    ];
}

function scca_desk_demo_allowed() {
    $home=strtolower((string)wp_parse_url(home_url(),PHP_URL_HOST));
    $site=strtolower((string)wp_parse_url(site_url(),PHP_URL_HOST));
    return $home===$site && (in_array($home,['gomadr.com','www.gomadr.com'],true)
        || (wp_get_environment_type()==='local' && in_array($home,['localhost','127.0.0.1'],true)));
}

function scca_desk_demo($p) {
    $r=get_post_meta($p->ID,'_scca_mtw_source',true);
    $batch=(int)scca_info($p->ID,'mtw_batch');
    if (!$batch || !is_array($r) || strpos($p->post_title,'DEMO · ')!==0
        || strpos($r['source_key']??'','scca-demo:')!==0
        || ($r['source_key']??'')!==scca_info($p->ID,'org_source_key')
        || empty(get_post_meta($batch,'_scca_log',true)['created'][$p->ID])) return false;
    if ($p->post_type==='scca_meeting') return strpos($r['body']??'','DEMO · ')===0
        && strpos($r['location']??'','Fictional test only')===0;
    $m=get_post((int)scca_info($p->ID,'org_meeting') ?: -1);
    return $p->post_type==='scca_item' && ($r['title_source']??'')==='synthetic_demo'
        && $m && $m->post_type==='scca_meeting' && scca_desk_demo($m)
        && $batch===(int)scca_info($m->ID,'mtw_batch')
        && ($r['meeting_ref']??'')===(get_post_meta($m->ID,'_scca_mtw_source',true)['ref']??null);
}

function scca_desk_records() {
    $meetings=$items=[];
    foreach (get_posts(['post_type'=>['scca_meeting','scca_item'],'post_status'=>['draft','publish','pending','private','future'],
        'orderby'=>'ID','order'=>'ASC','posts_per_page'=>-1]) as $p) {
        if (!current_user_can('edit_post',$p->ID)) continue;
        if ($p->post_type==='scca_meeting') $meetings[$p->ID]=$p;
        else $items[(int)scca_info($p->ID,'org_meeting')][$p->ID]=$p;
    }
    return [$meetings,$items];
}

function scca_desk_suggestions($id) {
    $raw=get_post_meta($id,'_scca_mtw_tags',true);
    return is_array($raw)?array_values(array_filter($raw,function($v){
        return is_string($v) && strlen($v)<=64 && preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/D',$v);
    })):[];
}

function scca_desk_block($m,$op,$today) {
    $id=$m->ID;
    $date=scca_info($id,'date');
    $status=scca_info($id,'org_status');
    if ($m->post_password!=='' || !in_array($m->post_status,['draft','publish'],true) || scca_info($id,'sample')) return 'Review protected or restricted record individually';
    if ($op==='demo_off' || $op==='withdraw' || $op==='hide' || $op==='pause' || $op==='tags') return '';
    if (scca_test_only($id)) return 'Demo fixtures are unavailable on this host';
    if ($op==='approve') return scca_activity_meeting($m,$today)?'':'Activate the meeting first';
    if ($op==='show' && !scca_open($id)) return 'Activate the meeting first';
    if ($op==='resume' && ($m->post_status!=='publish' || $status==='pending')) return 'Use Publish & activate first';
    if (!in_array($status,['','pending','scheduled'],true)) return 'Review schedule individually';
    if (!scca_valid_date($date) || $date<$today || (scca_info($id,'end') && scca_info($id,'end')<$today)) return 'Missing date or past meeting';
    return '';
}

function scca_desk_require_access($op) {
    $demo=in_array($op,['demo_on','demo_off'],true);
    scca_mtw_require(current_user_can('edit_others_posts') && (isset(scca_desk_actions()[$op]) || ($demo && scca_desk_demo_allowed())),'Action unavailable.');
}

// Reconstruct the review from current records on POST. Never accept client-supplied fields or item IDs.
function scca_desk_plan($ids,$op) {
    scca_desk_require_access($op);
    $demo=in_array($op,['demo_on','demo_off'],true);
    list($meetings,$items)=scca_desk_records();
    $today=scca_clock()->format('Y-m-d');
    $rows=$skip=[];
    $onlyItems=in_array($op,['tags','approve','withdraw'],true);
    foreach ($meetings as $id=>$m) {
        if ($demo?!scca_desk_demo($m):!in_array($id,$ids,true)) continue;
        $reason=scca_desk_block($m,$op,$today);
        if ($reason) { $skip[$id]=$reason; continue; }
        foreach (($onlyItems?[]:[$id=>$m])+(($demo || $onlyItems)?($items[$id]??[]):[]) as $key=>$p) {
            $item=$key!==$id;
            if (scca_test_only($key) && !in_array($op,['demo_off','withdraw','hide','pause','tags'],true)) {
                $skip[$key]='Demo fixtures are unavailable on this host'; continue;
            }
            if ($demo && !scca_desk_demo($p)) { $skip[$key]='Outside demo'; continue; }
            if ($p->post_password!=='' || !in_array($p->post_status,['draft','publish'],true)
                || scca_info($key,'sample') || ($item && scca_info($key,'paused') && $op!=='demo_off' && $op!=='withdraw')) {
                $skip[$key]='Restricted or paused'; continue;
            }
            $meta=[]; $tags=[]; $status=$p->post_status;
            if ($op==='activate' || $op==='demo_on' || $op==='approve') {
                $status='publish';
                $meta=$item?['public_item'=>'1']:['org_status'=>'scheduled','paused'=>''];
                if (!$item && $demo) $meta['watch']='1';
            }
            if ($op==='demo_off') {
                $status='draft';
                $meta=$item?['public_item'=>'']:['watch'=>'','paused'=>'1','org_status'=>'pending'];
            }
            if ($op==='withdraw') $meta=['public_item'=>''];
            if ($op==='pause' || $op==='resume') $meta=['paused'=>$op==='pause'?'1':''];
            if ($op==='show' || $op==='hide') $meta=['watch'=>$op==='show'?'1':''];
            if ($item && ($op==='tags' || $op==='demo_on')) {
                $tags=array_values(array_diff(scca_desk_suggestions($key),array_keys(scca_activity_terms($key,'scca_issue_tag'))));
            }
            if (($status==='publish' && !current_user_can(get_post_type_object($p->post_type)->cap->publish_posts))
                || ($tags && !current_user_can(get_taxonomy('scca_issue_tag')->cap->assign_terms))) {
                $skip[$key]='Permission required'; continue;
            }
            foreach ($meta as $name=>$value) if (scca_info($key,$name)===$value) unset($meta[$name]);
            if (!$tags && !$meta && $status===$p->post_status) continue;
            $hash=scca_mtw_snapshot($key);
            scca_mtw_require($hash!=='','Could not verify the selected records.');
            $rows[$key]=compact('meta','tags','status','hash')+['parent'=>$item?scca_mtw_snapshot($id):'','parent_id'=>$item?$id:0];
        }
    }
    return compact('rows','skip','op','today');
}

function scca_desk_apply($ids,$op,$signature) {
    scca_desk_require_access($op);
    return scca_mtw_lock(function() use ($ids,$op,$signature) {
        $plan=scca_desk_plan($ids,$op);
        scca_mtw_require($plan['rows'] && hash_equals(wp_hash(serialize($plan)),$signature),'Records changed. Review the selection again.');
        $count=0;
        foreach ($plan['rows'] as $id=>$change) {
            scca_mtw_require(current_user_can('edit_post',$id) && $change['hash']===scca_mtw_snapshot($id),'A record changed. Refresh before continuing.');
            if (!empty($change['parent']) && !empty($change['parent_id']) && !isset($plan['rows'][$change['parent_id']])) {
                scca_mtw_require($change['parent']===scca_mtw_snapshot($change['parent_id']),'The parent meeting changed. Refresh before continuing.');
            }
            foreach ($change['tags'] as $slug) {
                $term=get_term_by('slug',$slug,'scca_issue_tag');
                $new=$term?['term_id'=>$term->term_id]:wp_insert_term(scca_activity_topics()[$slug]??ucwords(str_replace('-',' ',$slug)),'scca_issue_tag',['slug'=>$slug]);
                scca_mtw_require(!is_wp_error($new) && !is_wp_error(wp_set_object_terms($id,[(int)$new['term_id']],'scca_issue_tag',true)),'Could not assign a tag.');
            }
            foreach ($change['meta'] as $key=>$value) {
                update_post_meta($id,'_scca_'.$key,$value);
                scca_mtw_require(scca_info($id,$key)===$value,'Could not save meeting controls.');
            }
            if (get_post_status($id)!==$change['status']) {
                $result=wp_update_post(['ID'=>$id,'post_status'=>$change['status']],true);
                scca_mtw_require(!is_wp_error($result) && get_post_status($id)===$change['status'],'WordPress could not change publication status.');
            }
            $count++;
        }
        return $count;
    });
}

add_action('admin_post_scca_desk',function(){
    check_admin_referer('scca_desk');
    if (empty($_POST['reviewed'])) wp_die('Confirm the review before saving.');
    try {
        $count=scca_desk_apply(wp_parse_id_list($_POST['ids']??''),sanitize_key($_POST['op']??''),(string)($_POST['signature']??''));
    } catch (Exception $e) {
        wp_die(esc_html($e->getMessage().' Check the list before retrying. Earlier changes may have saved.'),'Meeting controls',['back_link'=>true]);
    }
    wp_safe_redirect(scca_desk_url(['changed'=>$count]));exit;
});
