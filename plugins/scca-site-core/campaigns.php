<?php
/** Modular, Command Center-managed Campaigns hub backed by live Site Core records. */
defined('ABSPATH') || exit;

function scca_campaigns_config() {
    $saved=get_option('scca_campaigns',[]);
    if (!is_array($saved)) $saved=[];
    return [
        'intro'=>is_string($saved['intro']??null)?$saved['intro']:'',
        'featured'=>array_values(array_unique(array_filter(array_map('absint',(array)($saved['featured']??[]))))),
        'external'=>scca_campaigns_clean_links($saved['external']??[],6),
        'show_archive'=>!isset($saved['show_archive']) || !empty($saved['show_archive']),
    ];
}

function scca_campaigns_clean_links($raw,$max=6) {
    if (!is_array($raw)) return [];
    $clean=[];
    foreach ($raw as $row) {
        if (!is_array($row)) continue;
        $url=scca_link(trim((string)($row['url']??'')));
        $label=sanitize_text_field((string)($row['label']??''));
        $note=sanitize_text_field((string)($row['note']??''));
        if (!$url || $label==='') continue;
        $clean[]=['label'=>$label,'url'=>$url,'note'=>$note];
        if (count($clean)>=$max) break;
    }
    return $clean;
}

function scca_issue_links($id) {
    return scca_campaigns_clean_links(get_post_meta($id,'_scca_issue_links',true),6);
}

// Per-issue curated external links metabox (text blocks use the standard WordPress editor).
add_action('add_meta_boxes_scca_issue',function($post){
    if (!current_user_can('edit_others_posts')) return;
    add_meta_box('scca-issue-links','Campaign external links',function($post){
        $links=scca_issue_links($post->ID);
        wp_nonce_field('scca_issue_links_'.$post->ID,'scca_issue_links_nonce');
        echo '<input type="hidden" name="scca_issue_links_version" value="'.esc_attr(wp_hash(serialize($links))).'">';
        echo '<p class="description">Optional HTTPS resources displayed with this issue on the Campaigns page.</p>';
        for ($i=0;$i<6;$i++) {
            $row=$links[$i]??['label'=>'','url'=>'','note'=>''];
            echo '<p style="border-top:1px solid #dcdcde;padding-top:8px">';
            printf('<label>Link %d label <input type="text" class="widefat" name="scca_issue_links[%d][label]" value="%s"></label><br>',$i+1,$i,esc_attr($row['label']));
            printf('<label>HTTPS URL <input type="url" class="widefat" name="scca_issue_links[%d][url]" value="%s"></label><br>',$i,esc_attr($row['url']));
            printf('<label>Short note (optional) <input type="text" class="widefat" name="scca_issue_links[%d][note]" value="%s"></label>',$i,esc_attr($row['note']));
            echo '</p>';
        }
    },'scca_issue','normal');
});

add_action('save_post_scca_issue',function($id){
    if (wp_is_post_autosave($id) || wp_is_post_revision($id) || !current_user_can('edit_others_posts') || !current_user_can('edit_post',$id)
        || empty($_POST['scca_issue_links_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['scca_issue_links_nonce'])),'scca_issue_links_'.$id)) return;
    $before=scca_issue_links($id);
    if (isset($_POST['scca_issue_links_version']) && (!is_string($_POST['scca_issue_links_version']) || !hash_equals(wp_hash(serialize($before)),$_POST['scca_issue_links_version']))) {
        set_transient('scca_org_error_'.get_current_user_id().'_'.$id,__('Another editor changed campaign external links. Reload before retrying.','scca-site-core'),120);
        return;
    }
    $links=scca_campaigns_clean_links(wp_unslash($_POST['scca_issue_links']??[]),6);
    if ($links) update_post_meta($id,'_scca_issue_links',wp_slash($links));
    else delete_post_meta($id,'_scca_issue_links');
});

// Assemble live, eligibility-filtered modules for each active campaign.
function scca_campaigns_data() {
    $cfg=scca_campaigns_config();
    $scope=scca_scope([]);
    $issues=[];
    if ($cfg['featured']) {
        foreach ($cfg['featured'] as $id) {
            if (get_post_type($id)==='scca_issue' && scca_open($id)) $issues[$id]=get_post($id);
        }
    } else {
        foreach (scca_records('scca_issue') as $p) $issues[$p->ID]=$p;
    }

    // Index published outcomes by their linked agenda item ID once per request.
    $outcomes_by_item=[];
    foreach (get_posts(['post_type'=>'scca_outcome','post_status'=>'publish','has_password'=>false,'posts_per_page'=>-1,'no_found_rows'=>true]) as $out) {
        $d=scca_structure_read($out->ID);
        $item_id=(int)($d['item']??0);
        if (!$item_id || empty($d['result'])) continue;
        $outcomes_by_item[$item_id][]=['id'=>$out->ID,'title'=>$out->post_title,'result'=>$d['result'],'source'=>scca_link($d['source']??''),'date'=>get_post_time('Y-m-d',false,$out)];
    }

    $modules=[];
    foreach ($issues as $id=>$issue) {
        $struct=scca_structure_read($id);
        $places=scca_activity_places($issue);
        $tags=scca_activity_terms($id,'scca_issue_tag');
        $linked_actions=array_map('absint',(array)($struct['actions']??[]));
        if ($scalar_act=(int)scca_info($id,'action')) $linked_actions[]=$scalar_act;
        $linked_actions=array_values(array_unique(array_filter($linked_actions)));

        // Action alerts: explicit link (either direction) OR overlapping issue tag.
        $actions=[];
        foreach ($scope['alerts'] as $row) {
            $aid=$row['id'];
            $a_issues=array_map('absint',(array)get_post_meta($aid,'_scca_org_issues',true));
            $match=in_array($aid,$linked_actions,true)
                || (int)scca_info($aid,'issue')===$id
                || in_array($id,$a_issues,true)
                || ($tags && array_intersect_key($tags,$row['tags']));
            if ($match) $actions[$aid]=$row;
        }

        // Upcoming agenda items, meetings, and events.
        $items=$events=[];
        $matched_item_ids=[];
        foreach ($scope['upcoming'] as $row) {
            $rid=$row['id'];
            if ($row['kind']==='scca_item') {
                $r_issues=array_map('absint',(array)get_post_meta($rid,'_scca_org_issues',true));
                $match=in_array($id,$r_issues,true) || ($tags && array_intersect_key($tags,$row['tags']));
                if ($match) { $items[$rid]=$row; $matched_item_ids[$rid]=true; }
            } elseif ($row['kind']==='scca_meeting') {
                $match=(int)scca_info($rid,'issue')===$id || ($tags && array_intersect_key($tags,$row['tags']));
                if ($match) $items[$rid]=$row;
            } elseif ($row['kind']==='scca_event') {
                $match=(int)scca_info($rid,'issue')===$id || ($tags && array_intersect_key($tags,$row['tags']));
                if ($match) $events[$rid]=$row;
            }
        }

        // Recent items linked to this issue can also surface verified outcomes; matching posts surface as articles.
        $articles=[];
        foreach ($scope['recent'] as $row) {
            if ($row['kind']==='post') {
                if ($tags && array_intersect_key($tags,$row['tags'])) $articles[$row['id']]=$row;
                continue;
            }
            if ($row['kind']!=='scca_item') continue;
            $rid=$row['id'];
            $r_issues=array_map('absint',(array)get_post_meta($rid,'_scca_org_issues',true));
            if (in_array($id,$r_issues,true) || ($tags && array_intersect_key($tags,$row['tags']))) $matched_item_ids[$rid]=true;
        }
        $outcomes=[];
        foreach (array_keys($matched_item_ids) as $iid) {
            foreach ($outcomes_by_item[$iid]??[] as $out) $outcomes[$out['id']]=$out;
        }

        // Consented coalition partners only (honors _scca_public_partners).
        $partners=[];
        if (scca_info($id,'public_partners')) {
            $pids=array_map('absint',(array)($struct['partners']??[]));
            if ($sp=(int)scca_info($id,'partner')) $pids[]=$sp;
            foreach (array_unique(array_filter($pids)) as $pid) {
                if (get_post_type($pid)==='scca_partner' && scca_open($pid) && !scca_info($pid,'sample')) $partners[$pid]=get_post($pid);
            }
        }

        // Curated external links + optional primary issue URL.
        $links=scca_issue_links($id);
        if (($primary=scca_link(scca_info($id,'url'))) && !in_array($primary,array_column($links,'url'),true)) {
            array_unshift($links,['label'=>scca_info($id,'label')?:'Learn more','url'=>$primary,'note'=>'']);
        }

        $topic_keys=array_keys($tags);
        $first_topic=$topic_keys?$topic_keys[0]:'';
        $modules[$id]=[
            'post'=>$issue,
            'places'=>$places,
            'tags'=>$tags,
            'links'=>$links,
            'actions'=>array_values($actions),
            'items'=>array_values($items),
            'events'=>array_values($events),
            'articles'=>array_values($articles),
            'outcomes'=>array_values($outcomes),
            'partners'=>array_values($partners),
            'hub_url'=>$first_topic?scca_activity_url('',$first_topic):scca_activity_url(),
        ];
    }

    return ['config'=>$cfg,'modules'=>$modules,'scope'=>$scope];
}

function scca_campaigns_settings() {
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    $cfg=scca_campaigns_config();
    $all_issues=scca_records('scca_issue');
    $order_map=array_flip($cfg['featured']);
    $live=scca_campaigns_data()['modules'];
    if (isset($_GET['saved'])) echo '<p role="status" class="desk-success">Campaigns page updated. <a href="'.esc_url(home_url('/campaigns/')).'">View Campaigns page ↗</a></p>';
    if (isset($_GET['stale'])) echo '<p role="alert" class="notice notice-error">Another editor updated Campaigns settings. Reload and review before saving again.</p>';
    ?>
    <section>
    <h2>Campaigns page</h2>
    <p>Choose and order the top-level issues shown on <code>/campaigns/</code>. Each issue automatically pulls its open action alerts, upcoming agenda items, events, and verified outcomes from Site Core. Edit an issue directly to update its text blocks or per-issue external links.</p>
    <p><a class="desk-btn" href="<?php echo esc_url(admin_url('post-new.php?post_type=scca_issue')); ?>">+ Add new issue</a> <a class="desk-btn" href="<?php echo esc_url(home_url('/campaigns/')); ?>">View /campaigns/ ↗</a></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="scca_campaigns_save">
    <input type="hidden" name="scca_campaigns_version" value="<?php echo esc_attr(wp_hash(serialize($cfg))); ?>">
    <?php wp_nonce_field('scca_campaigns'); ?>

    <h3>Page introduction (optional text block)</h3>
    <p><textarea name="intro" rows="3" class="large-text"><?php echo esc_textarea($cfg['intro']); ?></textarea></p>

    <h3>Top-level issues &amp; ongoing work</h3>
    <p class="description">Check issues to feature in a specific order (lower numbers appear first). Leave all unchecked to show all active issues automatically.</p>
    <?php if (!$all_issues): ?>
        <p>No active issues published yet. Add an issue in <strong>Add &amp; edit content</strong> to populate the Campaigns page.</p>
    <?php else: ?>
        <table class="widefat striped" style="max-width:960px">
        <thead><tr><th>Show</th><th>Order</th><th>Issue</th><th>Live connected records</th><th>Manage</th></tr></thead>
        <tbody>
        <?php foreach ($all_issues as $idx=>$issue):
            $iid=$issue->ID;
            $checked=isset($order_map[$iid]);
            $pos=$checked?($order_map[$iid]+1):($idx+10);
            $mod=$live[$iid]??null;
            $counts=$mod?(count($mod['actions']).' alerts · '.count($mod['items']).' agenda/meetings · '.count($mod['events']).' events · '.count($mod['articles']).' articles · '.count($mod['outcomes']).' results'):'Active';
        ?>
            <tr>
                <td><input type="checkbox" name="featured[]" value="<?php echo (int)$iid; ?>" <?php checked($checked); ?>></td>
                <td><input type="number" min="1" max="99" style="width:64px" name="order[<?php echo (int)$iid; ?>]" value="<?php echo (int)$pos; ?>"></td>
                <td><strong><?php echo esc_html($issue->post_title); ?></strong></td>
                <td><?php echo esc_html($counts); ?></td>
                <td><a href="<?php echo esc_url(get_edit_post_link($iid)); ?>">Edit issue</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        </table>
    <?php endif; ?>

    <h3>Additional external links (optional)</h3>
    <p class="description">HTTPS links displayed in a dedicated resources band below active campaigns.</p>
    <?php for ($i=0;$i<6;$i++): $row=$cfg['external'][$i]??['label'=>'','url'=>'','note'=>'']; ?>
        <p style="display:grid;grid-template-columns:1fr 1.4fr 1.2fr;gap:8px;max-width:960px">
            <input type="text" placeholder="Link label" name="external[<?php echo $i; ?>][label]" value="<?php echo esc_attr($row['label']); ?>">
            <input type="url" placeholder="https://..." name="external[<?php echo $i; ?>][url]" value="<?php echo esc_attr($row['url']); ?>">
            <input type="text" placeholder="Short note (optional)" name="external[<?php echo $i; ?>][note]" value="<?php echo esc_attr($row['note']); ?>">
        </p>
    <?php endfor; ?>

    <h3>Legacy archive</h3>
    <p><label><input type="checkbox" name="show_archive" value="1" <?php checked($cfg['show_archive']); ?>> Keep existing static <code>/campaigns/</code> page content in a collapsible “Past campaigns &amp; archive” section</label></p>

    <p><button class="desk-btn primary">Save Campaigns</button></p>
    </form>
    </section>
    <?php
}

add_action('admin_post_scca_campaigns_save',function(){
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    check_admin_referer('scca_campaigns');
    $before=scca_campaigns_config();
    $ver=isset($_POST['scca_campaigns_version']) && is_string($_POST['scca_campaigns_version'])?$_POST['scca_campaigns_version']:'';
    if (!hash_equals(wp_hash(serialize($before)),$ver)) {
        wp_safe_redirect(scca_desk_url(['tab'=>'campaigns','stale'=>1])); exit;
    }
    $picked=array_values(array_unique(array_filter(array_map('absint',(array)($_POST['featured']??[])))));
    $orders=is_array($_POST['order']??null)?$_POST['order']:[];
    $ranked=[];
    foreach ($picked as $id) {
        if (get_post_type($id)!=='scca_issue') continue;
        $ranked[$id]=isset($orders[$id])?max(1,min(99,(int)$orders[$id])):99;
    }
    asort($ranked,SORT_NUMERIC);
    $new=[
        'intro'=>sanitize_textarea_field(wp_unslash((string)($_POST['intro']??''))),
        'featured'=>array_slice(array_keys($ranked),0,12),
        'external'=>scca_campaigns_clean_links(wp_unslash($_POST['external']??[]),6),
        'show_archive'=>!empty($_POST['show_archive']),
    ];
    update_option('scca_campaigns',$new,false);
    wp_safe_redirect(scca_desk_url(['tab'=>'campaigns','saved'=>1])); exit;
});
