<?php
/** Modular, Command Center-managed Campaigns hub and customizable single-campaign pages. */
defined('ABSPATH') || exit;

function scca_campaign_sections() {
    return [
        'actions'=>'Take action & email campaigns',
        'items'=>'Upcoming agenda items & meetings',
        'events'=>'Upcoming events',
        'timeline'=>'Timeline & recent results',
        'articles'=>'Related articles & updates',
        'partners'=>'Working together (coalition partners)',
        'links'=>'External links & resources',
    ];
}

function scca_campaigns_clean_links($raw,$max=12,$allow_assign=false) {
    if (!is_array($raw)) return [];
    $clean=[];
    foreach ($raw as $row) {
        if (!is_array($row)) continue;
        $url=scca_link(trim((string)($row['url']??'')));
        $label=sanitize_text_field((string)($row['label']??''));
        $note=sanitize_text_field((string)($row['note']??''));
        if (!$url || $label==='') continue;
        $entry=['label'=>$label,'url'=>$url,'note'=>$note];
        if ($allow_assign) {
            $cid=absint($row['campaign']??0);
            $entry['campaign']=($cid && get_post_type($cid)==='scca_issue')?$cid:0;
        }
        $clean[]=$entry;
        if (count($clean)>=$max) break;
    }
    return $clean;
}

function scca_campaigns_config() {
    $saved=get_option('scca_campaigns',[]);
    if (!is_array($saved)) $saved=[];
    return [
        'intro'=>is_string($saved['intro']??null)?$saved['intro']:'',
        'featured'=>array_values(array_unique(array_filter(array_map('absint',(array)($saved['featured']??[]))))),
        'external'=>scca_campaigns_clean_links($saved['external']??[],12,true),
        'show_archive'=>!isset($saved['show_archive']) || !empty($saved['show_archive']),
    ];
}

function scca_issue_links($id) {
    return scca_campaigns_clean_links(get_post_meta($id,'_scca_issue_links',true),8,false);
}

function scca_campaign_layout($id) {
    $all=array_keys(scca_campaign_sections());
    $saved=get_post_meta($id,'_scca_campaign_layout',true);
    if (!is_array($saved)) return ['order'=>$all,'callout'=>'','limits'=>[]];
    $order=array_values(array_intersect(array_map('sanitize_key',(array)($saved['order']??[])),$all));
    $limits=[];
    foreach ($all as $key) {
        $n=isset($saved['limits'][$key])?(int)$saved['limits'][$key]:0;
        $limits[$key]=($n>=1 && $n<=10)?$n:0;
    }
    return [
        'order'=>$order,
        'callout'=>is_string($saved['callout']??null)?$saved['callout']:'',
        'limits'=>$limits,
    ];
}

function scca_campaign_timeline($id) {
    $raw=get_post_meta($id,'_scca_campaign_timeline',true);
    if (!is_array($raw)) return [];
    $clean=[];
    foreach ($raw as $row) {
        if (!is_array($row)) continue;
        $date=sanitize_text_field((string)($row['date']??''));
        $title=sanitize_text_field((string)($row['title']??''));
        $note=sanitize_text_field((string)($row['note']??''));
        $url=scca_link(trim((string)($row['url']??'')));
        if ($title==='' && $note==='') continue;
        $clean[]=['date'=>$date,'title'=>$title,'note'=>$note,'url'=>$url];
        if (count($clean)>=10) break;
    }
    return $clean;
}

// Per-issue curated external links metabox (also manageable from Command Center -> Campaigns).
add_action('add_meta_boxes_scca_issue',function($post){
    if (!current_user_can('edit_others_posts')) return;
    add_meta_box('scca-issue-links','Campaign external links',function($post){
        $links=scca_issue_links($post->ID);
        wp_nonce_field('scca_issue_links_'.$post->ID,'scca_issue_links_nonce');
        echo '<input type="hidden" name="scca_issue_links_version" value="'.esc_attr(wp_hash(serialize($links))).'">';
        echo '<p class="description">Optional HTTPS resources displayed at the bottom of this campaign section and on its campaign page. You can also arrange modules in <a href="'.esc_url(scca_desk_url(['tab'=>'campaigns','campaign'=>$post->ID])).'">Command Center → Campaigns</a>.</p>';
        for ($i=0;$i<8;$i++) {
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
    $links=scca_campaigns_clean_links(wp_unslash($_POST['scca_issue_links']??[]),8,false);
    if ($links) update_post_meta($id,'_scca_issue_links',wp_slash($links));
    else delete_post_meta($id,'_scca_issue_links');
});

// Assemble live, eligibility-filtered data for one scca_issue record.
function scca_campaign_build($issue,$scope,$outcomes_by_item,$assigned_links) {
    $id=$issue->ID;
    $struct=scca_structure_read($id);
    $places=scca_activity_places($issue);
    $tags=scca_activity_terms($id,'scca_issue_tag');
    $linked_actions=array_map('absint',(array)($struct['actions']??[]));
    if ($scalar_act=(int)scca_info($id,'action')) $linked_actions[]=$scalar_act;
    $linked_actions=array_values(array_unique(array_filter($linked_actions)));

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

    $partners=[];
    if (scca_info($id,'public_partners')) {
        $pids=array_map('absint',(array)($struct['partners']??[]));
        if ($sp=(int)scca_info($id,'partner')) $pids[]=$sp;
        foreach (array_unique(array_filter($pids)) as $pid) {
            if (get_post_type($pid)==='scca_partner' && scca_open($pid) && !scca_info($pid,'sample')) $partners[$pid]=get_post($pid);
        }
    }

    // Merge primary issue URL + per-issue links + Command Center links assigned to this campaign.
    $links=[];
    $seen=[];
    $push=function($row) use (&$links,&$seen){
        if (empty($row['url']) || isset($seen[$row['url']])) return;
        $seen[$row['url']]=true;
        $links[]=['label'=>$row['label'],'url'=>$row['url'],'note'=>$row['note']??''];
    };
    if ($primary=scca_link(scca_info($id,'url'))) $push(['label'=>scca_info($id,'label')?:'Learn more','url'=>$primary,'note'=>'']);
    foreach (scca_issue_links($id) as $row) $push($row);
    foreach ($assigned_links as $row) $push($row);

    $topic_keys=array_keys($tags);
    $first_topic=$topic_keys?$topic_keys[0]:'';
    return [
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
        'layout'=>scca_campaign_layout($id),
        'timeline'=>scca_campaign_timeline($id),
        'hub_url'=>$first_topic?scca_activity_url('',$first_topic):scca_activity_url(),
    ];
}

function scca_campaigns_outcomes_index() {
    static $index;
    if ($index!==null) return $index;
    $index=[];
    foreach (get_posts(['post_type'=>'scca_outcome','post_status'=>'publish','has_password'=>false,'posts_per_page'=>-1,'no_found_rows'=>true]) as $out) {
        if (scca_test_only($out->ID) || scca_info($out->ID,'sample') || scca_info($out->ID,'paused')) continue;
        $d=scca_structure_read($out->ID);
        $item_id=(int)($d['item']??0);
        if (!$item_id || empty($d['result'])) continue;
        $index[$item_id][]=['id'=>$out->ID,'title'=>$out->post_title,'result'=>$d['result'],'source'=>scca_link($d['source']??''),'date'=>get_post_time('Y-m-d',false,$out)];
    }
    return $index;
}

// Assemble live modules for /campaigns/ (plus general unassigned external links).
function scca_campaigns_data() {
    $cfg=scca_campaigns_config();
    $scope=scca_scope([]);
    $by_campaign=[];
    $general=[];
    foreach ($cfg['external'] as $row) {
        $cid=(int)($row['campaign']??0);
        if ($cid) $by_campaign[$cid][]=$row;
        else $general[]=$row;
    }

    $issues=[];
    if ($cfg['featured']) {
        foreach ($cfg['featured'] as $id) {
            if (get_post_type($id)==='scca_issue' && scca_open($id)) $issues[$id]=get_post($id);
        }
    } else {
        foreach (scca_records('scca_issue') as $p) $issues[$p->ID]=$p;
    }

    $outcomes=scca_campaigns_outcomes_index();
    $modules=[];
    foreach ($issues as $id=>$issue) {
        $modules[$id]=scca_campaign_build($issue,$scope,$outcomes,$by_campaign[$id]??[]);
    }
    return ['config'=>$cfg,'general_external'=>$general,'modules'=>$modules,'scope'=>$scope];
}

// Find active scca_issue campaigns linking back to a given post ID or topic slug.
function scca_related_campaigns($post_id=0,$topic='') {
    $post_id=absint($post_id);
    $topic=is_string($topic)?sanitize_key($topic):'';
    if (!$post_id && $topic==='') return [];
    $post_tags=$post_id?scca_activity_terms($post_id,'scca_issue_tag'):[];
    $cfg=scca_campaigns_config();
    $ordered=[];
    foreach ($cfg['featured'] as $cid) {
        if (get_post_type($cid)==='scca_issue' && scca_open($cid)) $ordered[$cid]=get_post($cid);
    }
    foreach (scca_records('scca_issue') as $p) {
        if (!isset($ordered[$p->ID])) $ordered[$p->ID]=$p;
    }
    $matches=[];
    foreach ($ordered as $cid=>$issue) {
        if ($post_id && $cid===$post_id) continue;
        $ctags=scca_activity_terms($cid,'scca_issue_tag');
        $hit=false;
        if ($topic!=='' && isset($ctags[$topic])) $hit=true;
        if (!$hit && $post_id) {
            if ((int)scca_info($post_id,'issue')===$cid) $hit=true;
            elseif (in_array($cid,array_map('absint',(array)get_post_meta($post_id,'_scca_org_issues',true)),true)) $hit=true;
            elseif ((int)scca_info($cid,'action')===$post_id || in_array($post_id,array_map('absint',(array)get_post_meta($cid,'_scca_org_actions',true)),true)) $hit=true;
            elseif ($post_tags && array_intersect_key($post_tags,$ctags)) $hit=true;
        }
        if ($hit) $matches[]=$issue;
    }
    return $matches;
}

// Assemble one campaign for single-scca_issue.php (works even if not pinned on /campaigns/).
function scca_campaign_module($id) {
    $post=get_post($id);
    if (!$post || $post->post_type!=='scca_issue') return null;
    $cfg=scca_campaigns_config();
    $assigned=[];
    foreach ($cfg['external'] as $row) {
        if ((int)($row['campaign']??0)===(int)$id) $assigned[]=$row;
    }
    $scope=scca_scope(scca_selection_input());
    return ['module'=>scca_campaign_build($post,$scope,scca_campaigns_outcomes_index(),$assigned),'scope'=>$scope];
}

function scca_campaign_customize($id) {
    $post=get_post($id);
    if (!$post || $post->post_type!=='scca_issue' || !current_user_can('edit_post',$id)) {
        echo '<p>Campaign not found or unavailable.</p>';
        return;
    }
    $layout=scca_campaign_layout($id);
    $timeline=scca_campaign_timeline($id);
    $links=scca_issue_links($id);
    $sections=scca_campaign_sections();
    $order_map=array_flip($layout['order']);
    $snap=['layout'=>$layout,'timeline'=>$timeline,'links'=>$links];
    $built=scca_campaign_module($id);
    $mod=$built['module'];
    $counts=[
        'actions'=>count($mod['actions']).' open alerts',
        'items'=>count($mod['items']).' upcoming items/meetings',
        'events'=>count($mod['events']).' upcoming events',
        'timeline'=>count($timeline).' milestones · '.count($mod['outcomes']).' verified results',
        'articles'=>count($mod['articles']).' tagged articles',
        'partners'=>count($mod['partners']).' consented partners',
        'links'=>count($mod['links']).' total links',
    ];
    if (isset($_GET['saved'])) echo '<p role="status" class="desk-success">Campaign page updated. <a href="'.esc_url(get_permalink($id)).'">View campaign page ↗</a></p>';
    if (isset($_GET['stale'])) echo '<p role="alert" class="notice notice-error">Another editor updated this campaign page. Reload and review before saving again.</p>';
    ?>
    <section>
    <p><a href="<?php echo esc_url(scca_desk_url(['tab'=>'campaigns'])); ?>">← Back to all campaigns</a></p>
    <h2>Customize campaign page · <?php echo esc_html($post->post_title); ?></h2>
    <p>Choose which modular sections appear on this campaign’s dedicated page and in what order. Live data is pulled automatically from Site Core.</p>
    <p><a class="desk-btn" href="<?php echo esc_url(get_permalink($id)); ?>">View campaign page ↗</a> <a class="desk-btn" href="<?php echo esc_url(get_edit_post_link($id)); ?>">Edit main text &amp; tags</a></p>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="scca_campaign_page_save">
    <input type="hidden" name="campaign_id" value="<?php echo (int)$id; ?>">
    <input type="hidden" name="scca_campaign_page_version" value="<?php echo esc_attr(wp_hash(serialize($snap))); ?>">
    <?php wp_nonce_field('scca_campaign_page_'.$id); ?>

    <h3>Spotlight text block / callout (optional)</h3>
    <p><textarea name="callout" rows="3" class="large-text" placeholder="Optional highlighted note or organizing callout shown above the campaign modules."><?php echo esc_textarea($layout['callout']); ?></textarea></p>

    <h3>Modular page sections &amp; order</h3>
    <table class="widefat striped" style="max-width:960px">
    <thead><tr><th>Show</th><th>Order</th><th>Items to display</th><th>Section</th><th>Live data right now</th></tr></thead>
    <tbody>
    <?php $idx=1; foreach ($sections as $key=>$label):
        $on=isset($order_map[$key]);
        $pos=$on?($order_map[$key]+1):($idx+10);
        $lim=(int)($layout['limits'][$key]??0);
    ?>
        <tr>
            <td><input type="checkbox" name="sections[]" value="<?php echo esc_attr($key); ?>" <?php checked($on); ?>></td>
            <td><input type="number" min="1" max="20" style="width:64px" name="sec_order[<?php echo esc_attr($key); ?>]" value="<?php echo (int)$pos; ?>"></td>
            <td><select name="sec_limit[<?php echo esc_attr($key); ?>]">
                <option value="0" <?php selected($lim,0); ?>>All</option>
                <?php for ($n=1;$n<=10;$n++): ?>
                    <option value="<?php echo $n; ?>" <?php selected($lim,$n); ?>><?php echo $n; ?></option>
                <?php endfor; ?>
            </select></td>
            <td><strong><?php echo esc_html($label); ?></strong></td>
            <td><?php echo esc_html($counts[$key]??''); ?></td>
        </tr>
    <?php $idx++; endforeach; ?>
    </tbody>
    </table>

    <h3>Timeline milestones (optional)</h3>
    <p class="description">Add key dates or milestones for this campaign. Verified <code>scca_outcome</code> results also appear automatically in the Timeline &amp; recent results section.</p>
    <?php for ($i=0;$i<8;$i++): $row=$timeline[$i]??['date'=>'','title'=>'','note'=>'','url'=>'']; ?>
        <p style="display:grid;grid-template-columns:.8fr 1.2fr 1.4fr 1.2fr;gap:8px;max-width:1040px">
            <input type="text" placeholder="Date / period" name="timeline[<?php echo $i; ?>][date]" value="<?php echo esc_attr($row['date']); ?>">
            <input type="text" placeholder="Milestone title" name="timeline[<?php echo $i; ?>][title]" value="<?php echo esc_attr($row['title']); ?>">
            <input type="text" placeholder="Short summary" name="timeline[<?php echo $i; ?>][note]" value="<?php echo esc_attr($row['note']); ?>">
            <input type="url" placeholder="https://... (optional source)" name="timeline[<?php echo $i; ?>][url]" value="<?php echo esc_attr($row['url']); ?>">
        </p>
    <?php endfor; ?>

    <h3>External links for this campaign</h3>
    <p class="description">Displayed at the bottom of this campaign’s section on <code>/campaigns/</code> and on this campaign’s page. (Links assigned to this campaign from the main Campaigns tab also appear automatically.)</p>
    <?php for ($i=0;$i<8;$i++): $row=$links[$i]??['label'=>'','url'=>'','note'=>'']; ?>
        <p style="display:grid;grid-template-columns:1fr 1.4fr 1.2fr;gap:8px;max-width:960px">
            <input type="text" placeholder="Link label" name="issue_links[<?php echo $i; ?>][label]" value="<?php echo esc_attr($row['label']); ?>">
            <input type="url" placeholder="https://..." name="issue_links[<?php echo $i; ?>][url]" value="<?php echo esc_attr($row['url']); ?>">
            <input type="text" placeholder="Short note (optional)" name="issue_links[<?php echo $i; ?>][note]" value="<?php echo esc_attr($row['note']); ?>">
        </p>
    <?php endfor; ?>

    <p><button class="desk-btn primary">Save Campaign Page</button></p>
    </form>
    </section>
    <?php
}

function scca_campaigns_settings() {
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    if (!empty($_GET['campaign'])) {
        scca_campaign_customize(absint($_GET['campaign']));
        return;
    }
    $cfg=scca_campaigns_config();
    $all_issues=scca_records('scca_issue');
    $order_map=array_flip($cfg['featured']);
    $live=scca_campaigns_data()['modules'];
    if (isset($_GET['saved'])) echo '<p role="status" class="desk-success">Campaigns page updated. <a href="'.esc_url(home_url('/campaigns/')).'">View Campaigns page ↗</a></p>';
    if (isset($_GET['stale'])) echo '<p role="alert" class="notice notice-error">Another editor updated Campaigns settings. Reload and review before saving again.</p>';
    ?>
    <section>
    <h2>Campaigns page</h2>
    <p>Choose and order the top-level issues shown on <code>/campaigns/</code> (and in the homepage’s <strong>Issues and campaigns</strong> band). Use <strong>Customize page</strong> to arrange modular sections, timelines, and links for each campaign’s dedicated page.</p>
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
        <table class="widefat striped" style="max-width:1040px">
        <thead><tr><th>Show</th><th>Order</th><th>Issue</th><th>Live connected records</th><th>Manage</th></tr></thead>
        <tbody>
        <?php foreach ($all_issues as $idx=>$issue):
            $iid=$issue->ID;
            $checked=isset($order_map[$iid]);
            $pos=$checked?($order_map[$iid]+1):($idx+10);
            $mod=$live[$iid]??null;
            $counts=$mod?(count($mod['actions']).' alerts · '.count($mod['items']).' agenda/meetings · '.count($mod['events']).' events · '.count($mod['articles']).' articles · '.count($mod['links']).' links'):'Active';
        ?>
            <tr>
                <td><input type="checkbox" name="featured[]" value="<?php echo (int)$iid; ?>" <?php checked($checked); ?>></td>
                <td><input type="number" min="1" max="99" style="width:64px" name="order[<?php echo (int)$iid; ?>]" value="<?php echo (int)$pos; ?>"></td>
                <td><strong><?php echo esc_html($issue->post_title); ?></strong></td>
                <td><?php echo esc_html($counts); ?></td>
                <td style="white-space:nowrap"><a class="desk-btn" href="<?php echo esc_url(scca_desk_url(['tab'=>'campaigns','campaign'=>$iid])); ?>">Customize page →</a> <a href="<?php echo esc_url(get_edit_post_link($iid)); ?>">Edit text</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        </table>
    <?php endif; ?>

    <h3>External links (assign to a campaign or general resources)</h3>
    <p class="description">Links assigned to a campaign appear at the bottom of that campaign’s section on <code>/campaigns/</code> and on its dedicated campaign page. Unassigned links appear in the general External resources band.</p>
    <?php for ($i=0;$i<10;$i++): $row=$cfg['external'][$i]??['campaign'=>0,'label'=>'','url'=>'','note'=>'']; ?>
        <p style="display:grid;grid-template-columns:1.1fr 1fr 1.3fr 1.1fr;gap:8px;max-width:1080px">
            <select name="external[<?php echo $i; ?>][campaign]">
                <option value="0">General / All campaigns</option>
                <?php foreach ($all_issues as $issue): ?>
                    <option value="<?php echo (int)$issue->ID; ?>" <?php selected((int)($row['campaign']??0),$issue->ID); ?>><?php echo esc_html($issue->post_title); ?></option>
                <?php endforeach; ?>
            </select>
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
        'external'=>scca_campaigns_clean_links(wp_unslash($_POST['external']??[]),12,true),
        'show_archive'=>!empty($_POST['show_archive']),
    ];
    update_option('scca_campaigns',$new,false);
    wp_safe_redirect(scca_desk_url(['tab'=>'campaigns','saved'=>1])); exit;
});

add_action('admin_post_scca_campaign_page_save',function(){
    $id=absint($_POST['campaign_id']??0);
    if (!$id || get_post_type($id)!=='scca_issue' || !current_user_can('edit_others_posts') || !current_user_can('edit_post',$id)) wp_die('Editor access required.');
    check_admin_referer('scca_campaign_page_'.$id);
    $snap=['layout'=>scca_campaign_layout($id),'timeline'=>scca_campaign_timeline($id),'links'=>scca_issue_links($id)];
    $ver=isset($_POST['scca_campaign_page_version']) && is_string($_POST['scca_campaign_page_version'])?$_POST['scca_campaign_page_version']:'';
    if (!hash_equals(wp_hash(serialize($snap)),$ver)) {
        wp_safe_redirect(scca_desk_url(['tab'=>'campaigns','campaign'=>$id,'stale'=>1])); exit;
    }
    $valid=array_keys(scca_campaign_sections());
    $picked=array_values(array_intersect(array_map('sanitize_key',(array)($_POST['sections']??[])),$valid));
    $orders=is_array($_POST['sec_order']??null)?$_POST['sec_order']:[];
    $ranked=[];
    foreach ($picked as $key) $ranked[$key]=isset($orders[$key])?max(1,min(20,(int)$orders[$key])):20;
    asort($ranked,SORT_NUMERIC);
    $raw_limits=is_array($_POST['sec_limit']??null)?$_POST['sec_limit']:[];
    $limits=[];
    foreach ($valid as $key) {
        $n=isset($raw_limits[$key])?(int)$raw_limits[$key]:0;
        $limits[$key]=($n>=1 && $n<=10)?$n:0;
    }
    $layout=[
        'order'=>array_keys($ranked),
        'callout'=>sanitize_textarea_field(wp_unslash((string)($_POST['callout']??''))),
        'limits'=>$limits,
    ];
    update_post_meta($id,'_scca_campaign_layout',wp_slash($layout));

    $raw_tl=is_array($_POST['timeline']??null)?wp_unslash($_POST['timeline']):[];
    $tl=[];
    foreach ($raw_tl as $row) {
        if (!is_array($row)) continue;
        $date=sanitize_text_field((string)($row['date']??''));
        $title=sanitize_text_field((string)($row['title']??''));
        $note=sanitize_text_field((string)($row['note']??''));
        $url=scca_link(trim((string)($row['url']??'')));
        if ($title==='' && $note==='') continue;
        $tl[]=['date'=>$date,'title'=>$title,'note'=>$note,'url'=>$url];
        if (count($tl)>=10) break;
    }
    if ($tl) update_post_meta($id,'_scca_campaign_timeline',wp_slash($tl));
    else delete_post_meta($id,'_scca_campaign_timeline');

    $links=scca_campaigns_clean_links(wp_unslash($_POST['issue_links']??[]),8,false);
    if ($links) update_post_meta($id,'_scca_issue_links',wp_slash($links));
    else delete_post_meta($id,'_scca_issue_links');

    wp_safe_redirect(scca_desk_url(['tab'=>'campaigns','campaign'=>$id,'saved'=>1])); exit;
});
