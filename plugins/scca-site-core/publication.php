<?php
/** Public fixture containment. Synthetic rows remain available to staff. */
defined('ABSPATH') || exit;

// The existing demo allowlist owns stored fixture visibility. Labeled
// visual placeholders have their own theme marker and Homepage switch.

// Resolve existing, explicit provenance markers, never titles or starter ID maps.
// Query once per request. Include drafts so a stale public query is also excluded.
function scca_fixture_ids($reset=false) {
    static $ids=null;
    if ($reset) { $ids=null; return []; }
    if ($ids!==null) return $ids;
    global $wpdb;
    $ids=array_map('intval',$wpdb->get_col($wpdb->prepare(
        "SELECT DISTINCT post_id FROM {$wpdb->postmeta}
         WHERE (meta_key=%s AND meta_value NOT IN ('','0'))
            OR (meta_key=%s AND meta_value LIKE %s)",
        '_scca_sample','_scca_org_source_key',$wpdb->esc_like('scca-demo:').'%'
    )));
    return $ids;
}
foreach (['added_post_meta','updated_post_meta','deleted_post_meta'] as $hook) {
    add_action($hook,function($meta_id,$id,$key){
        if (in_array($key,['_scca_sample','_scca_org_source_key'],true)) scca_fixture_ids(true);
    },10,3);
}

// Only privileged editor requests are exempt. Ordinary public views remain
// contained even when a staff member happens to be signed in.
function scca_fixture_editor_query() {
    if (!current_user_can('edit_others_posts')) return false;
    if (is_admin()) return true;
    return defined('REST_REQUEST') && REST_REQUEST && ($_GET['context']??'')==='edit';
}

// WP_Query is shared by archives, search, feeds, REST collections and sitemaps.
// WP_Query ignores post__not_in when post__in is present; account for both.
add_action('pre_get_posts',function($q){
    if (scca_desk_demo_allowed() || scca_fixture_editor_query()) return;
    $ids=scca_fixture_ids();
    if (!$ids) return;
    // WordPress handles explicit numeric IDs before post__not_in. Preserve
    // the single-query shape, but use an impossible inclusion for restricted IDs.
    foreach (['p','page_id','attachment_id'] as $key) {
        if (in_array((int)$q->get($key),$ids,true)) {
            $q->set($key,0);
            $q->set('post__in',[0]);
        }
    }
    $include=(array)$q->get('post__in');
    if ($include) $q->set('post__in',array_values(array_diff($include,$ids))?:[0]);
    $q->set('post__not_in',array_values(array_unique(array_merge((array)$q->get('post__not_in'),$ids))));
},99);

// The direct numeric lookup and permalink must not depend on an archive query.
add_action('template_redirect',function(){
    if (is_singular() && scca_test_only(get_queried_object_id())) {
        nocache_headers();
        wp_die('Not found.','Not found.',['response'=>404]);
    }
},0);

// A REST single can resolve get_post() directly, bypassing WP_Query.
add_filter('rest_pre_dispatch',function($result,$server,$request){
    if ($result!==null || scca_desk_demo_allowed() || !in_array($request->get_method(),['GET','HEAD'],true)) return $result;
    if (!preg_match('#^/wp/v2/([^/]+)/([0-9]+)(?:/|$)#D',$request->get_route(),$match)) return $result;
    $id=(int)$match[2];
    if (!scca_test_only($id)) return $result;
    $type=get_post_type_object(get_post_type($id));
    if (!$type || ($type->rest_base?:$type->name)!==$match[1]) return $result;
    if ($request->get_param('context')==='edit' && current_user_can('edit_post',$id)) return $result;
    return new WP_Error('rest_post_invalid_id','Invalid post ID.',['status'=>404]);
},10,3);

add_filter('oembed_response_data',function($data,$post){
    return scca_test_only($post->ID)?false:$data;
},99,2);

// Render closed organizing bodies as readable history, never execute their
// stored shortcodes or forms. Public REST and feeds bypass the singular renderer.
function scca_closed_projection($post) {
    return $post && isset(scca_types()[$post->post_type])
        && (!scca_open($post->ID) || scca_info($post->ID,'sample')
            || strpos(scca_info($post->ID,'org_source_key'),'scca-demo:')===0);
}
function scca_closed_text($body) {
    $text=wp_strip_all_tags(strip_shortcodes($body));
    return esc_html(preg_replace('~(?:https?://|mailto:)[^\s<>"]+~i','[closed link]',$text));
}
add_filter('the_content',function($body){
    if (is_admin() || !scca_closed_projection(get_post()) || post_password_required()) return $body;
    return scca_closed_text($body);
},0);
add_filter('get_the_excerpt',function($text,$post){
    if (is_admin() || !scca_closed_projection($post) || post_password_required($post)) return $text;
    return scca_closed_text($text);
},99,2);
