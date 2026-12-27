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
    if($ids) return;
    $now=scca_clock();
    $rows=[
        'issue'=>['Protect the Russian River watershed','See how land use decisions affect clean water, wildlife and the communities along the river.','Follow the public review process and find opportunities to speak up for healthy waterways.',[]],
        'partner'=>['Watershed Neighbors','A fictional coalition demonstrating shared work on river health.','A sample partner profile for testing coalition links.',[]],
        'action'=>['Speak up for clean water','Prepare a public comment on stream protections.','Identify the decision, describe the effect on your neighborhood and explain what you want changed. This demonstration has no live submission form.',[]],
        'meeting'=>['County planning workshop','Review proposed safeguards for streamside habitat.','This fictional meeting demonstrates the weekly guide.', ['date'=>$now->format('Y-m-d'),'watch'=>1,'item'=>'Item 4 · Streamside protections','why'=>'Vegetated buffers help keep sediment out of streams.']],
        'event'=>['Creekside volunteer day','Meet neighbors and learn how to care for local creeks.','Demonstration event only.', ['date'=>$now->modify('+8 days')->format('Y-m-d'),'time'=>'09:00']],
    ];
    foreach($rows as $kind=>[$title,$excerpt,$content,$meta]){
        $id=wp_insert_post(['post_title'=>$title,'post_excerpt'=>$excerpt,'post_content'=>$content,'post_type'=>'scca_'.$kind,'post_status'=>'publish'],true);
        if(is_wp_error($id))wp_die(esc_html($id->get_error_message()));
        update_post_meta($id,'_scca_sample',1);
        foreach($meta as $k=>$v) update_post_meta($id,'_scca_'.$k,$v);
        $ids[$kind]=$id;
        update_option('scca_samples',$ids);
    }
    foreach($ids as $kind=>$id) foreach(['issue','action','partner'] as $k)
        if($kind!==$k) update_post_meta($id,'_scca_'.$k,$ids[$k]);
}
add_action('admin_post_scca_settings',function(){
    if(!current_user_can('edit_others_posts') || !current_user_can('publish_posts'))wp_die('Permission denied.');
    check_admin_referer('scca_settings');
    $mode=sanitize_key($_POST['mode']??'save');
    if(in_array($mode,['samples','remove'],true)) scca_demo($mode==='remove');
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
        }
        update_option('scca_previous',$old);
        update_option('scca_config',$new);
    }
    wp_safe_redirect(admin_url('admin.php?page=scca&saved=1'));exit;
});
function scca_center(){
    $c=scca_config(); $types=scca_types(); $samples=get_option('scca_samples',[]);
    ?>
    <div class="wrap" id="scca-center">
    <style>#scca-center{max-width:960px}#scca-center section{background:white;border:1px solid #ccd5cc;padding:18px;margin:16px 0}#scca-center :is(a.button,input,select,button){min-height:44px;line-height:2.3;margin:3px;max-width:98%}#scca-center label{display:block;margin:12px 0}#scca-center h2{margin-top:0;color:#116c36}#scca-center li{padding:8px 0;border-bottom:1px solid #ddd}</style>
    <h1>SCCA Command Center</h1>
    <?php if(isset($_GET['saved'])) echo '<p role="status">Changes saved.</p>'; ?>
    <p><a href="<?php echo esc_url(home_url('/')); ?>">View homepage ↗</a> · Schedules use Pacific time.</p>
    <?php if(!$c['donate']) echo '<p>Administrator setup needed: add an approved donation URL below.</p>'; ?>
    <?php if($c['lead'] && (!scca_open($c['lead']) || ($c['until'] && $c['until']<scca_clock()->format('Y-m-d')))) echo '<p>The selected feature has ended or is unavailable. Automatic selection is active.</p>'; ?>
    <section><h2>Add content</h2>
    <?php foreach($types as $k=>$title) printf('<a class="button" href="%s">+ %s</a>',esc_url(admin_url('post-new.php?post_type='.$k)),esc_html($title)); ?>
    <p>Use Organizing details below the editor to link records, add annotations, mark a meeting for this week or pause an action.</p></section>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('scca_settings'); ?>
    <input type="hidden" name="action" value="scca_settings">
    <input type="hidden" name="version" value="<?php echo esc_attr(wp_hash(serialize($c))); ?>">
    <section><h2>Homepage</h2>
    <label>Featured priority · blank selects the newest active issue<br><?php scca_picker('lead',$c['lead'],array_keys($types)); ?></label>
    <label>Feature from (optional)<br><input type="date" name="from" value="<?php echo esc_attr($c['from']); ?>"></label>
    <label>Feature through (optional)<br><input type="date" name="until" value="<?php echo esc_attr($c['until']); ?>"></label>
    <label>Homepage introduction (optional)<textarea class="widefat" rows="2" name="intro"><?php echo esc_textarea($c['intro']); ?></textarea></label>
    <h3>After Meetings to Watch</h3><p>Choose each section once. Empty sections disappear automatically.</p>
    <?php foreach($c['order'] as $i=>$v){echo '<label>Position '.($i+1).' <select name="order[]">'; foreach(scca_defaults()['order'] as $k)printf('<option value="%s" %s>%s</option>',$k,selected($v,$k,false),esc_html($types['scca_'.$k]));echo '</select></label>';}
    if(current_user_can('manage_options'))foreach(['donate'=>'Donate','join'=>'Join or renew'] as $k=>$title)printf('<label>%s URL<input class="widefat" type="url" name="%s" placeholder="https://" value="%s"></label>',$title,$k,esc_attr($c[$k])); ?>
    <button class="button button-primary" name="mode" value="save">Save homepage</button>
    <?php if(get_option('scca_previous')) echo '<button class="button" name="mode" value="undo">Restore previous layout and links</button>'; ?>
    </section></form>
    <section><h2>Recent records</h2><ul>
    <?php foreach(get_posts(['post_type'=>array_keys($types),'posts_per_page'=>20,'post_status'=>['publish','draft','future','pending'],'orderby'=>'modified']) as $r){
        if(!current_user_can('edit_post',$r->ID))continue;
        printf('<li><a href="%s">%s</a> · %s · %s %s</li>',esc_url(get_edit_post_link($r->ID)),esc_html($r->post_title),esc_html($types[$r->post_type]),esc_html(scca_info($r->ID,'date')),esc_html(scca_open($r->ID)?'Active':($r->post_status==='publish'?'Inactive':$r->post_status)));
    } ?></ul></section>
    <?php if(current_user_can('manage_options')): ?>
    <section><h2>Staging samples</h2><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <?php wp_nonce_field('scca_settings'); ?><input type="hidden" name="action" value="scca_settings">
    <p><?php echo $samples?'Removal trashes the five sample records including any edits to them.':'Publishes five clearly marked fictional records on this installation. Use only on a testing site.'; ?></p>
    <button class="button" name="mode" value="<?php echo $samples?'remove':'samples'; ?>"><?php echo $samples?'Trash sample records':'Publish staging samples'; ?></button></form></section>
    <?php endif; ?></div>
    <?php
}
