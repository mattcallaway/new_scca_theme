<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
    add_submenu_page('scca','Weekly JSON','Weekly JSON','edit_others_posts','scca-weekly','scca_mtw_screen');
},12);

function scca_mtw_url($args=[]) {
    return add_query_arg($args,admin_url('admin.php?page=scca-weekly'));
}
function scca_mtw_session($token) {
    scca_mtw_require(is_string($token) && preg_match('/^[a-f0-9-]{36}$/D',$token),'Invalid preview.');
    return 'scca_mtw_'.get_current_user_id().'_'.$token;
}
function scca_mtw_form($op,$token='') {
    echo '<form method="post" enctype="multipart/form-data" action="'.esc_url(admin_url('admin-post.php')).'">';
    echo '<input type="hidden" name="action" value="scca_weekly"><input type="hidden" name="op" value="'.esc_attr($op).'">';
    echo '<input type="hidden" name="token" value="'.esc_attr($token).'">';
    wp_nonce_field('scca_weekly_'.$op.'_'.$token);
}
add_action('admin_post_scca_weekly',function(){
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    $op=sanitize_key($_POST['op']??'');
    $token=sanitize_text_field(wp_unslash($_POST['token']??''));
    check_admin_referer('scca_weekly_'.$op.'_'.$token);
    $args=[];
    try {
        if ($op==='upload') {
            $f=$_FILES['companion']??[];
            scca_mtw_require(isset($f['error']) && $f['error']===UPLOAD_ERR_OK && is_uploaded_file($f['tmp_name'])
                && $f['size']<=1048576 && strtolower(pathinfo($f['name'],PATHINFO_EXTENSION))==='json','Choose a JSON file up to 1 MiB.');
            $j=scca_mtw_parse(file_get_contents($f['tmp_name']));
            $rows=scca_mtw_plan($j);
            $token=wp_generate_uuid4();
            $cache=['data'=>$j,'version'=>wp_hash(serialize($rows))];
            scca_mtw_require(set_transient(scca_mtw_session($token),$cache,HOUR_IN_SECONDS),'Could not save preview. Try a smaller file.');
            $args=['preview'=>$token];
        } elseif ($op==='undo') {
            scca_mtw_require(!empty($_POST['confirm']),'Confirm rollback first.');
            scca_mtw_undo((int)$token);
            $args=['done'=>'undo'];
        } elseif ($op==='apply') {
            $cache=get_transient(scca_mtw_session($token));
            scca_mtw_require($cache,'Preview expired. Upload the file again.');
            scca_mtw_require(isset($_POST['reviewed'],$_POST['complete']) && is_array($_POST['pick']??null)
                && is_array($_POST['edit']??[]),'Check the confirmation and select drafts. For large files, try a smaller batch.');
            $batch=scca_mtw_apply($cache['data'],$_POST['pick'],wp_unslash($_POST['edit']??[]),$cache['version']);
            delete_transient(scca_mtw_session($token));
            $args=['batch'=>$batch];
        }
    } catch (Throwable $e) {
        set_transient('scca_mtw_notice_'.get_current_user_id(),$e->getMessage(),120);
        if ($op==='apply' && !empty($cache)) $args=['preview'=>$token];
    }
    wp_safe_redirect(scca_mtw_url($args));
    exit;
});

function scca_mtw_input($key,$field,$label,$value,$long=false) {
    $name='edit['.$key.']['.$field.']';
    echo '<label>'.esc_html($label);
    if ($long) echo '<textarea class="widefat" rows="4" name="'.esc_attr($name).'">'.esc_textarea($value).'</textarea>';
    else echo '<input class="widefat" type="text" name="'.esc_attr($name).'" value="'.esc_attr($value).'">';
    echo '</label>';
}

function scca_mtw_details($key,$row,$options) {
    $r=$row['r'];
    $group=$row['group'];
    $new=$row['state']==='new';
    $name='edit['.$key.']';
    $labels=['existing'=>'Already saved · kept','new'=>'New draft','conflict'=>'Different or manual · preserved','blocked'=>'Unresolved match · held'];
    $check=$new || ($group==='item' && $row['state']==='existing');
    echo '<div class="mtw-line"><strong>'.esc_html($labels[$row['state']]).'</strong>';
    if ($check) echo '<label><input type="checkbox" checked name="pick['.esc_attr($key).']" value="1"> '.($new?'Include':'Reuse in new edition').'</label>';
    if ($row['id']) echo '<a target="_blank" rel="noopener" href="'.esc_url(get_edit_post_link($row['id'])).'">Review saved #'.intval($row['id']).' ↗</a>';
    echo '</div>';
    if ($group==='edition') return;
    $prefix=$group==='item'?'Item '.$r['number'].' · '.(!empty($r['item_time'])?$r['item_time'].' PT · ':''):'';
    echo '<details'.($row['state']==='conflict'?' open':'').'><summary>'.esc_html($group==='item'?$prefix.$row['title']:'Review details and sources').'</summary>';
    if ($row['id'] && $row['state']==='conflict') {
        $id=$row['id'];
        $saved=scca_structure_read($id);
        echo '<p><strong>Saved</strong> '.esc_html(implode(' · ',array_filter([get_the_title($id),scca_info($id,'date'),scca_info($id,'time'),$saved['summary']??'',$saved['why']??'']))).'</p><strong>Incoming</strong>';
    }
    if ($group==='meeting') {
        echo '<p>'.esc_html(scca_jurisdictions()[$r['jurisdiction']].' · '.($r['location']??'Location unknown').' · '.($r['meeting_status']??'Unconfirmed')).'</p>';
        if (empty($r['official_agenda_url'])) echo '<p>Official agenda unconfirmed. Check the source before publishing.</p>';
    }
    if ($new) scca_mtw_input($key,'title','Draft title',$row['title'],$group==='item');
    if ($group==='item') {
        $tags=implode(', ',$r['issue_tags']);
        if ($new) {
            scca_mtw_input($key,'summary','Issue Summary',$r['issue_summary'],true);
            scca_mtw_input($key,'why','Why it matters',$r['why_it_matters'],true);
            scca_mtw_input($key,'points','Talking points',$r['talking_points']??'',true);
            scca_mtw_input($key,'tags','Suggested tag slugs, separated by commas',$tags);
            echo '<label><input type="checkbox" name="'.esc_attr($name).'[approve]" value="1"> Approve and assign these tags, creating missing terms</label>';
            foreach (['issues'=>'Related issue','actions'=>'Related action'] as $field=>$label) {
                echo '<label>'.esc_html($label).' <select name="'.esc_attr($name).'['.$field.']"><option value="">None</option>';
                foreach ($options[$field] as $id=>$title) echo '<option value="'.intval($id).'">'.esc_html($title).'</option>';
                echo '</select></label>';
            }
            echo '<label><input type="checkbox" name="'.esc_attr($name).'[priority]" value="1"> Flag for homepage review</label>';
        } else echo '<p>'.esc_html($r['issue_summary']).'</p><p>'.esc_html($r['why_it_matters']).'</p><p>'.esc_html($tags).'</p>';
    }
    if ($group==='event') {
        echo '<p>'.esc_html($r['start_local'].' – '.($r['end_local']??'end unknown').' PT · '.implode(', ',array_filter($r['location']??[]))).'</p>';
        if ($new) scca_mtw_input($key,'description','Event description',$r['description'],true);
        else echo '<p>'.esc_html($r['description']).'</p>';
    }
    foreach (['Source'=>$r['source_link']['url']??'','Agenda'=>$r['official_agenda_url']??'','Participation'=>$r['participation_url']??'',
        'Staff report'=>$r['staff_report_url']??'','Official item'=>$r['official_item_url']??'','RSVP'=>$r['rsvp']['url']??''] as $label=>$url) {
        if ($url) echo '<p>'.esc_html($label).' · <code>'.esc_html($url).'</code></p>';
    }
    echo '</details>';
}

function scca_mtw_preview($token,$cache) {
    $j=$cache['data'];
    $rows=scca_mtw_plan($j);
    $ed=$j['edition'];
    $today=scca_clock();
    $counts=$j['counts'];
    $totals=array_count_values(array_column($rows,'state'));
    $options=['issues'=>[],'actions'=>[]];
    foreach (scca_mtw_records() as $p) {
        if (!in_array($p->post_type,['scca_issue','scca_action'],true) || !current_user_can('edit_post',$p->ID)) continue;
        $options[substr($p->post_type,5).'s'][$p->ID]=$p->post_title.' #'.$p->ID;
    }
    echo '<a href="'.esc_url(scca_mtw_url()).'">← Upload another file or view history</a>';
    if (!hash_equals($cache['version'],wp_hash(serialize($rows)))) {
        echo '<p>The match list changed. Upload again to review.</p>';
        return;
    }
    echo '<h2>'.esc_html($j['source']['section']??$ed['key']??'Event preview').'</h2>';
    printf('<p>%d meetings · %d agenda entries · %d events · Coverage %s</p>',$counts['meetings'],$counts['agenda_items'],$counts['events'],esc_html($j['coverage_status']??'unknown'));
    printf('<p>%d new records including dependencies · %d existing · %d held or different</p>',$totals['new']??0,$totals['existing']??0,($totals['conflict']??0)+($totals['blocked']??0));
    echo '<p>Existing records stay unchanged. Review corrections manually. Deselecting a new meeting skips its items. New items for an existing edition must be added to it by an editor. Meeting bodies are matched or created as drafts. Links are unverified.</p>';
    foreach ($j['review']['notes']??[] as $note) echo '<p>'.esc_html($note).'</p>';
    if ($j['meetings']) {
        $start=new DateTimeImmutable($ed['week_start'],$today->getTimezone());
        $monday=$today->modify('monday this week');
        echo '<details class="mtw-sheet"><summary>Rehearse as this week · preview only</summary><p>Historical example. Dates below are simulated. Saving uses only original dates.</p>';
        foreach ($j['meetings'] as $m) {
            $offset=$start->diff(new DateTimeImmutable($m['date'],$today->getTimezone()))->days;
            echo '<p><strong>'.esc_html($monday->modify('+'.$offset.' days')->format('D M j, Y').' · '.($m['start_time']??'Time unknown').' PT · '.$m['body']).'</strong></p>';
            foreach ($j['agenda_items'] as $i) if ($i['meeting_ref']===$m['ref']) echo '<div>'.esc_html($i['number'].' · '.$i['title']).'</div>';
        }
        echo '</details>';
    }
    scca_mtw_form('apply',$token);
    foreach ($rows as $key=>$row) {
        $r=$row['r'];
        $group=$row['group'];
        if ($group==='body' || $group==='item') continue;
        $date=$r['date']??substr($r['start_local']??'',0,10);
        echo '<section class="mtw-sheet"><h3>'.esc_html($row['title']).'</h3>';
        if ($date) echo '<p>'.($date<$today->format('Y-m-d')?'Past · ':'').esc_html($date.' · '.($r['start_time']??(isset($r['start_local'])?substr($r['start_local'],11):'Time unknown'))).' PT</p>';
        scca_mtw_details($key,$row,$options);
        if ($group==='meeting') {
            foreach ($rows as $child=>$item) if ($item['parent']===$key) {
                echo '<hr>';
                scca_mtw_details($child,$item,$options);
            }
        }
        echo '</section>';
    }
    if (!empty($totals['new'])) {
        echo '<label><input type="checkbox" name="reviewed" required value="1"> I reviewed these selections. Create drafts only.</label>';
        echo '<input type="hidden" name="complete" value="1">';
        submit_button('Create selected drafts');
    } else echo '<p>No new drafts. Existing work will be preserved.</p>';
    echo '</form>';
}

function scca_mtw_history() {
    echo '<h2>Import history</h2>';
    $page=max(1,absint($_GET['batch_page']??1));
    $q=new WP_Query(['post_type'=>'scca_mtw_batch','post_status'=>'private','posts_per_page'=>10,'paged'=>$page,'orderby'=>'ID','order'=>'DESC']);
    foreach ($q->posts as $post) {
        $id=$post->ID;
        $log=get_post_meta($id,'_scca_log',true);
        if (!$log) continue;
        echo '<details class="mtw-sheet"'.(intval($_GET['batch']??0)===$id?' open':'').'><summary>#'.$id.' · '.esc_html($post->post_title.' · '.$log['state'].' · '.$post->post_date).'</summary>';
        $user=get_userdata($post->post_author);
        echo '<p>'.esc_html($user?$user->display_name:'Unknown editor').' · '.count($log['created']).' records remaining · '.count($log['trashed']??[]).' moved to Trash</p>';
        if (!empty($log['revision'])) echo '<p>Submitted revision '.intval($log['revision']).'</p>';
        foreach ($log['created'] as $record=>$digest) {
            $link=get_edit_post_link($record);
            $prefix=get_post_meta($record,'_scca_mtw_priority',true)?'Priority review · ':'';
            echo '<p>'.esc_html($prefix).'#'.intval($record).' ';
            if ($link) echo '<a href="'.esc_url($link).'">'.esc_html(get_the_title($record)).'</a>';
            echo ' · '.esc_html(get_post_status($record)?:'Unavailable').'</p>';
        }
        if ($log['created']) {
            scca_mtw_form('undo',(string)$id);
            echo '<label><input type="checkbox" value="1" name="confirm" required> Move only unchanged drafts in this batch to Trash. Shared tags remain.</label>';
            submit_button('Roll back batch','secondary');
            echo '</form>';
        }
        echo '</details>';
    }
    if ($page>1) echo '<a href="'.esc_url(scca_mtw_url(['batch_page'=>$page-1])).'">Newer imports</a> ';
    if ($page<$q->max_num_pages) echo '<a href="'.esc_url(scca_mtw_url(['batch_page'=>$page+1])).'">Older imports</a>';
}

function scca_mtw_screen() {
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    echo '<div class="wrap scca-mtw"><h1>Weekly JSON</h1>
    <style>.scca-mtw{max-width:820px;overflow-wrap:anywhere}.scca-mtw label,.scca-mtw summary{display:block;padding:9px 0}.scca-mtw summary{display:list-item;cursor:pointer;font-weight:600}.scca-mtw input,.scca-mtw select{max-width:100%}.mtw-sheet{background:white;padding:12px 18px;border-left:4px solid #176345;margin:16px 0}.mtw-line{display:flex;flex-wrap:wrap;align-items:center;gap:12px}.mtw-sheet h3{margin-top:6px}.scca-mtw code{white-space:normal}</style>';
    $notice='scca_mtw_notice_'.get_current_user_id();
    if ($msg=get_transient($notice)) {
        delete_transient($notice);
        echo '<div class="notice notice-error"><p>'.esc_html($msg).'</p></div>';
    }
    if (isset($_GET['batch'])) echo '<p>Review the batch below. Nothing was published or sent.</p>';
    if (isset($_GET['done'])) echo '<p>Rollback completed. Review history below.</p>';
    $token=sanitize_text_field(wp_unslash($_GET['preview']??''));
    if ($token && preg_match('/^[a-f0-9-]{36}$/D',$token) && ($cache=get_transient(scca_mtw_session($token)))) {
        scca_mtw_preview($token,$cache);
    } else {
        if ($token) echo '<p>Preview unavailable. Upload the file again.</p>';
        echo '<p>Preview a weekly edition, Section 3, event insert or correction. Use a UTF-8 JSON file up to 1 MiB. Previews expire after one hour.</p>';
        scca_mtw_form('upload');
        echo '<label>Meetings to Watch companion <input type="file" accept=".json,application/json" required name="companion"></label>';
        submit_button('Validate and preview');
        echo '</form>';
        scca_mtw_history();
    }
    echo '</div>';
}

// Keep the submitted evidence accessible after the transient preview expires.
add_action('add_meta_boxes',function($type,$post) {
    if (!$post || !current_user_can('edit_others_posts') || !current_user_can('edit_post',$post->ID)
        || !get_post_meta($post->ID,'_scca_mtw_batch',true)) return;
    add_meta_box('scca-weekly-source','Weekly import · staff review',function($post){
        $id=$post->ID;
        $batch=get_post_meta($id,'_scca_mtw_batch',true);
        $source=get_post_meta($id,'_scca_mtw_source',true);
        $tags=get_post_meta($id,'_scca_mtw_tags',true);
        echo '<p>Batch #'.intval($batch).' · Original submission. Verify dates, participation and sources before public use.</p>';
        if (get_post_meta($id,'_scca_mtw_priority',true)) echo '<p><strong>Flagged for homepage review</strong></p>';
        if ($tags) echo '<p>Reviewed tag list · '.esc_html(implode(', ',$tags)).'. Check Issue tags for actual assignments.</p>';
        if (!empty($source['item_time'])) echo '<p>Item scheduled for '.esc_html($source['item_time']).' PT</p>';
        echo '<details><summary>View source fields</summary><pre style="white-space:pre-wrap;overflow-wrap:anywhere">'.
            esc_html(wp_json_encode($source,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)).'</pre></details>';
    },$type,'normal','default');
},12,2);
