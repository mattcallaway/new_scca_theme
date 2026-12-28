<?php
// Run solely on a disposable local WordPress install with clean Site Core active.
// Usage: SCCA_DISPOSABLE=yes php tests/check-g1-visibility.php /path/to/wp-load.php
if (PHP_SAPI!=='cli' || getenv('SCCA_DISPOSABLE')!=='yes' || empty($argv[1])) exit(2);
$_SERVER['HTTP_HOST']='localhost';
$_SERVER['REQUEST_URI']='/';
define('REST_REQUEST',true);
require $argv[1];
if (wp_get_environment_type()!=='local' || !function_exists('scca_fixture_ids') || !scca_desk_demo_allowed()) exit(3);
require_once ABSPATH.'wp-admin/includes/admin.php';
add_filter('pre_wp_mail','__return_true');
function g1_expect($ok,$label) {
    if (!$ok) throw new RuntimeException($label);
    echo "PASS $label\n";
}
function g1_request($route,$context='view') {
    $request=new WP_REST_Request('GET',$route);
    $request->set_param('context',$context);
    return rest_do_request($request);
}
function g1_ids($args) {
    return get_posts($args+['post_status'=>'publish','fields'=>'ids','posts_per_page'=>-1]);
}
function g1_denied($callback) {
    try { $callback(); } catch (RuntimeException $e) { return true; }
    return false;
}
$ids=$users=[];
$admin=(int)get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0];
wp_set_current_user($admin);
$mark='G1-RUNTIME-CANARY-'.wp_generate_password(8,false,false);
$fixture_fields=['_scca_date'=>scca_clock()->modify('+2 days')->format('Y-m-d'),'_scca_org_status'=>'scheduled'];
$make=function($type,$title,$meta)use(&$ids,$fixture_fields){
    $id=wp_insert_post(['post_type'=>$type,'post_status'=>'publish','post_title'=>$title,'meta_input'=>$meta+$fixture_fields],true);
    if (is_wp_error($id)) throw new RuntimeException($id->get_error_message());
    $ids[]=$id;return $id;
};
try {
    $m=$make('scca_meeting',$mark,['_scca_org_source_key'=>'scca-demo:g1-marker']);
    $legacy=$make('post',$mark.' legacy',['_scca_sample'=>'1']);
    $ordinary=$make('scca_meeting',$mark.' ordinary',[]);
    $plain=$make('post',$mark.' plain',[]);
    g1_expect(!scca_test_only($m) && !scca_test_only($legacy),'loopback permits fixtures');
    $home=$site='https://gomadr.com';
    $home_filter=function()use(&$home){return $home;};
    $site_filter=function()use(&$site){return $site;};
    add_filter('pre_option_home',$home_filter);
    add_filter('pre_option_siteurl',$site_filter);
    wp_set_current_user(0);
    g1_expect(scca_desk_demo_allowed() && !scca_test_only($m),'approved staging host permits demos');
    g1_expect(in_array($m,g1_ids(['post_type'=>'scca_meeting']),true),'approved staging query includes demo');
    g1_expect(g1_request('/wp/v2/scca_meeting/'.$m)->get_status()===200,'approved staging REST includes demo');
    $home=$site='https://example.invalid';
    g1_expect(!scca_desk_demo_allowed(),'unapproved host denies demo publication');
    g1_expect(scca_test_only($m) && scca_test_only($legacy) && !scca_test_only($ordinary) && !scca_test_only($plain),'marker-based suppression');
    $all=g1_ids(['post_type'=>['post','scca_meeting']]);
    g1_expect(!array_intersect([$m,$legacy],$all) && !array_diff([$ordinary,$plain],$all),'ordinary public queries');
    $only=g1_ids(['post_type'=>['post','scca_meeting'],'post__in'=>[$m,$legacy,$ordinary]]);
    g1_expect($only===[$ordinary],'explicit includes filter');
    g1_expect(!g1_ids(['post_type'=>'scca_meeting','post__in'=>[$m]]),'empty explicit include fails closed');
    g1_expect(!g1_ids(['post_type'=>'scca_meeting','p'=>$m]),'numeric query denies fixture');
    $found=g1_ids(['post_type'=>['post','scca_meeting'],'s'=>$mark]);
    g1_expect(!array_intersect([$m,$legacy],$found) && !array_diff([$ordinary,$plain],$found),'search query');
    g1_expect(g1_request('/wp/v2/scca_meeting/'.$m)->get_status()===404,'REST meeting single denied');
    g1_expect(g1_request('/wp/v2/posts/'.$legacy)->get_status()===404,'REST legacy single denied');
    g1_expect(g1_request('/wp/v2/scca_meeting/'.$ordinary)->get_status()===200,'REST ordinary single allowed');
    $collection=g1_request('/wp/v2/scca_meeting')->get_data();
    g1_expect(!in_array($m,array_column($collection,'id'),true),'REST collection denies fixture');
    $sitemap=new WP_Sitemaps_Posts();
    $urls=array_column($sitemap->get_url_list(1,'scca_meeting'),'loc');
    g1_expect(!in_array(get_permalink($m),$urls,true) && in_array(get_permalink($ordinary),$urls,true),'child sitemap excludes marker');
    g1_expect(!get_oembed_response_data($m,600),'oEmbed response denied');
    g1_expect(!scca_eligible($legacy) && scca_eligible($plain),'ordinary homepage slot suppression');

    $closed=$make('scca_action',$mark.' expired',['_scca_end'=>'2000-01-01','_scca_url'=>'https://example.invalid/closed','_scca_note'=>'G1-PRIVATE-CANARY']);
    $active=$make('scca_action',$mark.' active',['_scca_end'=>$fixture_fields['_scca_date'],'_scca_url'=>'https://example.invalid/active']);
    add_shortcode('g1_closed_form',function(){ return '<form action="https://example.invalid/closed-shortcode"></form>'; });
    wp_set_current_user($admin);
    wp_update_post(['ID'=>$closed,'post_content'=>'Historical record <a href="https://example.invalid/closed">Old ask</a> [g1_closed_form] https://example.invalid/closed-raw','post_excerpt'=>'Old link https://example.invalid/closed-excerpt']);
    wp_update_post(['ID'=>$active,'post_content'=>'<a href="https://example.invalid/active">Open ask</a>']);
    wp_set_current_user(0);
    $closed_data=g1_request('/wp/v2/scca_action/'.$closed)->get_data();
    $closed_json=wp_json_encode($closed_data,JSON_UNESCAPED_SLASHES);
    g1_expect(!preg_match('~example[.]invalid/closed|G1-PRIVATE-CANARY|<form~',$closed_json) && strpos($closed_json,'Historical record')!==false,'closed REST history without links or staff note');
    $active_json=wp_json_encode(g1_request('/wp/v2/scca_action/'.$active)->get_data(),JSON_UNESCAPED_SLASHES);
    g1_expect(strpos($active_json,'example.invalid/active')!==false,'open participation remains');
    g1_expect(!scca_destination($closed) && scca_destination($active),'closed destination suppressed; active retained');
    $GLOBALS['post']=get_post($closed);setup_postdata($GLOBALS['post']);
    g1_expect(!preg_match('~example[.]invalid/closed|<form~',get_the_content_feed('rss2')),'closed feed body excludes old links');
    g1_expect(!preg_match('~example[.]invalid/closed~',get_the_excerpt($closed)),'closed excerpt excludes old links');

    foreach (['editor','subscriber'] as $role) {
        $id=wp_insert_user(['user_login'=>'g1-'.wp_generate_password(10,false,false),'user_pass'=>wp_generate_password(32),'role'=>$role]);
        if (is_wp_error($id)) throw new RuntimeException('Role fixture creation failed.');
        $users[$role]=$id;
    }
    foreach (['administrator'=>$admin]+$users+['anonymous'=>0] as $role=>$user) {
        wp_set_current_user($user);
        g1_expect(!has_action('wp_ajax_scca_import') && !has_action('wp_ajax_nopriv_scca_import'),"$role clean starter absent");
        g1_expect(g1_denied(function(){scca_desk_plan([],'demo_on');}),"$role unapproved demo activation denied");
        $locks=0;
        $observe=function()use(&$locks){$locks++;};
        add_action('add_option_scca_mtw_busy',$observe);
        g1_expect(g1_denied(function(){scca_desk_apply([],'demo_on','invalid');}) && $locks===0,"$role denied before shared lock");
        remove_action('add_option_scca_mtw_busy',$observe);
        if (in_array($role,['subscriber','anonymous'],true)) {
            g1_expect(g1_denied(function(){scca_desk_plan([],'demo_off');}),"$role unapproved demo withdrawal denied");
            g1_expect(g1_request('/wp/v2/scca_meeting/'.$m,'edit')->get_status()===404,"$role cannot edit restricted REST record");
        } else {
            g1_expect(g1_request('/wp/v2/scca_meeting/'.$m,'edit')->get_status()===200,"$role authorized REST editor");
            g1_expect(scca_desk_block(get_post($m),'activate',scca_clock()->format('Y-m-d'))!=='' && !scca_desk_plan([$m],'activate')['rows'],"$role cannot activate via generic desk action");
        }
        g1_expect(g1_request('/wp/v2/scca_meeting/'.$m)->get_status()===404,"$role public REST view denied");
    }
    foreach ([
        ['https://gomadr.com','https://example.invalid'],
        ['https://example.invalid','https://gomadr.com'],
        ['https://example.invalid','https://example.invalid'],
        ['https://gomadr.com','https://www.gomadr.com'],
        ['http://localhost','http://127.0.0.1']
    ] as [$home,$site]) {
        g1_expect(!scca_desk_demo_allowed(),"host mismatch or unapproved pair $home / $site");
    }
    $home=$site='https://gomadr.com';
    g1_expect(scca_desk_demo_allowed(),'approved staging restored');
    foreach (['administrator'=>$admin]+$users+['anonymous'=>0] as $role=>$user) {
        wp_set_current_user($user);
        $denied=g1_denied(function(){scca_desk_plan([],'demo_on');});
        g1_expect($denied===in_array($role,['subscriber','anonymous'],true),"$role approved staging demo role boundary");
    }
    wp_set_current_user($admin);
    $old=get_option('scca_config');
    $cfg=scca_config();$cfg['lorem']=false;update_option('scca_config',$cfg);
    try { g1_expect(!sca_preview_content(),'Homepage switch off'); }
    finally { update_option('scca_config',$old); }
    echo "PASS G1 clean public runtime and role checks\n";
} finally {
    remove_filter('pre_option_home',$home_filter??'__return_false');
    remove_filter('pre_option_siteurl',$site_filter??'__return_false');
    wp_set_current_user($admin);
    foreach ($ids as $id) wp_delete_post($id,true);
    foreach ($users as $id) wp_delete_user($id);
}
