<?php
defined('ABSPATH') || exit;

add_action('add_meta_boxes',function($type) {
    if (isset(scca_structure()[$type]) && current_user_can('edit_others_posts')) {
        add_meta_box('scca_structure',__('Organizing relationships','scca-site-core'),
            'scca_structure_box',$type,'normal','high');
    }
});

function scca_structure_box($post) {
    if (!current_user_can('edit_others_posts') || !current_user_can('edit_post',$post->ID)) return;
    $saved=scca_structure_read($post->ID);
    wp_nonce_field('scca_org_'.$post->ID,'scca_org_nonce',false);
    printf('<input type="hidden" name="scca_org_version" value="%s">',esc_attr(wp_hash(serialize($saved))));
    echo '<p>'.esc_html__('Staff workspace. Internal records have no public page. Expand a list to choose multiple entries.','scca-site-core').'</p>';
    if ($post->post_type==='scca_meeting') {
        echo '<p>'.esc_html__('Only Scheduled or a blank legacy status allows upcoming participation. Check the separate calendar and direct links when a meeting changes.','scca-site-core').'</p>';
    }
    foreach (scca_structure()[$post->post_type] as $name=>$field) {
        $kind=$field[1];
        $value=$saved[$name] ?? '';
        $key='scca_org_'.$name;
        $input='scca_org['.$name.']';
        $multiple=in_array($kind,['areas','refs'],true);
        if ($multiple) {
            printf('<details style="margin:1em 0"><summary style="padding:10px 0"><strong>%s (%d)</strong></summary>',esc_html($field[0]),count(array_filter((array)$value)));
        } else {
            printf('<p><label for="%s"><strong>%s</strong></label><br>',esc_attr($key),esc_html($field[0]));
        }
        if ($kind==='notes') {
            printf('<textarea class="widefat" rows="3" id="%s" name="%s">%s</textarea>',esc_attr($key),esc_attr($input),esc_textarea($value));
        } elseif (in_array($kind,['text','url','date'],true)) {
            printf('<input class="widefat" type="%s" id="%s" name="%s" value="%s">',esc_attr($kind),esc_attr($key),esc_attr($input),esc_attr($value));
        } else {
            $choices=$field[2];
            if ($kind==='ref' || $kind==='refs') {
                $choices=[];
                $rows=get_posts(['post_type'=>$field[2],'post_status'=>['draft','publish','private','pending','future'],
                    'posts_per_page'=>-1,'orderby'=>'title','order'=>'ASC','update_post_term_cache'=>false]);
                foreach ($rows as $row) {
                    if (current_user_can('edit_post',$row->ID)) {
                        $choices[$row->ID]=$row->post_title.' · '.scca_info($row->ID,'date').' #'.$row->ID;
                    }
                }
                foreach (array_filter((array)$value) as $v) {
                    if (!isset($choices[$v])) $choices[$v]=sprintf(__('Unavailable #%d','scca-site-core'),$v);
                }
            }
            if ($multiple) {
                // Preserve existing editorial order when the form is saved unchanged.
                $ordered=[];
                foreach ((array)$value as $id) if (isset($choices[$id])) $ordered[$id]=$choices[$id];
                $choices=$ordered+$choices;
                if (!$choices) echo esc_html__('No records available yet.','scca-site-core');
                foreach ($choices as $id=>$label) {
                    printf('<label style="display:block;padding:12px 0"><input type="checkbox" name="%s[]" value="%s"%s> %s</label>',
                        esc_attr($input),esc_attr($id),checked(isset($ordered[$id]),true,false),esc_html($label));
                }
            } else {
                printf('<select class="widefat" id="%s" name="%s"><option value="">—</option>',esc_attr($key),esc_attr($input));
                foreach ($choices as $id=>$label) {
                    printf('<option value="%s"%s>%s</option>',esc_attr($id),selected($id,$value,false),esc_html($label));
                }
                echo '</select>';
            }
        }
        echo $multiple?'</details>':'</p>';
    }
    echo '<input type="hidden" name="scca_org_complete" value="1">';
}

// A full-field replacement from this box only. Other post saves never clear relationships.
function scca_structure_save($id,$post) {
    if (!isset($_POST['scca_org_nonce'],$_POST['scca_org_version'],$_POST['scca_org_complete'])
        || !isset(scca_structure()[$post->post_type]) || wp_is_post_autosave($id) || wp_is_post_revision($id)
        || !current_user_can('edit_others_posts') || !current_user_can('edit_post',$id)
        || !is_string($_POST['scca_org_nonce']) || !wp_verify_nonce($_POST['scca_org_nonce'],'scca_org_'.$id)) return;
    $before=scca_structure_read($id);
    $data=scca_structure_validate($post->post_type,wp_unslash($_POST['scca_org'] ?? []));
    if (!is_string($_POST['scca_org_version']) || !hash_equals(wp_hash(serialize($before)),$_POST['scca_org_version'])) {
        $data=new WP_Error('stale',__('Another editor changed the relationships. Reload before retrying.','scca-site-core'));
    }
    if (is_wp_error($data)) {
        set_transient('scca_org_error_'.get_current_user_id().'_'.$id,$data->get_error_message(),120);
        return;
    }
    foreach (array_diff_key($before,$data) as $name=>$old) delete_post_meta($id,'_scca_org_'.$name);
    foreach ($data as $name=>$value) {
        if (!isset($before[$name]) || $before[$name]!==$value) update_post_meta($id,'_scca_org_'.$name,wp_slash($value));
    }
}
add_action('save_post','scca_structure_save',10,2);
add_action('admin_notices',function(){
    global $post;
    if (!$post instanceof WP_Post) return;
    $key='scca_org_error_'.get_current_user_id().'_'.$post->ID;
    $message=get_transient($key);
    if ($message) {
        delete_transient($key);
        echo '<div class="notice notice-error"><p>'.esc_html__('Organizing relationships were not saved.','scca-site-core').' '.esc_html($message).'</p></div>';
    }
});
