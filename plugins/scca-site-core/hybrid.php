<?php
defined('ABSPATH') || exit;

function scca_slots(){
    return ['action'=>'Take action','organize'=>'Organize','history'=>'History feature','board'=>'Board & Staff','land'=>'Land Acknowledgment','news'=>'News directory','contact'=>'Contact'];
}
function scca_labels(){
    return ['eyebrow'=>'Featured reporting','action'=>'Take action','organize'=>'Organize with SCCA','decisions'=>'Upcoming government decisions','news'=>'News & analysis','history'=>'From the archives','calendar'=>'All meetings','more'=>'Read more','name'=>'Sonoma County Conservation Action'];
}
function scca_eligible($id){
    if(!$id) return false;
    if(!in_array(get_post_type($id),['post','page'],true)) return scca_open($id);
    return get_post_status($id)==='publish' && !get_post_field('post_password',$id);
}
function scca_placeholder(){
    return !empty(scca_config()['lorem']);
}
function scca_hybrid_controls($c){
    echo '<h3>Hybrid homepage</h3><p>Choose published entries. Edit the title, excerpt, featured image and body in each entry. A blank action uses the latest active action. A blank organizing slot uses an active coalition. News uses recent posts. Mark meetings for the column in Organizing details.</p>';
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
add_action('admin_post_scca_starter',function(){
    if(!current_user_can('manage_options') || !current_user_can('publish_pages') || !current_user_can('publish_posts')) wp_die('Administrator required.');
    check_admin_referer('scca_starter');
    scca_install_starter();
    wp_safe_redirect(admin_url('admin.php?page=scca&saved=1'));exit;
});
function scca_install_starter(){
    $pack=json_decode(file_get_contents(__DIR__.'/starter.json'),true);
    if(empty($pack['entries'])) wp_die('Starter data unavailable.');
    $c=scca_config();
    $done=get_option('scca_starter_ids',[]);
    $media=get_option('scca_starter_media',[]);
    require_once ABSPATH.'wp-admin/includes/image.php';
    foreach($pack['images'] as $name=>$data){
        if(!empty($media[$name]) && wp_get_attachment_url($media[$name])) continue;
        $upload=wp_upload_bits('scca-'.sanitize_key($name).'.webp',null,base64_decode($data,true));
        if($upload['error']) wp_die(esc_html($upload['error']));
        $id=wp_insert_attachment(['post_mime_type'=>'image/webp','post_title'=>'SCCA '.sanitize_text_field($name),'post_status'=>'inherit'],$upload['file'],0,true);
        if(is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
        wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$upload['file']));
        $media[$name]=$id;
        update_option('scca_starter_media',$media,false);
    }
    foreach($pack['entries'] as $key=>$entry){
        if(isset($done[$key])) continue;
        $type=$entry['type']??'page';
        $existing=get_page_by_path($entry['slug'],OBJECT,$type);
        if($existing){
            if(!empty($entry['slot']) && scca_eligible($existing->ID) && empty($c['slots'][$key])) $c['slots'][$key]=$existing->ID;
            continue;
        }
        $body=$entry['body'];
        foreach($media as $n=>$attachment) $body=str_replace('{{'.$n.'}}',esc_url(wp_get_attachment_url($attachment)),$body);
        $id=wp_insert_post(wp_slash(['post_type'=>$type,'post_status'=>'publish','post_date'=>$entry['date']??current_time('mysql'),'post_name'=>$entry['slug'],'post_title'=>sanitize_text_field($entry['title']),'post_excerpt'=>sanitize_text_field($entry['excerpt']??''),'post_content'=>wp_kses_post($body)]),true);
        if(is_wp_error($id))wp_die(esc_html($id->get_error_message()));
        if(isset($entry['image'])) set_post_thumbnail($id,$media[$entry['image']]);
        foreach(($entry['fields']??[]) as $field=>$value) update_post_meta($id,'_scca_'.sanitize_key($field),sanitize_text_field($value));
        if($key==='lead' && !$c['lead']) $c['lead']=$id;
        if(!empty($entry['slot']) && empty($c['slots'][$key])) $c['slots'][$key]=$id;
        $done[$key]=$id;
        update_option('scca_starter_ids',$done,false);
        update_option('scca_config',$c);
    }
    if(empty($c['starter_ready'])){
        $c['starter_ready']=true;
        $c['lorem']=true;
    }
    update_option('scca_config',$c);
}

// Keep editorial links editable even when a regular page is used as a homepage feature.
function scca_link_fields(){
    return ['credit'=>'Headline label or source date','url'=>'Button destination (HTTPS)','label'=>'Button text','original'=>'News headline destination (HTTPS, blank for local story)'];
}
add_action('add_meta_boxes',function(){
    if(!current_user_can('edit_others_posts')) return;
    add_meta_box('scca-links','SCCA homepage links',function($post){
        wp_nonce_field('scca_links_'.$post->ID,'scca_link_token');
        foreach(scca_link_fields() as $key=>$label){
            printf('<p><label>%s<input class="widefat" type="%s" name="hybrid_links[%s]" value="%s"></label></p>',esc_html($label),in_array($key,['original','url'],true)?'url':'text',esc_attr($key),esc_attr(scca_info($post->ID,$key)));
        }
    },['page','post'],'normal');
});
add_action('save_post',function($id){
    if(!isset($_POST['scca_link_token'],$_POST['hybrid_links']) || !in_array(get_post_type($id),['page','post'],true) ||
       !current_user_can('edit_others_posts') || !current_user_can('edit_post',$id) || wp_is_post_autosave($id) ||
       !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['scca_link_token'])),'scca_links_'.$id)) return;
    foreach(scca_link_fields() as $key=>$label){
        $value=sanitize_text_field(wp_unslash($_POST['hybrid_links'][$key]??''));
        if(in_array($key,['original','url'],true)) $value=scca_link($value);
        update_post_meta($id,'_scca_'.$key,wp_slash($value));
    }
});
