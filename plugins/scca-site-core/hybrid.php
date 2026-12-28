<?php
defined('ABSPATH') || exit;

function scca_slots(){
    return ['action'=>'Take action','organize'=>'Organize','history'=>'History feature','board'=>'Board & Staff','land'=>'Land Acknowledgment','news'=>'News directory','contact'=>'Contact'];
}
function scca_labels(){
    return ['eyebrow'=>'Featured reporting','action'=>'Take action','organize'=>'Organize with SCCA','decisions'=>'Upcoming government decisions','news'=>'News & analysis','history'=>'From the archives','calendar'=>'All meetings','more'=>'Read more','name'=>'Sonoma County Conservation Action'];
}
function scca_eligible($id){
    if(!$id || scca_test_only($id)) return false;
    if(!in_array(get_post_type($id),['post','page'],true)) return scca_open($id);
    return get_post_status($id)==='publish' && !get_post_field('post_password',$id);
}
function scca_placeholder(){
    return !empty(scca_config()['lorem']);
}
function scca_hybrid_controls($c){
    echo '<h2>Homepage sections</h2><p>Choose published entries. Edit the title, excerpt, featured image and body in each entry. A blank action uses the latest active action. A blank organizing slot uses an active coalition. News uses recent posts. Mark meetings for the column in Organizing details.</p>';
    echo '<label><input type="checkbox" name="lorem" value="1" '.checked(!empty($c['lorem']),true,false).'> Show Lorem ipsum in empty areas and pages (visible to everyone on this site)</label>';
    foreach(scca_slots() as $key=>$label){
        $id=$c['slots'][$key]??0;
        echo '<label>'.esc_html($label).' ';
        scca_picker('slots['.$key.']',$id,array_merge(['page','post'],array_keys(scca_types())));
        echo '</label>';
        if($id && current_user_can('edit_post',$id)) echo '<a href="'.esc_url(get_edit_post_link($id)).'">Edit '.esc_html(get_the_title($id)).'</a>';
    }
    echo '<details><summary style="cursor:pointer;padding:14px 0">Section headings and link labels</summary>';
    foreach(scca_labels() as $k=>$v) printf('<label>%s<input class="widefat" name="labels[%s]" value="%s"></label>',esc_html($v),esc_attr($k),esc_attr($c['labels'][$k]??$v));
    echo '</details>';
}
function scca_save_hybrid($new,$data){
    $new['lorem']=!empty($data['lorem']);
    foreach(scca_slots() as $k=>$label) $new['slots'][$k]=absint($data['slots'][$k]??0);
    foreach(scca_labels() as $k=>$v) $new['labels'][$k]=sanitize_text_field($data['labels'][$k]??'')?:$v;
    return $new;
}
add_action('init',function(){add_post_type_support('page','excerpt');},20);
if (is_file(__DIR__.'/import.php')) require_once __DIR__.'/import.php';

// Keep editorial links editable even when a regular page is used as a homepage feature.
function scca_link_fields(){
    return ['credit'=>'Headline label or source date','url'=>'Button destination (HTTPS)','label'=>'Button text','original'=>'News headline destination (HTTPS, blank for local story)'];
}
add_action('add_meta_boxes',function(){
    if(!current_user_can('edit_others_posts')) return;
    add_meta_box('scca-links','SCCA homepage links',function($post){
        wp_nonce_field('scca_links_'.$post->ID,'scca_link_token');
        $snap=[];
        foreach(scca_link_fields() as $key=>$unused) $snap[$key]=scca_info($post->ID,$key);
        echo '<input type="hidden" name="scca_links_version" value="'.esc_attr(wp_hash(serialize($snap))).'">';
        foreach(scca_link_fields() as $key=>$label){
            printf('<p><label>%s<input class="widefat" type="%s" name="hybrid_links[%s]" value="%s"></label></p>',esc_html($label),in_array($key,['original','url'],true)?'url':'text',esc_attr($key),esc_attr(scca_info($post->ID,$key)));
        }
    },['page','post'],'normal');
});
add_action('save_post',function($id){
    if(!isset($_POST['scca_link_token'],$_POST['hybrid_links']) || !is_array($_POST['hybrid_links']) || !in_array(get_post_type($id),['page','post'],true) ||
       !current_user_can('edit_others_posts') || !current_user_can('edit_post',$id) || wp_is_post_autosave($id) || wp_is_post_revision($id) ||
       !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['scca_link_token'])),'scca_links_'.$id)) return;
    if (isset($_POST['scca_links_version'])) {
        $snap=[];
        foreach(scca_link_fields() as $key=>$unused) $snap[$key]=scca_info($id,$key);
        if (!is_string($_POST['scca_links_version']) || !hash_equals(wp_hash(serialize($snap)),$_POST['scca_links_version'])) {
            set_transient('scca_org_error_'.get_current_user_id().'_'.$id,__('Another editor changed the homepage links. Reload before retrying.','scca-site-core'),120);
            return;
        }
    }
    foreach(scca_link_fields() as $key=>$label){
        $value=sanitize_text_field(wp_unslash($_POST['hybrid_links'][$key]??''));
        if(in_array($key,['original','url'],true)) $value=scca_link($value);
        update_post_meta($id,'_scca_'.$key,wp_slash($value));
    }
});
