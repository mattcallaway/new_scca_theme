<?php
// Run only on an isolated, local WordPress with Site Core and SCCA Action active.
if (PHP_SAPI!=='cli' || getenv('SCCA_DISPOSABLE')!=='yes' || empty($argv[1])) exit(2);
define('WP_ADMIN',true);
$_SERVER['HTTP_HOST']='localhost';
$_SERVER['REQUEST_URI']='/wp-admin/';
require $argv[1];
if (wp_get_environment_type()!=='local' || !function_exists('scca_activity_data') || !function_exists('sca_hub_result')) exit(3);
require_once ABSPATH.'wp-admin/includes/admin.php';
add_filter('pre_wp_mail','__return_true');
$admin=(int)get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0];
wp_set_current_user($admin);
foreach (['_maybe_update_core','_maybe_update_plugins','_maybe_update_themes'] as $check) remove_action('admin_init',$check);
do_action('admin_init');
$created=[];
function hub_assert($ok,$text){
    if (!$ok) throw new RuntimeException('Failed: '.$text);
    echo 'PASS '.$text.PHP_EOL;
}
function hub_fixture($type,$title,$meta=[],$status='publish',$password='',$date=''){
    global $created;
    $args=['post_type'=>$type,'post_title'=>$title,'post_status'=>$status,'post_password'=>$password,'meta_input'=>$meta];
    if ($date) $args['post_date']=$date.' 08:00:00';
    $id=wp_insert_post($args,true);
    if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    $created[]=$id;
    return $id;
}
function hub_selection($place,$topic,$data){
    return scca_activity_selection(['scca_place'=>$place,'scca_topic'=>$topic],$data);
}
$slug='fixture-'.wp_generate_uuid4();
$term=wp_insert_term($slug,'scca_issue_tag');
$tid=(int)$term['term_id'];
try {
    $today=scca_clock()->format('Y-m-d');
    $earlier=scca_clock()->modify('-1 day')->format('Y-m-d');
    $later=scca_clock()->modify('+1 day')->format('Y-m-d');
    $city=(int)get_term_by('slug','city-of-sonoma','scca_location')->term_id;
    $county=(int)get_term_by('slug','sonoma-county','scca_location')->term_id;
    hub_assert($city && $county && $city!==$county,'city and county have distinct tags');
    $old=hub_fixture('post','First story',[],'publish','','2022-01-01');
    $new=hub_fixture('post','Newer story',[],'publish','','2024-06-01');
    $regional=hub_fixture('post','County story');
    $untagged=hub_fixture('post','Do not infer a tag from Water');
    $protected=hub_fixture('post','Protected article',[],'publish','testing');
    $draft=hub_fixture('post','Unpublished article',[],'draft');
    foreach ([$old,$new,$protected,$draft] as $id) wp_set_object_terms($id,[$city],'scca_location');
    wp_set_object_terms($regional,[$county],'scca_location');
    $area=['_scca_org_areas'=>['city-of-sonoma']];
    $active=hub_fixture('scca_action','Ends today',$area+['_scca_end'=>$today,'_scca_url'=>'https://example.invalid/act']);
    $expired=hub_fixture('scca_action','Closed',$area+['_scca_end'=>$earlier]);
    $undated=hub_fixture('scca_action','Undated',$area);
    $paused=hub_fixture('scca_action','Paused',$area+['_scca_end'=>$later,'_scca_paused'=>'1']);
    $body=hub_fixture('scca_body','Internal body title',$area,'draft');
    $fields=['_scca_org_body'=>$body,'_scca_date'=>$earlier,'_scca_org_status'=>'pending'];
    $meeting=hub_fixture('scca_meeting','Published meeting',$fields);
    $stop=hub_fixture('scca_meeting','Cancelled',array_merge($fields,['_scca_org_status'=>'cancelled']));
    $item=['_scca_org_meeting'=>$meeting,'_scca_org_number'=>'07.B','_scca_org_summary'=>'Summary',
        '_scca_org_why'=>'Local impact','_scca_org_points'=>'Hidden talking points','_scca_note'=>'Secret note'];
    $approved=hub_fixture('scca_item','Reviewed decision',$item+['_scca_public_item'=>'1']);
    $hidden=hub_fixture('scca_item','Internal proposal',$item);
    $cancelled=hub_fixture('scca_item','Withdrawn',array_merge($item,['_scca_org_meeting'=>$stop,'_scca_public_item'=>'1']));
    $future=hub_fixture('scca_meeting','Scheduled meeting',array_merge($fields,['_scca_date'=>$later,'_scca_org_status'=>'scheduled']));
    foreach ([$old,$new,$regional,$protected,$draft,$active,$expired,$undated,$paused,$approved,$hidden,$cancelled,$future] as $id) {
        wp_set_object_terms($id,[$tid],'scca_issue_tag');
    }
    wp_set_current_user(0);
    $data=scca_activity_data();
    $s=hub_selection('city-of-sonoma',$slug,$data);
    hub_assert(array_column($s['alerts'],'id')===[$active],'inclusive deadline and exclusion of expired, paused and undated alerts');
    hub_assert(array_column($s['recent'],'id')===[$approved,$new,$old],'agenda date before historical post dates in descending order');
    hub_assert(array_column($s['upcoming'],'id')===[$future],'future meetings remain separate');
    hub_assert(array_column(hub_selection('sonoma-county',$slug,$data)['recent'],'id')===[$regional],'county articles only');
    hub_assert(count(hub_selection('',$slug,$data)['recent'])===4,'cross-jurisdiction issue view');
    hub_assert(!hub_selection('windsor',$slug,$data)['recent'],'empty intersection');
    hub_assert(!hub_selection(['bad'],'',$data)['valid'] && !hub_selection('','not-a-fixture-topic',$data)['valid'],'reject invalid choices');
    hub_assert(in_array($new,array_column(hub_selection('city-of-sonoma','',$data)['recent'],'id'),true),'place-only archive includes articles');
    foreach ([$protected,$draft,$untagged,$hidden,$cancelled,$expired,$paused] as $id) hub_assert(!isset($data['rows'][$id]),'excluded record #'.$id);
    ob_start();
    sca_hub_result($s);
    foreach ($s['recent'] as $row) sca_hub_row($row);
    $html=ob_get_clean();
    hub_assert(strpos($html,'07.B')!==false && strpos($html,'Why it matters')!==false && strpos($html,'Local impact')!==false,'render reviewed fields');
    hub_assert(strpos($html,'scca_topic='.$slug)!==false && strpos($html,'scca_place=city-of-sonoma')!==false,'shareable links');
    hub_assert(!preg_match('/Secret note|Hidden talking points|Internal body title|Internal proposal|Withdrawn/',$html),'private fields excluded');
    hub_assert(!is_post_type_viewable('scca_item'),'internal route remains private');
    echo 'WordPress '.get_bloginfo('version').' PHP '.PHP_VERSION.PHP_EOL;
} finally {
    wp_set_current_user($admin);
    foreach (array_reverse($created) as $id) wp_delete_post($id,true);
    wp_delete_term($tid,'scca_issue_tag');
}
