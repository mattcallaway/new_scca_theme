<?php
// CLI only. Use a disposable local WordPress database with Site Core active.
if (PHP_SAPI!=='cli' || getenv('SCCA_DISPOSABLE')!=='yes' || empty($argv[1])) exit(2);
define('WP_ADMIN',true);
$_SERVER['HTTP_HOST']='localhost';
$_SERVER['REQUEST_URI']='/wp-admin/';
require $argv[1];
if (wp_get_environment_type()!=='local' || !function_exists('scca_structure')) exit(3);
add_filter('pre_wp_mail','__return_true');
require_once ABSPATH.'wp-admin/includes/admin.php';
wp_set_current_user((int)get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0]);
$created=[];
$terms=[];
function verify_structure($ok,$label) {
    if (!$ok) throw new RuntimeException($label);
    echo 'PASS '.$label.PHP_EOL;
}
function fixture_record($type,$title) {
    global $created;
    $id=wp_insert_post(['post_type'=>'scca_'.$type,'post_title'=>'Fixture '.$title,'post_status'=>'publish'],true);
    if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    $created[]=$id;
    return $id;
}
function fixture_form($id,$fields) {
    return ['scca_org_nonce'=>wp_create_nonce('scca_org_'.$id),'scca_org_complete'=>'1',
        'scca_org_version'=>wp_hash(serialize(scca_structure_read($id))),'scca_org'=>wp_slash($fields)];
}
function fixture_write($id,$fields) {
    $_POST=fixture_form($id,$fields);
    wp_update_post(['ID'=>$id]);
    $_POST=[];
}
try {
    $admin=get_current_user_id();
    $editor=wp_insert_user(['user_login'=>wp_generate_uuid4(),'user_pass'=>wp_generate_password(),'role'=>'editor']);
    if (is_wp_error($editor)) throw new RuntimeException('Fixture user creation failed');
    wp_set_current_user($editor);
    verify_structure(current_user_can('edit_others_posts'),'editor session');
    $areas=scca_jurisdictions();
    verify_structure(count($areas)===10 && $areas['city-of-sonoma']!==$areas['sonoma-county'],'ten jurisdictions including both Sonomas');
    foreach (scca_internal_types() as $type=>$labels) {
        $obj=get_post_type_object($type);
        verify_structure(!$obj->publicly_queryable && !$obj->show_in_rest && $obj->exclude_from_search && !isset(scca_types()[$type]),$type.' stays internal');
    }
    $body=fixture_record('body','body');
    fixture_write($body,['areas'=>['city-of-sonoma']]);
    $meeting=fixture_record('meeting','meeting');
    $week=scca_clock()->modify('next monday')->format('Y-m-d');
    update_post_meta($meeting,'_scca_date',$week);
    update_post_meta($meeting,'_scca_item','Old item');
    verify_structure(scca_open($meeting) && strpos(scca_when($meeting),'confirmed')!==false,'legacy date-only meeting');
    fixture_write($meeting,['body'=>$body,'status'=>'scheduled']);
    verify_structure(scca_info($meeting,'item')==='Old item' && scca_open($meeting),'manual meeting fields preserved');
    $issue=fixture_record('issue','issue');
    $action=fixture_record('action','action');
    $partner=fixture_record('partner','partner');
    $a=fixture_record('item','A');
    $b=fixture_record('item','B');
    $fields=['meeting'=>$meeting,'issues'=>[$issue,$issue],'partners'=>[$partner],'actions'=>[$action],
        'number'=>'07.A','summary'=>'<b>Test</b>','source'=>'https://example.invalid/agenda'];
    fixture_write($a,$fields);
    fixture_write($b,['meeting'=>$meeting,'number'=>'8']);
    $saved=scca_structure_read($a);
    verify_structure($saved['issues']===[$issue] && $saved['number']==='07.A' && $saved['summary']==='Test'
        && $saved['partners']===[$partner] && $saved['actions']===[$action],'item references, deduplication, text sanitization');
    verify_structure(wp_list_pluck(scca_agenda_items($meeting),'ID')===[$a,$b],'two items at one meeting');
    foreach (['water','open-space','smart'] as $slug) {
        $term=term_exists($slug,'scca_issue_tag');
        if (!$term) {
            $term=wp_insert_term($slug,'scca_issue_tag');
            $terms[]=(int)$term['term_id'];
        }
        wp_set_object_terms($a,[(int)$term['term_id']],'scca_issue_tag',true);
    }
    verify_structure(count(wp_get_object_terms($a,'scca_issue_tag'))===3 && wp_list_pluck(scca_agenda_items($meeting,'smart'),'ID')===[$a],'multiple issue tags and filtered lookup');
    $edition=fixture_record('edition','week');
    fixture_write($edition,['week'=>$week,'items'=>[$b,$a]]);
    verify_structure(scca_structure_read($edition)['items']===[$b,$a],'edition selection order');
    verify_structure(is_wp_error(scca_structure_validate('scca_edition',['week'=>'2026-12-27'])) &&
        is_wp_error(scca_structure_validate('scca_edition',['week'=>'2000-01-03','items'=>[$a]])),'reject non-Monday and wrong week');
    $pin=fixture_record('placement','pin');
    fixture_write($pin,['target'=>$issue,'areas'=>['city-of-sonoma'],'slot'=>'local']);
    verify_structure((int)scca_structure_read($pin)['target']===$issue,'standing issue without agenda number');
    verify_structure(is_wp_error(scca_structure_validate('scca_placement',['target'=>$a,'areas'=>['sonoma-county']])) &&
        is_wp_error(scca_structure_validate('scca_placement',['start'=>'2026-12-31','end'=>'2026-12-01'])),'reject wrong jurisdiction and reversed window');
    $result=fixture_record('outcome','result');
    fixture_write($result,['item'=>$a,'next'=>$b,'result'=>'Continuance']);
    verify_structure((int)scca_structure_read($result)['next']===$b && is_wp_error(scca_structure_validate('scca_outcome',['item'=>$a,'next'=>$a])),'outcome links and self-reference guard');
    ob_start();
    scca_structure_box(get_post($a));
    $html=ob_get_clean();
    verify_structure(strpos($html,'07.A')!==false && strpos($html,'scca_org_nonce')!==false && strpos($html,'Fixture meeting')!==false,'edit box renders saved details and nonce');
    fixture_write($a,['meeting'=>$action]);
    verify_structure(scca_structure_read($a)===$saved,'wrong reference leaves original values intact');
    $_POST=fixture_form($a,['number'=>'overwritten']);
    $_POST['scca_org_nonce']='bad';
    scca_structure_save($a,get_post($a));
    verify_structure(scca_structure_read($a)===$saved,'invalid nonce rejected');
    $stale=fixture_form($a,['number'=>'overwritten']);
    fixture_write($a,['meeting'=>$meeting,'number'=>'09']);
    $_POST=$stale;
    scca_structure_save($a,get_post($a));
    $_POST=[];
    verify_structure(scca_structure_read($a)['number']==='09','stale edit rejected');
    fixture_write($meeting,['body'=>$body,'status'=>'cancelled']);
    verify_structure(!scca_open($meeting) && !scca_destination($meeting) && !in_array($meeting,wp_list_pluck(scca_records('scca_meeting'),'ID'),true),'cancelled meeting exits active records');
    $revisions=wp_get_post_revisions($a);
    $restored=false;
    foreach ($revisions as $rev) {
        if (get_post_meta($rev->ID,'_scca_org_number',true)==='07.A') {
            wp_restore_post_revision($rev->ID);
            $restored=scca_structure_read($a)['number']==='07.A';
            break;
        }
    }
    verify_structure($restored,'WordPress revision restores prior agenda number');
    $user=new WP_User($editor);
    $user->set_role('author');
    wp_set_current_user(0);
    wp_set_current_user($editor);
    $_POST=fixture_form($a,['number'=>'unauthorized']);
    scca_structure_save($a,get_post($a));
    $_POST=[];
    verify_structure(!current_user_can('edit_post',$a) && scca_structure_read($a)['number']==='07.A','author cannot edit internal relationships');
    wp_set_current_user(0);
    verify_structure(!current_user_can('edit_post',$a) && !scca_agenda_items($meeting),'anonymous access denied');
    wp_set_current_user($admin);
    echo 'WordPress '.get_bloginfo('version').' PHP '.PHP_VERSION.PHP_EOL;
} finally {
    $_POST=[];
    wp_set_current_user($admin);
    if (isset($editor) && is_int($editor)) wp_delete_user($editor,$admin);
    foreach (array_reverse($created) as $id) wp_delete_post($id,true);
    foreach ($terms as $id) wp_delete_term($id,'scca_issue_tag');
}
