<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
    add_menu_page('SCCA Command Center','SCCA','edit_others_posts','scca','scca_center','dashicons-megaphone',3);
    add_submenu_page('scca','Command Center','Command Center','edit_others_posts','scca','scca_center');
},5);
function scca_defaults(){
    return ['lead'=>0,'from'=>'','until'=>'','intro'=>'','donate'=>'','join'=>'','order'=>['action','issue','event','partner']];
}
function scca_config(){
    return wp_parse_args(get_option('scca_config',[]),scca_defaults());
}
function scca_demo($remove){
    if(!current_user_can('manage_options')) wp_die('Administrator required.');
    $ids=(array)get_option('scca_samples',[]);
    if($remove){
        foreach($ids as $id) if(get_post_meta($id,'_scca_sample',true) && current_user_can('delete_post',$id)) wp_trash_post($id);
        delete_option('scca_samples');
        return;
    }

}
add_action('admin_post_scca_settings',function(){
    if(!current_user_can('edit_others_posts') || !current_user_can('publish_posts'))wp_die('Permission denied.');
    check_admin_referer('scca_settings');
    $mode=sanitize_key($_POST['mode']??'save');
    if(in_array($mode,['remove'],true)) scca_demo($mode==='remove');
    else {
        $old=scca_config();
        if(!hash_equals(wp_hash(serialize($old)),sanitize_text_field($_POST['version']??'')))wp_die('Settings changed. Reload and review the current version.');
        $new=$old;
        if($mode==='undo'){
            $new=get_option('scca_previous',$old);
            if(!current_user_can('manage_options')) foreach(['join','donate'] as $k) $new[$k]=$old[$k];
        } else {
            $data=wp_unslash($_POST);
            $new['intro']=sanitize_textarea_field($data['intro']??'');
            $new['lead']=absint($data['lead']??0);
            $new['from']=scca_valid_date($data['from']??'')?$data['from']:'';
            $new['until']=scca_valid_date($data['until']??'')?$data['until']:'';
            if($new['until'] && $new['from']>$new['until'])wp_die('Feature start must precede the end date.');
            if(current_user_can('manage_options')) foreach(['join','donate'] as $k){
                $new[$k]=scca_link(trim($data[$k]??''));
                if(!empty($data[$k]) && !$new[$k]) wp_die('Use a public HTTPS destination.');
            }
            $order=array_map('sanitize_key',(array)($data['order']??[]));
            if(count($order)!==4 || array_diff(scca_defaults()['order'],$order)) wp_die('Choose each section once. Go back and adjust the order.');
            $new['order']=$order;
            $new=scca_save_hybrid($new,$data);
        }
        update_option('scca_previous',$old);
        update_option('scca_config',$new);
    }
    wp_safe_redirect(admin_url('admin.php?page=scca&tab=homepage&saved=1'));exit;
});
function scca_home_settings(){
    $c=scca_config(); $types=scca_types(); $samples=get_option('scca_samples',[]);
    ?>
    <div class="wrap" id="scca-center">
    <?php if(isset($_GET['saved'])) echo '<p role="status">Changes saved.</p>'; ?>
    <p><a href="<?php echo esc_url(home_url('/')); ?>">View homepage ↗</a> · Schedules use Pacific time.</p>
    <?php if(!$c['donate']) echo '<p>Administrator setup needed: add an approved donation URL in Membership links.</p>'; ?>
    <?php if($c['lead'] && (!scca_eligible($c['lead']) || ($c['until'] && $c['until']<scca_clock()->format('Y-m-d')))) echo '<p>The selected feature has ended or is unavailable. Automatic selection is active.</p>'; ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('scca_settings'); ?>
    <input type="hidden" name="action" value="scca_settings">
    <input type="hidden" name="version" value="<?php echo esc_attr(wp_hash(serialize($c))); ?>">
    <div class="desk-layout"><section><h2>Featured priority</h2>
    <label>Lead story · blank selects the newest active issue<br><?php scca_picker('lead',$c['lead'],array_merge(['post','page'],array_keys($types))); ?></label>
    <?php if($c['lead'] && current_user_can('edit_post',$c['lead'])) echo '<a href="'.esc_url(get_edit_post_link($c['lead'])).'">Edit lead story</a>'; ?>
    <label>Feature from (optional)<br><input type="date" name="from" value="<?php echo esc_attr($c['from']); ?>"></label>
    <label>Feature through (optional)<br><input type="date" name="until" value="<?php echo esc_attr($c['until']); ?>"></label>
    <label>Selected lead summary override (clear to use its excerpt)<textarea class="widefat" rows="2" name="intro"><?php echo esc_textarea($c['intro']); ?></textarea></label>
    </section><section><?php scca_hybrid_controls($c); ?></section><section><h2>Section order</h2><p>Choose each section once. Empty sections hide when placeholders are off.</p>
    <?php foreach($c['order'] as $i=>$v){echo '<label>Position '.($i+1).' <select name="order[]">'; foreach(scca_defaults()['order'] as $k)printf('<option value="%s" %s>%s</option>',$k,selected($v,$k,false),esc_html($types['scca_'.$k]));echo '</select></label>';}
    ?></section><?php if(current_user_can('manage_options')) echo '<section><h2>Membership links</h2>';
    if(current_user_can('manage_options'))foreach(['donate'=>'Donate','join'=>'Join or renew'] as $k=>$title)printf('<label>%s URL<input class="widefat" type="url" name="%s" placeholder="https://" value="%s"></label>',$title,$k,esc_attr($c[$k])); ?>
    <?php if(current_user_can('manage_options'))echo '</section>'; ?></div><div class="desk-save">
    <button class="button button-primary" name="mode" value="save">Save homepage</button>
    <?php if(get_option('scca_previous')) echo '<button class="button" name="mode" value="undo">Restore previous layout and links</button>'; ?>
    </div></form>
    <?php if(current_user_can('manage_options')): ?>
    <?php if($samples): ?><section><h2>Legacy staging samples</h2><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('scca_settings'); ?><input type="hidden" name="action" value="scca_settings">
    <p>Removing legacy samples trashes the old demo records including edits. This does not remove hybrid starter content.</p>
    <button class="button" name="mode" value="remove">Trash legacy samples</button></form></section>
    <?php endif; endif; ?></div>
    <?php
}
