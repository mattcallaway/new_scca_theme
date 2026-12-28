<?php
// Isolated local install only. Arguments: wp-load.php, November Section 3, December event.
if (PHP_SAPI!=='cli' || getenv('SCCA_DISPOSABLE')!=='yes' || count($argv)!==4) exit(2);
define('WP_ADMIN',true);
$_SERVER['HTTP_HOST']='localhost';
$_SERVER['REQUEST_URI']='/wp-admin/';
require $argv[1];
if (wp_get_environment_type()!=='local' || !function_exists('scca_mtw_apply')) exit(3);
require_once ABSPATH.'wp-admin/includes/admin.php';
add_filter('pre_wp_mail','__return_true');
$admin=(int)get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0];
wp_set_current_user($admin);
function mtw_test($ok,$label) {
    if (!$ok) throw new RuntimeException('FAIL '.$label);
    echo "PASS $label\n";
}
function mtw_reject($fn,$label) {
    try { $fn(); } catch (RuntimeException $e) {mtw_test(true,$label);return;}
    mtw_test(false,$label);
}
function mtw_import_test($j,$edits=[],$omit=[]) {
    $plan=scca_mtw_plan($j);
    return scca_mtw_apply($j,array_diff_key($plan,array_flip($omit)),$edits,wp_hash(serialize($plan)));
}
$j=scca_mtw_parse(file_get_contents($argv[2]));
$event=scca_mtw_parse(file_get_contents($argv[3]));
mtw_test(count($j['meetings'])===7 && count($j['agenda_items'])===17,'weekly companion');
mtw_test(count($event['events'])===1,'event fragment');
foreach ([
    'bad time'=>['meetings',0,'start_time','24:69'],
    'bad jurisdiction'=>['meetings',1,'jurisdiction','sonoma'],
    'unsafe URL'=>['meetings',0,'participation_url','javascript:alert(1)'],
    'repeated ref'=>['meetings',1,'ref','m01'],
    'missing parent'=>['agenda_items',1,'meeting_ref','x'],
    'HTML'=>['agenda_items',2,'title','<script>test</script>'],
    'forced promotion'=>['agenda_items',1,'promote',true]
] as $case=>$rule) {
    $bad=$j;
    $bad[$rule[0]][$rule[1]][$rule[2]]=$rule[3];
    mtw_reject(function()use($bad){scca_mtw_parse(wp_json_encode($bad));},$case);
}
$bad=$j;
$bad['counts']['meetings']=0;
mtw_reject(function()use($bad){scca_mtw_parse(wp_json_encode($bad));},'bad count');
mtw_reject(function(){scca_mtw_parse('{');},'bad JSON');
mtw_reject(function(){scca_mtw_parse(str_repeat(' ',1048577));},'oversize');
wp_set_current_user(0);
mtw_reject(function()use($j){mtw_import_test($j);},'anonymous cannot apply');
wp_set_current_user($admin);
$plan=scca_mtw_plan($j);
mtw_test(array_count_values(array_column($plan,'state'))===['new'=>32],'isolated first run');
$items=array_keys(array_filter($plan,function($row){return $row['group']==='item';}));
mtw_reject(function()use($j,$items){mtw_import_test($j,[$items[0]=>['tags'=>'bad tag']]);},'reject invalid edits before insertion');
mtw_test(array_count_values(array_column(scca_mtw_plan($j),'state'))===['new'=>32],'rejected edits create no records');
$batch=mtw_import_test($j,[$items[0]=>['summary'=>'Reviewed draft','tags'=>'water, open-space','priority'=>'1']]);
$log=get_post_meta($batch,'_scca_log',true);
mtw_test(count($log['created'])===32 && $log['state']==='complete','batch journal');
foreach ($log['created'] as $id=>$fingerprint) {
    if (get_post_status($id)!=='draft' || $fingerprint!==scca_mtw_snapshot($id)) throw new Exception('Draft safety failed');
}
mtw_test(true,'all draft fingerprints match');
$again=scca_mtw_plan($j);
mtw_test(array_count_values(array_column($again,'state'))===['existing'=>32],'duplicate detection');
$id=$again[$items[0]]['id'];
mtw_test(scca_structure_read($id)['summary']==='Reviewed draft' && get_post_meta($id,'_scca_mtw_tags',true)===['water','open-space']
    && get_post_meta($id,'_scca_mtw_priority',true)==='review','review edits, suggestions and priority');
$source=get_post_meta($id,'_scca_mtw_source',true);
mtw_test($source['issue_summary']===$j['agenda_items'][0]['issue_summary'],'source survives edits');
mtw_reject(function()use($j){mtw_import_test($j);},'identical import is a no-op');
mtw_reject(function()use($j,$plan){scca_mtw_apply($j,$plan,[],wp_hash(serialize($plan)));},'stale preview rejected');
$fix=$j;
$fix['scope']='correction';
$fix['edition']['revision']=2;
$fix['meetings'][0]['start_time']='16:55';
$fix=scca_mtw_parse(wp_json_encode($fix));
$states=array_count_values(array_column(scca_mtw_plan($fix),'state'));
mtw_test(!empty($states['conflict']) && !empty($states['blocked']) && empty($states['new']),'correction held with dependent records');
$fix['meetings'][0]['date']='2026-11-17';
mtw_test(empty(array_count_values(array_column(scca_mtw_plan($fix),'state'))['new']),'possible reschedule held');
$full=$j;
$full['scope']='weekly_edition';
$full['events']=$event['events'];
$full['counts']['events']=1;
mtw_test(count(scca_mtw_parse(wp_json_encode($full))['events'])===1,'combined weekly file');
$e=mtw_import_test($event);
$one=get_post_meta($e,'_scca_log',true);
$eid=key($one['created']);
mtw_test(count($one['created'])===1 && get_post_type($eid)==='scca_event' && scca_info($eid,'date')==='2026-12-10' && !scca_info($eid,'url'),'event isolated and RSVP inactive');
scca_mtw_undo($e);
mtw_test(get_post_status($eid)==='trash' && get_post_status($id)==='draft','event rollback isolated');
update_post_meta($id,'_scca_org_summary','Later staff edit');
mtw_reject(function()use($batch){scca_mtw_undo($batch);},'edited batch protected');
update_post_meta($id,'_scca_org_summary','Reviewed draft');
$pin=wp_insert_post(['post_type'=>'scca_placement','post_title'=>'Local test','post_status'=>'draft','meta_input'=>['_scca_org_target'=>$id]]);
mtw_reject(function()use($batch){scca_mtw_undo($batch);},'dependent pin protected');
wp_delete_post($pin,true);
scca_mtw_undo($batch);
mtw_test(get_post_status($id)==='trash' && get_post_meta($batch,'_scca_log',true)['state']==='rolled back','rollback completes');
$small=mtw_import_test($j,[],[$items[0]]);
mtw_test(count(get_post_meta($small,'_scca_log',true)['created'])===31,'exclude one item and reimport after rollback');
scca_mtw_undo($small);
echo 'WordPress '.get_bloginfo('version').' PHP '.PHP_VERSION.PHP_EOL;
