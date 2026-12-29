<?php
/** Command Center Coalitions manager backed by scca_partner records. */
defined('ABSPATH') || exit;

function scca_coalitions_config() {
    $saved=get_option('scca_coalitions',[]);
    if (!is_array($saved)) $saved=[];
    return [
        'intro'=>is_string($saved['intro']??null)?$saved['intro']:'',
        'show_archive'=>!isset($saved['show_archive']) || !empty($saved['show_archive']),
    ];
}

function scca_coalitions_list($include_paused=false) {
    $posts=get_posts([
        'post_type'=>'scca_partner',
        'post_status'=>$include_paused?['publish','draft']:['publish'],
        'has_password'=>false,
        'posts_per_page'=>-1,
        'orderby'=>['menu_order'=>'ASC','title'=>'ASC'],
        'order'=>'ASC',
        'no_found_rows'=>true,
    ]);
    $out=[];
    foreach ($posts as $p) {
        if (!$include_paused && !scca_open($p->ID)) continue;
        if (scca_test_only($p->ID)) continue;
        $out[]=$p;
    }
    return $out;
}

function scca_coalition_snapshot($id) {
    if (!$id) return '';
    $p=get_post($id);
    if (!$p || $p->post_type!=='scca_partner') return '';
    return wp_hash(serialize([
        $p->post_title,
        $p->post_excerpt,
        $p->post_status,
        (int)$p->menu_order,
        scca_info($id,'url'),
        scca_info($id,'label'),
        scca_info($id,'partner_volunteer_url'),
        scca_info($id,'paused'),
        array_keys(scca_activity_terms($id,'scca_location')),
        array_keys(scca_activity_terms($id,'scca_issue_tag')),
    ]));
}

function scca_coalitions_settings() {
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    $cfg=scca_coalitions_config();
    $edit_id=absint($_GET['edit']??0);
    $editing=$edit_id && get_post_type($edit_id)==='scca_partner' && current_user_can('edit_post',$edit_id)?get_post($edit_id):null;
    $partners=scca_coalitions_list(true);
    $places=scca_jurisdictions();
    $topics=get_terms(['taxonomy'=>'scca_issue_tag','hide_empty'=>false]);
    if (is_wp_error($topics)) $topics=[];

    if (isset($_GET['saved'])) echo '<p role="status" class="desk-success">Coalition partner saved. <a href="'.esc_url(home_url('/resources/coalitions/')).'">View Coalitions page ↗</a></p>';
    if (isset($_GET['page_saved'])) echo '<p role="status" class="desk-success">Coalitions page settings updated. <a href="'.esc_url(home_url('/resources/coalitions/')).'">View Coalitions page ↗</a></p>';
    if (isset($_GET['stale'])) echo '<p role="alert" class="notice notice-error">Another editor updated this record. Reload and review before saving again.</p>';
    if (isset($_GET['err'])) echo '<p role="alert" class="notice notice-error">'.esc_html(sanitize_text_field(wp_unslash($_GET['err']))).'</p>';

    $val_name=$editing?$editing->post_title:'';
    $val_url=$editing?scca_info($editing->ID,'url'):'';
    $val_label=$editing?scca_info($editing->ID,'label'):'';
    $val_vol=$editing?scca_info($editing->ID,'partner_volunteer_url'):'';
    $val_desc=$editing?($editing->post_excerpt?:wp_strip_all_tags($editing->post_content)):'';
    $val_order=$editing?(int)$editing->menu_order:10;
    $val_paused=$editing?scca_info($editing->ID,'paused')==='1':false;
    $val_places=$editing?array_keys(scca_activity_terms($editing->ID,'scca_location')):[];
    $val_tags=$editing?array_keys(scca_activity_terms($editing->ID,'scca_issue_tag')):[];
    ?>
    <section>
    <h2>Coalitions &amp; partners</h2>
    <p>Add and manage coalition partner organizations directly here — no WordPress post editor needed. Partners saved here automatically appear on <code>/resources/coalitions/</code> and are available for homepage and campaign attribution.</p>
    <p><a class="desk-btn" href="<?php echo esc_url(home_url('/resources/coalitions/')); ?>">View /resources/coalitions/ ↗</a><?php if ($editing): ?> <a class="desk-btn" href="<?php echo esc_url(scca_desk_url(['tab'=>'coalitions'])); ?>">+ Add new partner</a><?php endif; ?></p>

    <div style="background:#fff;border:1px solid #dcdcde;padding:18px;max-width:920px;margin:16px 0">
        <h3 style="margin-top:0"><?php echo $editing?'Edit partner · '.esc_html($editing->post_title):'Add a coalition partner'; ?></h3>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="scca_coalition_save">
            <input type="hidden" name="partner_id" value="<?php echo $editing?(int)$editing->ID:0; ?>">
            <input type="hidden" name="scca_coalition_version" value="<?php echo esc_attr($editing?scca_coalition_snapshot($editing->ID):''); ?>">
            <?php wp_nonce_field('scca_coalition_save'); ?>

            <p><label><strong>Partner name *</strong><br>
                <input type="text" required class="regular-text" style="width:100%;max-width:520px" name="name" value="<?php echo esc_attr($val_name); ?>" placeholder="e.g. Sonoma County Conservation Council"></label></p>

            <p style="display:grid;grid-template-columns:1.5fr 1fr;gap:12px;max-width:760px">
                <label><strong>Website URL (HTTPS)</strong><br>
                    <input type="url" class="widefat" name="url" value="<?php echo esc_attr($val_url); ?>" placeholder="https://example.org/"></label>
                <label><strong>Link label (optional)</strong><br>
                    <input type="text" class="widefat" name="label" value="<?php echo esc_attr($val_label); ?>" placeholder="Visit website"></label>
            </p>

            <p style="max-width:520px"><label><strong>Volunteer / Get Involved URL (HTTPS, optional)</strong><br>
                <input type="url" class="widefat" name="volunteer_url" value="<?php echo esc_attr($val_vol); ?>" placeholder="https://example.org/volunteer"></label></p>

            <p><label><strong>Short description</strong><br>
                <textarea name="description" rows="3" class="large-text" placeholder="1–3 plain-language sentences describing this partner’s work and how residents can connect."><?php echo esc_textarea($val_desc); ?></textarea></label></p>

            <p style="display:flex;flex-wrap:wrap;gap:18px;align-items:center">
                <label><strong>Display order</strong> <input type="number" min="1" max="99" style="width:68px" name="menu_order" value="<?php echo (int)$val_order; ?>"></label>
                <label><input type="checkbox" name="paused" value="1" <?php checked($val_paused); ?>> Pause (hide from public lists without deleting)</label>
            </p>

            <details style="margin:12px 0"><summary style="cursor:pointer;padding:6px 0"><strong>Jurisdictions (<?php echo count($val_places); ?> selected)</strong></summary>
                <div style="display:flex;flex-wrap:wrap;gap:10px 18px;padding:8px 0">
                <?php foreach ($places as $slug=>$label): ?>
                    <label><input type="checkbox" name="places[]" value="<?php echo esc_attr($slug); ?>" <?php checked(in_array($slug,$val_places,true)); ?>> <?php echo esc_html($label); ?></label>
                <?php endforeach; ?>
                </div>
            </details>

            <?php if ($topics): ?>
            <details style="margin:12px 0"><summary style="cursor:pointer;padding:6px 0"><strong>Issue tags (<?php echo count($val_tags); ?> selected)</strong></summary>
                <div style="display:flex;flex-wrap:wrap;gap:10px 18px;padding:8px 0">
                <?php foreach ($topics as $t): ?>
                    <label><input type="checkbox" name="tags[]" value="<?php echo esc_attr($t->slug); ?>" <?php checked(in_array($t->slug,$val_tags,true)); ?>> <?php echo esc_html($t->name); ?></label>
                <?php endforeach; ?>
                </div>
            </details>
            <?php endif; ?>

            <p><button class="desk-btn primary"><?php echo $editing?'Save Partner':'Add Coalition Partner'; ?></button><?php if ($editing): ?> <a class="desk-btn" href="<?php echo esc_url(scca_desk_url(['tab'=>'coalitions'])); ?>">Cancel</a><?php endif; ?></p>
        </form>
    </div>

    <h3>Current coalition partners (<?php echo count($partners); ?>)</h3>
    <?php if (!$partners): ?>
        <p>No coalition partners added yet. Use the form above to add your first partner.</p>
    <?php else: ?>
        <table class="widefat striped" style="max-width:1040px">
        <thead><tr><th>Order</th><th>Partner</th><th>Website</th><th>Areas &amp; issues</th><th>Status</th><th>Manage</th></tr></thead>
        <tbody>
        <?php foreach ($partners as $p):
            $pid=$p->ID;
            $purl=scca_link(scca_info($pid,'url'));
            $pplaces=scca_activity_terms($pid,'scca_location');
            $ptags=scca_activity_terms($pid,'scca_issue_tag');
            $state=scca_info($pid,'paused')==='1'?'Paused':($p->post_status==='publish'?'Active':ucfirst($p->post_status));
        ?>
            <tr>
                <td><?php echo (int)$p->menu_order; ?></td>
                <td><strong><?php echo esc_html($p->post_title); ?></strong><?php if ($p->post_excerpt) echo '<br><small>'.esc_html(wp_trim_words($p->post_excerpt,16)).'</small>'; ?></td>
                <td><?php echo $purl?'<a href="'.esc_url($purl).'" target="_blank" rel="noopener">'.esc_html(wp_parse_url($purl,PHP_URL_HOST)).' ↗</a>':'—'; ?></td>
                <td><?php echo esc_html(implode(', ',array_merge(array_values($pplaces),array_values($ptags)))?:'—'); ?></td>
                <td><?php echo esc_html($state); ?></td>
                <td style="white-space:nowrap"><a class="desk-btn" href="<?php echo esc_url(scca_desk_url(['tab'=>'coalitions','edit'=>$pid])); ?>">Edit</a> <a href="<?php echo esc_url(get_permalink($pid)); ?>">View ↗</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        </table>
    <?php endif; ?>

    <h3 style="margin-top:28px">Coalitions page settings</h3>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="max-width:920px">
        <input type="hidden" name="action" value="scca_coalitions_page_save">
        <input type="hidden" name="scca_coalitions_version" value="<?php echo esc_attr(wp_hash(serialize($cfg))); ?>">
        <?php wp_nonce_field('scca_coalitions_page'); ?>
        <p><label><strong>Page introduction (optional)</strong><br>
            <textarea name="intro" rows="2" class="large-text"><?php echo esc_textarea($cfg['intro']); ?></textarea></label></p>
        <p><label><input type="checkbox" name="show_archive" value="1" <?php checked($cfg['show_archive']); ?>> Keep existing static <code>/resources/coalitions/</code> page content in a collapsible “Historical coalitions list” section</label></p>
        <p><button class="desk-btn">Save Page Settings</button></p>
    </form>
    </section>
    <?php
}

add_action('admin_post_scca_coalition_save',function(){
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    check_admin_referer('scca_coalition_save');
    $id=absint($_POST['partner_id']??0);
    $name=sanitize_text_field(wp_unslash((string)($_POST['name']??'')));
    if ($name==='') {
        wp_safe_redirect(scca_desk_url(['tab'=>'coalitions','err'=>'Enter a partner name.'])); exit;
    }
    if ($id) {
        if (get_post_type($id)!=='scca_partner' || !current_user_can('edit_post',$id)) wp_die('Partner unavailable.');
        $ver=isset($_POST['scca_coalition_version']) && is_string($_POST['scca_coalition_version'])?$_POST['scca_coalition_version']:'';
        if (!hash_equals(scca_coalition_snapshot($id),$ver)) {
            wp_safe_redirect(scca_desk_url(['tab'=>'coalitions','edit'=>$id,'stale'=>1])); exit;
        }
    }
    $desc=sanitize_textarea_field(wp_unslash((string)($_POST['description']??'')));
    $order=max(1,min(99,(int)($_POST['menu_order']??10)));
    $args=[
        'post_type'=>'scca_partner',
        'post_title'=>$name,
        'post_excerpt'=>$desc,
        'post_status'=>'publish',
        'menu_order'=>$order,
    ];
    if ($id) {
        $args['ID']=$id;
        $existing=get_post($id);
        if (!$existing || trim($existing->post_content)==='' || trim($existing->post_content)===trim($existing->post_excerpt)) {
            $args['post_content']=$desc;
        }
        $res=wp_update_post(wp_slash($args),true);
    } else {
        $args['post_content']=$desc;
        $res=wp_insert_post(wp_slash($args),true);
    }
    if (is_wp_error($res) || !$res) {
        wp_safe_redirect(scca_desk_url(['tab'=>'coalitions','err'=>'Could not save partner.'])); exit;
    }
    $pid=(int)$res;
    $url=scca_link(trim(wp_unslash((string)($_POST['url']??''))));
    $label=sanitize_text_field(wp_unslash((string)($_POST['label']??'')));
    $vol=scca_link(trim(wp_unslash((string)($_POST['volunteer_url']??''))));
    update_post_meta($pid,'_scca_url',wp_slash($url));
    update_post_meta($pid,'_scca_label',wp_slash($label));
    update_post_meta($pid,'_scca_partner_volunteer_url',wp_slash($vol));
    update_post_meta($pid,'_scca_paused',!empty($_POST['paused'])?'1':'');

    $valid_places=array_keys(scca_jurisdictions());
    $picked_places=array_values(array_intersect(array_map('sanitize_key',(array)($_POST['places']??[])),$valid_places));
    wp_set_object_terms($pid,$picked_places,'scca_location',false);

    $valid_tags=get_terms(['taxonomy'=>'scca_issue_tag','hide_empty'=>false,'fields'=>'slugs']);
    if (is_wp_error($valid_tags)) $valid_tags=[];
    $picked_tags=array_values(array_intersect(array_map('sanitize_key',(array)($_POST['tags']??[])),$valid_tags));
    wp_set_object_terms($pid,$picked_tags,'scca_issue_tag',false);

    wp_safe_redirect(scca_desk_url(['tab'=>'coalitions','saved'=>1])); exit;
});

add_action('admin_post_scca_coalitions_page_save',function(){
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    check_admin_referer('scca_coalitions_page');
    $before=scca_coalitions_config();
    $ver=isset($_POST['scca_coalitions_version']) && is_string($_POST['scca_coalitions_version'])?$_POST['scca_coalitions_version']:'';
    if (!hash_equals(wp_hash(serialize($before)),$ver)) {
        wp_safe_redirect(scca_desk_url(['tab'=>'coalitions','stale'=>1])); exit;
    }
    update_option('scca_coalitions',[
        'intro'=>sanitize_textarea_field(wp_unslash((string)($_POST['intro']??''))),
        'show_archive'=>!empty($_POST['show_archive']),
    ],false);
    wp_safe_redirect(scca_desk_url(['tab'=>'coalitions','page_saved'=>1])); exit;
});
