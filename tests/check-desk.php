<?php
// Only a disposable local WordPress installation with Site Core active.
if (PHP_SAPI!=='cli' || getenv('SCCA_DISPOSABLE')!=='yes' || empty($argv[1])) exit(2);
define('WP_ADMIN',true);
$_SERVER['HTTP_HOST']='localhost';
$_SERVER['REQUEST_URI']='/wp-admin/';
require $argv[1];
if (wp_get_environment_type()!=='local' || !function_exists('scca_desk_plan')) exit(3);
require_once ABSPATH.'wp-admin/includes/admin.php';
add_filter('pre_wp_mail','__return_true');
wp_set_current_user((int)get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0]);
function desk_expect($ok,$name) {
    if (!$ok) throw new RuntimeException($name);
    echo "PASS $name\n";
}
function desk_save($m,$op) {
    $plan=scca_desk_plan([$m],$op);
    return scca_desk_apply([$m],$op,wp_hash(serialize($plan)));
}
$m=wp_insert_post(['post_type'=>'scca_meeting','post_title'=>'DEMO · Unrelated meeting','post_status'=>'draft',
    'meta_input'=>['_scca_date'=>scca_clock()->modify('+2 days')->format('Y-m-d'),'_scca_org_status'=>'pending','_scca_paused'=>'1']]);
$i=wp_insert_post(['post_type'=>'scca_item','post_title'=>'Test only','post_status'=>'draft',
    'meta_input'=>['_scca_org_meeting'=>$m,'_scca_mtw_tags'=>['water','smart'],'_scca_org_summary'=>'Test','_scca_org_why'=>'Test']]);
try {
    desk_expect($m && $i && !scca_desk_demo(get_post($m)),'demo title alone insufficient');
    $stale=wp_hash(serialize(scca_desk_plan([$m],'activate')));
    update_post_meta($m,'_scca_org_status','cancelled');
    desk_expect(!scca_desk_plan([$m],'activate')['rows'],'cancelled skipped');
    update_post_meta($m,'_scca_org_status','pending');
    update_post_meta($m,'_scca_place','New room');
    $caught=false;
    try { scca_desk_apply([$m],'activate',$stale); } catch (RuntimeException $e) { $caught=true; }
    desk_expect($caught && get_post_status($m)==='draft','stale review rejected');
    desk_expect(!scca_desk_plan([$m],'approve')['rows'],'parent required');
    desk_expect(desk_save($m,'activate')===1 && scca_open($m) && !scca_info($m,'watch') && get_post_status($i)==='draft','activate separately');
    desk_expect(desk_save($m,'show') && scca_info($m,'watch'),'show');
    desk_expect(desk_save($m,'hide') && !scca_info($m,'watch'),'hide');
    desk_expect(desk_save($m,'tags') && count(scca_activity_terms($i,'scca_issue_tag'))===2 && !scca_info($i,'public_item'),'tags alone');
    desk_expect(desk_save($m,'approve') && scca_activity_item_ready(get_post($i),get_post($m),scca_clock()->format('Y-m-d')),'public opt in');
    desk_expect(desk_save($m,'pause') && !scca_open($m),'pause');
    desk_expect(desk_save($m,'resume') && scca_open($m),'resume');
    desk_expect(desk_save($m,'withdraw') && !scca_info($i,'public_item') && get_post_status($i)==='publish','withdraw');
    update_post_meta($m,'_scca_date','2001-01-01');
    desk_expect(!scca_desk_plan([$m],'activate')['rows'],'past skipped');
    $unrelated=function(){return 'https://example.invalid';};
    add_filter('home_url',$unrelated);
    desk_expect(!scca_desk_demo_allowed(),'unknown host denied');
    remove_filter('home_url',$unrelated);
    $admin=get_current_user_id();
    wp_set_current_user(0);
    $caught=false;
    try { scca_desk_plan([$m],'pause'); } catch (RuntimeException $e) { $caught=true; }
    wp_set_current_user($admin);
    desk_expect($caught,'anonymous denied');
} finally {
    wp_delete_post($i,true);wp_delete_post($m,true);
}
