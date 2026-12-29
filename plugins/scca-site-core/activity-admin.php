<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    add_submenu_page('scca','Activity hubs','Activity hubs','edit_others_posts','scca-hubs','scca_hub_admin');
},15);

// Public summaries are opt-in. Publishing an internal planning record alone grants no visibility.
add_action('admin_post_scca_review_hubs',function(){
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    check_admin_referer('scca_review_hubs');
    $count=0;
    $enable=($_POST['decision']??'')==='include';
    $today=scca_clock()->format('Y-m-d');
    foreach ((array)($_POST['records']??[]) as $raw) {
        $id=absint($raw);
        if (!$id || get_post_type($id)!=='scca_item' || !current_user_can('edit_post',$id)) continue;
        $m=(int)get_post_meta($id,'_scca_org_meeting',true);
        if ($enable && (!scca_activity_gate(get_post($id)) || !$m || !scca_activity_meeting(get_post($m),$today))) continue;
        if ($enable) update_post_meta($id,'_scca_public_item','1');
        else delete_post_meta($id,'_scca_public_item');
        $count++;
    }
    wp_safe_redirect(add_query_arg(['page'=>'scca-hubs','reviewed'=>$count],admin_url('admin.php')));
    exit;
});

function scca_hub_admin() {
    if (!current_user_can('edit_others_posts')) return;
    $today=scca_clock()->format('Y-m-d');
    echo '<div class="wrap" style="max-width:860px"><h1>Activity hubs</h1>';
    if (isset($_GET['reviewed'])) printf('<p role="status">Processed %d eligible items.</p>',absint($_GET['reviewed']));
    echo '<p><a href="'.esc_url(scca_activity_url()).'">View all activity →</a></p>
    <h2>Tag a story or alert</h2>
    <p>On Posts, choose <strong>SCCA locations</strong> and <strong>Issue tags</strong>. Use the same issue tags on agenda items and alerts. Use Jurisdictions in Organizing relationships for actions and issues. Set a final active day on alerts. Only approved, assigned tags are used.</p>
    <p>Use Water, Open Space and SMART for the slugs water, open-space and smart. City of Sonoma and Sonoma County are separate. Location selections on meetings override body jurisdictions.</p>
    <h2>Review agenda items</h2>
    <p>Publish the meeting and individual items. Check the date and uncheck Pause on the meeting after review. Upcoming meetings need Scheduled status. Past meetings can appear as dated history. Nothing here changes the weekly watch checkbox.</p>
    <p>Only allow items whose title, number, summary, Why it matters, tags and source are ready for public use. Approval persists through later edits. Staff notes and draft talking points stay private. Suggested tags must be assigned under Issue tags.</p>';
    $page=max(1,absint($_GET['hub_page']??1));
    $q=new WP_Query(['post_type'=>'scca_item','post_status'=>['publish','pending','draft','private','future'],
        'orderby'=>'ID','order'=>'DESC','posts_per_page'=>30,'paged'=>$page]);
    if (!$q->posts) echo '<p>No agenda items yet. You can still tag articles and active alerts.</p>';
    else {
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="scca_review_hubs">';
        wp_nonce_field('scca_review_hubs');
        foreach ($q->posts as $item) {
            $id=$item->ID;
            if (!current_user_can('edit_post',$id)) continue;
            $f=scca_structure_read($id);
            $m=!empty($f['meeting'])?get_post($f['meeting']):null;
            $enabled=get_post_meta($id,'_scca_public_item',true)==='1';
            $problems=[];
            if (!scca_activity_gate($item)) $problems[]='Item is not published or is restricted';
            if (!$m || !scca_activity_gate($m)) $problems[]='Meeting missing, paused or unpublished';
            elseif (!scca_activity_meeting($m,$today)) $problems[]='Review meeting date or status';
            $tags=scca_activity_terms($id,'scca_issue_tag');
            $places=$m?scca_activity_places($m):[];
            if (!$places && !$tags) $problems[]='Add a location or issue';
            echo '<section style="padding:16px;margin:10px 0;background:#fff;overflow-wrap:anywhere">';
            echo '<label><input type="checkbox" name="records[]" value="'.intval($id).'" '.disabled($problems && !$enabled,true,false).'> <strong>'.esc_html(($f['number']??'').' '.$item->post_title).'</strong></label>';
            echo '<p>'.esc_html($problems?implode(' · ',$problems):($enabled?'Included':'Awaiting approval')).' · <a href="'.esc_url(get_edit_post_link($id)).'">Edit item</a>';
            if ($m && current_user_can('edit_post',$m->ID)) echo ' · <a href="'.esc_url(get_edit_post_link($m->ID)).'">'.esc_html('Edit meeting · '.$m->post_title).'</a>';
            echo '</p><p>'.esc_html(implode(', ',$places)?:'No location').' / '.esc_html(implode(', ',$tags)?:'No issue tags').'</p>';
            echo '<details><summary>Review public text</summary><p>'.esc_html($f['summary']??'').'</p><p>'.esc_html($f['why']??'').'</p><p>'.esc_html($f['source']??'').'</p></details></section>';
        }
        echo '<button class="button button-primary" name="decision" value="include">Include selected in hubs</button> <button class="button" name="decision" value="remove">Remove selected from hubs</button></form>';
        echo wp_kses_post((string)paginate_links(['base'=>admin_url('admin.php?page=scca-hubs&hub_page=%#%'),'format'=>'','current'=>$page,'total'=>$q->max_num_pages]));
    }
    echo '</div>';
}

// Public summaries and coalition attribution have separate editorial approvals.
add_action('add_meta_boxes_scca_item',function($post){
    if (!current_user_can('edit_others_posts')) return;
    add_meta_box('scca-credit','Public attribution',function($post){
        wp_nonce_field('scca_credit_'.$post->ID,'scca_credit_nonce');
        $snap=[scca_info($post->ID,'public_partners'),(array)get_post_meta($post->ID,'_scca_org_partners',true)];
        echo '<input type="hidden" name="scca_credit_version" value="'.esc_attr(wp_hash(serialize($snap))).'">';
        echo '<label><input type="checkbox" name="scca_public_credit" value="1" '.checked(scca_info($post->ID,'public_partners'),'1',false).'> Show coalition partners linked to this approved agenda item</label>';
    },'scca_item','side');
});
add_action('save_post_scca_item',function($id){
    if (wp_is_post_autosave($id) || wp_is_post_revision($id) || !current_user_can('edit_others_posts') || !current_user_can('edit_post',$id)
        || empty($_POST['scca_credit_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['scca_credit_nonce'])),'scca_credit_'.$id)) return;
    if (isset($_POST['scca_credit_version'])) {
        $snap=[scca_info($id,'public_partners'),(array)get_post_meta($id,'_scca_org_partners',true)];
        if (!is_string($_POST['scca_credit_version']) || !hash_equals(wp_hash(serialize($snap)),$_POST['scca_credit_version'])) {
            set_transient('scca_org_error_'.get_current_user_id().'_'.$id,__('Another editor changed partner attribution. Reload before retrying.','scca-site-core'),120);
            return;
        }
    }
    update_post_meta($id,'_scca_public_partners',empty($_POST['scca_public_credit'])?'':'1');
});
