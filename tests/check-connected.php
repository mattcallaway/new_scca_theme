<?php
// Run only in a fresh disposable local installation. Leave fixtures only for a local browser rehearsal.
if (PHP_SAPI!=='cli' || getenv('SCCA_DISPOSABLE')!=='yes' || empty($argv[1])) exit(2);
define('WP_ADMIN',true);
$_SERVER['HTTP_HOST']='localhost'; $_SERVER['REQUEST_URI']='/wp-admin/';
require $argv[1];
if (wp_get_environment_type()!=='local' || !function_exists('scca_scope') || !function_exists('sca_public_home')) exit(3);
require_once ABSPATH.'wp-admin/includes/admin.php';
wp_set_current_user((int)get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0]);
foreach (['_maybe_update_core','_maybe_update_plugins','_maybe_update_themes'] as $check) remove_action('admin_init',$check);
do_action('admin_init');
$ids=[];
function scope_check($ok,$message) {
    if (!$ok) throw new RuntimeException($message);
}
function scope_post($type,$title,$meta=[],$text=''){
    global $ids;
    $id=wp_insert_post(['post_type'=>$type,'post_title'=>$title,'post_content'=>$text,'post_status'=>'publish','meta_input'=>$meta],true);
    scope_check(!is_wp_error($id),'fixture failed');
    $ids[]=$id;
    return $id;
}
function scope_tags($id,$tags){
    scope_check(!is_wp_error(wp_set_object_terms($id,$tags,'scca_issue_tag')),'tags');
}
$leave=($argv[2]??'')==='--leave-local';
try {
    $n=0;
    $topics=array_keys(scca_activity_topics());
    $meetings=[];
    foreach (scca_jurisdictions() as $slug=>$name) {
        $date=scca_clock()->modify('+'.(++$n).' days')->format('Y-m-d');
        $m=scope_post('scca_meeting',$name.' · Test forum',['_scca_date'=>$date,'_scca_watch'=>'1','_scca_org_areas'=>[$slug],'_scca_time'=>'16:00','_scca_org_status'=>'scheduled']);
        $meetings[$slug]=$m;
        for ($j=0;$j<6;$j++) {
            $tags=array_slice($topics,($j%3)*3,3);
            $item=scope_post('scca_item',$name.' · '.ucfirst($tags[0]).' workshop '.($j+1),
                ['_scca_org_meeting'=>$m,'_scca_public_item'=>'1','_scca_org_number'=>(string)($j+1),
                '_scca_org_summary'=>'Review the options for local conservation and public access.',
                '_scca_org_why'=>'The proposal would guide future community planning.',
                '_scca_org_points'=>'SECRET_CANARY']);
            scope_tags($item,$tags);
        }
        scope_post('scca_item','SECRET_CANARY',['_scca_org_meeting'=>$m]);
    }
    $alert=scope_post('scca_action','Santa Rosa only',['_scca_org_areas'=>['santa-rosa'],'_scca_end'=>$date,'_scca_url'=>'https://example.invalid/comment']);
    scope_tags($alert,['water']);
    $closed=scope_post('scca_action','Expired request',['_scca_end'=>'2000-01-01','_scca_url'=>'https://example.invalid/closed']);
    $invalid=scope_post('scca_action','Missing destination',['_scca_end'=>$date]);
    $canceled=scope_post('scca_meeting','Canceled session',['_scca_date'=>$date,'_scca_org_status'=>'cancelled']);
    $bound=scope_post('scca_action','Closed with parent',['_scca_requires_meeting'=>$canceled,'_scca_end'=>$date,'_scca_url'=>'https://example.invalid/blocked']);
    update_post_meta($meetings['petaluma'],'_scca_action',$alert);
    $visible=scope_post('scca_partner','Approved partner');
    $hidden=scope_post('scca_partner','Private connection');
    update_post_meta($alert,'_scca_org_partners',[$visible]);
    update_post_meta($alert,'_scca_public_partners','1');
    $lead=scope_post('scca_issue','What’s next for a SMART station in Geyserville?',[], 'SMART approved planning for a station near Highway 128 and Remmel Road. Construction still needs funding and a separate go-ahead.');
    update_post_meta($lead,'_scca_org_partners',[$hidden]);
    scope_tags($lead,['smart']);
    if ($leave) {
        foreach (['Donate','City County Board Calendar','Get Involved','About Us','News','Contact Us','Campaigns'] as $title) scope_post('page',$title);
        update_option('scca_config',['lead'=>$lead,'slots'=>['action'=>$alert]]+scca_defaults());
    }
    wp_set_current_user(0);
    foreach ($meetings as $place=>$id) foreach ($topics as $topic) {
        $s=scca_scope(['scca_place'=>$place,'scca_topic'=>$topic]);
        scope_check($s['watched']===[$id] && count($s['groups'][$id]['items'])===2,'wrong meeting or items '.$place.' '.$topic);
        ob_start(); sca_public_home($s,get_post($lead),[],get_post($alert),null,null,null);$html=ob_get_clean();
        scope_check(strpos($html,'SECRET_CANARY')===false && strpos($html,'Geyserville')===false,'leaked content');
        scope_check((strpos($html,'Santa Rosa only')!==false)===($place==='santa-rosa' && $topic==='water'),'incorrect action');
    }
    scope_check(!scca_open($bound),'cancellation propagation');
    scope_check(array_keys(scca_scope([])['partners'])===[$visible],'partner approval');
    $_GET=['scca_place'=>'petaluma','scca_topic'=>'water'];
    $detail=scca_meeting_page($meetings['petaluma'],'unfiltered');
    scope_check(substr_count($detail,'class="agenda-detail"')===2 && !preg_match('/SECRET_CANARY|Santa Rosa only|unfiltered/',$detail),'detail isolation');
    $_GET=[];
    echo "PASS linked closure, coalition approval and scoped detail\n";
    echo "PASS 90 homepage intersections\n";
    scope_check(scca_scope([])['watched']===array_values($meetings),'queue');
    scope_check(!scca_open($closed) && !scca_open($invalid),'invalid destinations');
    scope_check(!scca_scope(['scca_place'=>['broken']])['groups'],'invalid filters');
    $_SERVER['QUERY_STRING']='scca_place=a&scca_place=b';
    scope_check(!scca_scope(scca_selection_input())['valid'],'duplicates');
    echo "PASS queue, deadlines, destination, malformed and duplicate keys\n";
} finally {
    if (!$leave) foreach (array_reverse($ids) as $id) wp_delete_post($id,true);
}
