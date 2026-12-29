<?php
defined('ABSPATH') || exit;

function scca_desk_url($args=[]) {
    return add_query_arg(['page'=>'scca']+$args,admin_url('admin.php'));
}
function scca_desk_link($label,$url,$class='') {
    printf('<a class="%s" href="%s">%s</a>',esc_attr($class),esc_url($url),esc_html($label));
}
function scca_desk_date($id) {
    $date=scca_info($id,'date');
    if (!scca_valid_date($date)) return 'Date needed';
    $time=scca_info($id,'time');
    $label=date_create_immutable($date)->format('D, M j, Y');
    if ($time==='00:00' && !scca_info($id,'midnight_verified')) return $label.' · Time to be confirmed';
    return $label.(preg_match('/^\d\d:\d\d$/D',$time)?' · '.gmdate('g:i a',strtotime($time.' UTC')):'');
}
function scca_desk_state($m) {
    $id=$m->ID;
    $status=scca_info($id,'org_status');
    $date=scca_info($id,'date');
    $flags=[];
    if ($m->post_status!=='publish') $flags[]=ucfirst($m->post_status);
    if ($m->post_password!=='') $flags[]='Protected';
    if (scca_info($id,'paused')) $flags[]='Paused';
    if ($status==='pending') $flags[]='Unconfirmed';
    elseif ($status && $status!=='scheduled') $flags[]=ucfirst($status);
    if (!scca_valid_date($date)) $flags[]='Date needed';
    elseif ($date<scca_clock()->format('Y-m-d')) $flags[]='Past';
    if (!$flags && !scca_open($id)) $flags[]='Expired';
    return $flags?:['Active'];
}
function scca_desk_counts($m,$items) {
    $live=0;
    foreach ($items as $p) if (scca_activity_item_ready($p,$m,scca_clock()->format('Y-m-d')) && (scca_activity_places($m) || scca_activity_terms($p->ID,'scca_issue_tag'))) $live++;
    return $live.' of '.count($items).' approved & eligible';
}

function scca_desk_review($op,$ids) {
    $labels=scca_desk_actions()+['demo_on'=>'Activate demo','demo_off'=>'Return demo to drafts'];
    $messages=[
        'activate'=>'Confirms the schedule, clears Pause and publishes each meeting now. Check the meeting date and public content. Homepage placement and agenda approvals stay separate.',
        'pause'=>'Hides meetings and linked items from SCCA listings. Published WordPress links may still work.',
        'resume'=>'Clears Pause for confirmed, published meetings. Previously approved items can appear again.',
        'show'=>'Adds active meetings to the homepage queue. The first four by meeting date appear.',
        'hide'=>'Removes homepage placement. Meetings can still appear in activity hubs.',
        'tags'=>'Adds the listed suggestions to linked items. Existing tags stay assigned. Changes to public items take effect immediately.',
        'approve'=>'Publishes the linked items and enables their public summaries on activity hubs. Check all text, sources and assigned tags. Suggested tags require separate approval.',
        'withdraw'=>'Removes public summary approval. Record status and tags are preserved.',
        'demo_on'=>'Public test on this site. Publish the listed fictional meetings and items, confirm schedules, enable homepage placement and hub summaries, and assign suggested tags.',
        'demo_off'=>'Unpublish the listed demo meetings and items, pause and unconfirm meetings, clear homepage placement and hub approvals. Drafts and assigned tags remain available for reuse.'
    ];
    scca_desk_link('← Back to meetings',scca_desk_url());
    try { $plan=scca_desk_plan($ids,$op); }
    catch (Exception $e) { echo '<p>'.esc_html($e->getMessage()).'</p>'; return; }
    echo '<section class="desk-review"><h2>'.esc_html($labels[$op]).'</h2><p>'.esc_html($messages[$op]).'</p>';
    echo '<p><strong>'.count($plan['rows']).' records to change</strong> · '.count($plan['skip']).' skipped. Unchanged records are omitted.</p>';
    if (count($plan['rows'])>5) scca_desk_link('Jump to confirmation ↓','#desk-confirm');
    foreach ($plan['skip'] as $id=>$reason) echo '<p>'.esc_html(get_the_title($id).' — '.$reason).'</p>';
    foreach ($plan['rows'] as $id=>$row) {
        $item=get_post_type($id)==='scca_item';
        $parent=$item?(int)scca_info($id,'org_meeting'):$id;
        echo '<article><strong>'.esc_html(get_the_title($id)).'</strong><br>'.esc_html(($item?get_the_title($parent).' · ':'').scca_desk_date($parent));
        echo '<p>'.esc_html(ucfirst(get_post_status($id)).' → '.ucfirst($row['status'])).'</p>';
        if ($item) {
            echo '<p>'.esc_html(scca_info($id,'org_number').' · '.scca_info($id,'org_summary')).'</p><p>'.esc_html(scca_info($id,'org_why')).'</p>';
            echo '<p>Assigned tags · '.esc_html(implode(', ',scca_activity_terms($id,'scca_issue_tag'))?:'None').'</p>';
        } else {
            echo '<p>'.esc_html(implode(' · ',scca_desk_state(get_post($id))).' · '.scca_info($id,'place')).'</p>';
            echo '<p>'.esc_html(wp_strip_all_tags(get_post_field('post_excerpt',$id).' '.get_post_field('post_content',$id))).'</p>';
            if ($op==='activate' || $op==='resume') echo '<p>Previously approved items can reappear when a meeting becomes active.</p>';
        }
        if ($row['tags']) echo '<p><b>Add tags</b> · '.esc_html(implode(', ',$row['tags'])).'</p>';
        $url=scca_info($id,$item?'org_source':'source');
        if ($url) scca_desk_link($url,$url);
        echo ' ';scca_desk_link('Edit record',get_edit_post_link($id,'raw'));
        echo '</article>';
    }
    if ($plan['rows']) {
        echo '<form id="desk-confirm" method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
        wp_nonce_field('scca_desk');
        foreach (['action'=>'scca_desk','op'=>$op,'ids'=>implode(',',$ids),'signature'=>wp_hash(serialize($plan))] as $key=>$v)
            echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($v).'">';
        echo '<p><label><input required type="checkbox" name="reviewed" value="1"> I reviewed these changes and any content that will be public.</label></p>';
        echo '<button class="desk-btn primary">Confirm · '.esc_html($labels[$op]).'</button> ';
        scca_desk_link('Cancel',scca_desk_url(),'desk-btn');
        echo '</form>';
    }
    echo '</section>';
}

function scca_center() {
    if (!current_user_can('edit_others_posts')) wp_die('Editor access required.');
    $tabs=['meetings'=>'Meetings','preview'=>'Public preview','homepage'=>'Homepage','campaigns'=>'Campaigns','coalitions'=>'Coalitions','content'=>'Add & edit content'];
    if (function_exists('scca_import_panel') && current_user_can('manage_options') && scca_desk_demo_allowed()) $tabs['setup']='Staging setup';
    $tab=sanitize_key($_GET['tab']??'meetings');
    if (!isset($tabs[$tab])) $tab='meetings';
    ?>
    <div class="wrap" id="scca-desk">
    <header><div><div class="desk-kicker">SCCA &nbsp; / &nbsp; <?php echo esc_html(scca_clock()->format('l, F j').' · Pacific time'); ?></div>
    <h1>Command Center</h1></div><div class="desk-tools">
    <?php scca_desk_link('View site ↗',home_url('/'),'desk-btn');
    scca_desk_link('Import weekly JSON',admin_url('admin.php?page=scca-weekly'),'desk-btn primary'); ?></div></header>
    <hr class="wp-header-end">
    <nav aria-label="Command Center"><?php foreach ($tabs as $slug=>$name)
        printf('<a href="%s" %s>%s</a>',esc_url(scca_desk_url(['tab'=>$slug])),$tab===$slug?'aria-current="page"':'',esc_html($name)); ?></nav>
    <?php
    if (isset($_GET['changed'])) echo '<p role="status" class="desk-success">'.absint($_GET['changed']).' records updated. '. '<a href="'.esc_url(home_url('/')).'">Check public site ↗</a></p>';
    if ($tab==='preview') scca_preview_scope();
    elseif ($tab==='homepage') scca_home_settings();
    elseif ($tab==='campaigns' && function_exists('scca_campaigns_settings')) scca_campaigns_settings();
    elseif ($tab==='coalitions' && function_exists('scca_coalitions_settings')) scca_coalitions_settings();
    elseif ($tab==='setup') { echo '<p>Starter content for test sites only. Use Import weekly JSON for meetings.</p>';scca_import_panel(); }
    elseif ($tab==='content') {
        echo '<section><h2>Content library</h2>';
        foreach (['post'=>'News','page'=>'Pages']+scca_types()+['scca_item'=>'Agenda items'] as $type=>$name) {
            echo '<article class="desk-tools">';
            scca_desk_link($name,admin_url('edit.php?post_type='.$type));
            scca_desk_link('+ Add new',admin_url('post-new.php?post_type='.$type),'desk-btn'); echo '</article>';
        }
        echo '</section>';
    } elseif (!empty($_GET['op'])) scca_desk_review(sanitize_key($_GET['op']),wp_parse_id_list($_GET['ids']??[]));
    else scca_desk_list();
    echo '</div>';
}

function scca_desk_list() {
    list($meetings,$items)=scca_desk_records();
    $today=scca_clock()->format('Y-m-d');
    $sets=['all'=>[],'review'=>[],'active'=>[],'paused'=>[],'home'=>[],'past'=>[],'demo'=>[]];
    $labels=['all'=>'All','review'=>'Needs review','active'=>'Active','paused'=>'Paused','home'=>'Homepage','past'=>'Past','demo'=>'Demo'];
    $dates=[];
    foreach ($meetings as $id=>$m) {
        $date=scca_info($id,'date');
        $past=$date && $date<$today;
        $dates[$id]=($past?'1':'0').$date.scca_sort_time($id);
        $sets['all'][]=$id;
        if ($past) $sets['past'][]=$id;
        elseif (scca_open($id)) {
            $sets['active'][]=$id;
            if (scca_info($id,'watch')) $sets['home'][]=$id;
        } elseif (!in_array(scca_info($id,'org_status'),['cancelled','held'],true)) $sets['review'][]=$id;
        if (scca_info($id,'paused')) $sets['paused'][]=$id;
        if (scca_desk_demo($m)) $sets['demo'][]=$id;
    }
    asort($dates);
    $filter=sanitize_key($_GET['view']??'all');
    if (!isset($sets[$filter])) $filter='all';
    $query=sanitize_text_field(wp_unslash($_GET['q']??''));
    $result=array_filter(array_keys($dates),function($id) use ($sets,$filter,$query,$meetings){
        return in_array($id,$sets[$filter],true) && ($query==='' || stripos($meetings[$id]->post_title.' '.scca_info($id,'date').' '.implode(' ',scca_activity_places($meetings[$id])),$query)!==false);
    });
    if (!empty($_GET['record'])) $result=array_intersect($result,[absint($_GET['record'])]);
    $page=max(1,absint($_GET['pg']??1));
    $home=array_slice(scca_scope([])['watched'],0,4);
    $demoActive=count(array_intersect($sets['active'],$sets['demo']));
    ?>
    <div class="desk-grid"><div>
    <?php if ($sets['demo'] && scca_desk_demo_allowed()): ?>
        <div class="desk-demo"><div><strong>Test the pickers · <?php echo $demoActive; ?> active</strong><br><?php echo count($sets['demo']); ?> demo meetings · <?php echo array_sum(array_map(function($id) use($items){return count(array_filter($items[$id]??[],'scca_desk_demo'));},$sets['demo'])); ?> agenda items</div>
        <div class="desk-tools"><?php scca_desk_link($demoActive?'Review demo activation':'Activate demo',scca_desk_url(['op'=>'demo_on']),'desk-btn primary');scca_desk_link('Return to drafts',scca_desk_url(['op'=>'demo_off']),'desk-btn'); ?></div></div>
    <?php endif; ?>
    <section class="desk-table"><div class="desk-heading"><h2>Meeting controls</h2>
    <?php scca_desk_link('+ Add meeting',admin_url('post-new.php?post_type=scca_meeting')); ?></div>
    <div class="desk-filters"><?php foreach ($sets as $slug=>$set) {
        if ($slug==='demo' && !$set) continue;
        scca_desk_link($labels[$slug].' '.count($set),scca_desk_url(['view'=>$slug]),$filter===$slug?'selected':'');
    } ?></div>
    <form class="desk-tools" method="get"><input type="hidden" name="page" value="scca"><input type="hidden" name="view" value="<?php echo esc_attr($filter); ?>">
    <input type="search" aria-label="Find meetings" name="q" value="<?php echo esc_attr($query); ?>" placeholder="Meeting, location or YYYY-MM-DD"><button class="desk-btn">Search</button></form>
    <form method="get" class="desk-bulk"><input type="hidden" name="page" value="scca">
    <div class="desk-tools desk-bar"><label class="desk-select"><input type="checkbox" id="desk-all"> All on page</label>
    <select required name="op" aria-label="Bulk action"><option value="">Choose action…</option>
    <?php foreach (scca_desk_actions() as $key=>$label) printf('<option value="%s">%s</option>',esc_attr($key),esc_html($label)); ?>
    </select><button class="desk-btn primary">Review selected</button></div>
    <?php if (!$result) echo '<p>No matching meetings. <a href="'.esc_url(scca_desk_url()).'">Clear filters</a> or import weekly JSON.</p>';
    foreach (array_slice($result,($page-1)*20,20) as $id) {
        $m=$meetings[$id];
        $flags=scca_desk_state($m);
        $live=scca_open($id);
        $marked=scca_info($id,'watch');
        echo '<article id="meeting-'.$id.'"><div class="desk-row"><input type="checkbox" name="ids[]" value="'.$id.'" aria-label="'.esc_attr($m->post_title).'"><div>';
        echo '<div class="desk-date">'.esc_html(scca_desk_date($id)).'</div>';
        scca_desk_link(preg_replace('/ · [0-9]{4}-[0-9]{2}-[0-9]{2}$/','',$m->post_title),get_edit_post_link($id,'raw'),'desk-title');
        $places=scca_activity_places($m);
        echo '<div class="desk-place">'.esc_html($places?implode(', ',$places):'No location for picker').'</div>';
        echo '<div class="desk-flags '.($live?'live':'').'">'.esc_html(implode(' · ',$flags)).'</div></div><div class="desk-options">';
        $actions=scca_desk_actions();
        $op=$live?'pause':(scca_info($id,'paused') && !scca_desk_block($m,'resume',$today)?'resume':'activate');
        if (!scca_desk_block($m,$op,$today)) scca_desk_link($actions[$op],scca_desk_url(['ids'=>$id,'op'=>$op]),'desk-btn');
        else scca_desk_link('Edit details',get_edit_post_link($id,'raw'),'desk-btn');
        if ($live || $marked) scca_desk_link($marked?'Remove from homepage':'Show on homepage',scca_desk_url(['ids'=>$id,'op'=>$marked?'hide':'show']));
        echo '</div></div>';
        if (isset($items[$id])) {
            echo '<details><summary>Agenda · '.esc_html(scca_desk_counts($m,$items[$id])).'</summary>';
            foreach (['tags','approve','withdraw'] as $op) scca_desk_link($actions[$op],scca_desk_url(['ids'=>$id,'op'=>$op]),'desk-btn');
            foreach ($items[$id] as $p) {
                echo '<p>';scca_desk_link($p->post_title,get_edit_post_link($p->ID,'raw'));
                echo '<br>'.esc_html(ucfirst($p->post_status).' · '.(scca_info($p->ID,'public_item')?'Approved':'Needs approval').' · Tags: '.(implode(', ',scca_activity_terms($p->ID,'scca_issue_tag'))?:'None')).'</p>';
            }
            echo '</details>';
        }
        echo '</article>';
    } ?>
    </form>
    <div class="desk-tools"><?php for ($i=1;$i<=ceil(count($result)/20);$i++) if (count($result)>20) scca_desk_link('Page '.$i,scca_desk_url(['view'=>$filter,'q'=>$query,'pg'=>$i]),'desk-btn'); ?></div>
    </section></div>
    <aside><section><div class="desk-kicker">Upcoming decisions</div><h2>On the homepage</h2>
    <?php if (!$home) echo '<p>No meetings selected yet.</p>';
    foreach ($home as $id) {
        echo '<article><div class="desk-date">'.esc_html(scca_desk_date($id)).'</div>';
        scca_desk_link(get_the_title($id),current_user_can('edit_post',$id)?get_edit_post_link($id,'raw'):get_permalink($id));echo '</article>';
    } ?>
    <p>The first four active meetings marked for the homepage appear in date order.</p>
    <?php scca_desk_link('Edit homepage →',scca_desk_url(['tab'=>'homepage'])); ?></section>
    <section><h2>From draft to public</h2>
    <ol><li><b>Publish & activate</b> confirms the meeting and clears Pause.</li><li><b>Show on homepage</b> adds it to Upcoming decisions.</li><li>Open <b>Agenda</b> to approve issue tags and publish summaries to the pickers.</li></ol>
    <?php scca_desk_link('Review activity hubs →',admin_url('admin.php?page=scca-hubs')); ?></section>
    <section><h2>Site checks</h2>
    <?php $lead=scca_config()['lead'];
    if ($lead && current_user_can('edit_post',$lead)) {
        echo '<p>Selected feature<br>';scca_desk_link(get_the_title($lead),get_edit_post_link($lead,'raw'));echo '</p>';
    } ?>
    <?php if (!scca_config()['donate']) scca_desk_link('Donation link needed →',scca_desk_url(['tab'=>'homepage']));
    else echo '<p>Donation link configured</p>'; ?>
    <p>Pausing hides SCCA listings. Published links may still work.</p></section></aside></div>
    <?php
}

add_action('admin_enqueue_scripts',function(){
    $screen=get_current_screen();
    if (!$screen || !in_array($screen->id,['toplevel_page_scca','edit-scca_meeting','scca_page_scca-weekly','edit-scca_placement','scca_page_scca-hubs'],true)) return;
    wp_enqueue_style('scca-desk',plugins_url('desk.css',__FILE__),[],'0.4.0-alpha.1');
    wp_enqueue_script('scca-desk',plugins_url('desk.js',__FILE__),[],'0.4.0-alpha.1',true);
});
add_action('manage_posts_extra_tablenav',function($which){
    if ($which==='top' && get_current_screen()->id==='edit-scca_meeting' && current_user_can('edit_others_posts'))
        scca_desk_link('Meeting controls & demo →',scca_desk_url(),'button button-primary');
});
add_filter('manage_scca_meeting_posts_columns',function($cols){
    unset($cols['author']);
    return array_slice($cols,0,2,true)+['desk_when'=>'Meeting date · PT','desk_state'=>'Visibility','desk_items'=>'Agenda items']+array_slice($cols,2,null,true);
});
add_action('manage_scca_meeting_posts_custom_column',function($name,$id){
    if (strpos($name,'desk_')!==0 || !current_user_can('edit_post',$id)) return;
    if ($name==='desk_when') echo esc_html(scca_desk_date($id));
    if ($name==='desk_state') {
        echo esc_html(implode(' · ',scca_desk_state(get_post($id))).(scca_info($id,'watch')?' · Homepage marked':'')).'<br>';
        if (current_user_can('edit_others_posts')) scca_desk_link('Meeting controls',scca_desk_url(['record'=>$id]));
    }
    if ($name==='desk_items') {
        static $items;
        if (!isset($items)) $items=scca_desk_records()[1];
        echo esc_html(scca_desk_counts(get_post($id),$items[$id]??[]));
    }
},10,2);
add_filter('bulk_actions-edit-scca_meeting',function($actions){
    if (current_user_can('edit_others_posts')) foreach (scca_desk_actions() as $key=>$label) $actions['scca_'.$key]='SCCA · '.$label;
    return $actions;
});
add_filter('handle_bulk_actions-edit-scca_meeting',function($url,$action,$ids){
    $key=substr($action,5);
    return strpos($action,'scca_')===0 && isset(scca_desk_actions()[$key])?scca_desk_url(['op'=>$key,'ids'=>implode(',',wp_parse_id_list($ids))]):$url;
},10,3);

function scca_dashboard_widget() {
    if (!current_user_can('edit_others_posts')) return;
    $today=scca_clock()->format('Y-m-d');
    [$meetings,$items]=scca_desk_records();
    $active=$review=$paused=0;
    foreach ($meetings as $m) {
        $d=scca_info($m->ID,'date');
        $past=$d && $d<$today;
        if (scca_open($m->ID) && !$past) $active++;
        elseif (scca_info($m->ID,'paused')) $paused++;
        $st=scca_desk_counts($m,$items[$m->ID]??[]);
        if (!$past && ($m->post_status==='draft' || $st['awaiting'] || $st['tags'])) $review++;
    }
    $watched=count(scca_scope([])['watched']??[]);
    $campaigns=function_exists('scca_campaigns_config')?count(array_filter(scca_campaigns_config()['featured'],function($id){return get_post_type($id)==='scca_issue' && scca_open($id);})):0;
    if (!$campaigns) $campaigns=count(scca_records('scca_issue'));
    $partners=function_exists('scca_coalitions_list')?count(scca_coalitions_list(false)):0;
    $last_batch=get_posts(['post_type'=>'scca_mtw_batch','post_status'=>'private','posts_per_page'=>1,'orderby'=>'date','order'=>'DESC','no_found_rows'=>true]);
    $cfg=scca_config();

    echo '<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:12px">';
    $cards=[
        ['Active meetings',$active,scca_desk_url(['view'=>'active'])],
        ['On homepage',min(4,$watched).' / 4',scca_desk_url(['view'=>'home'])],
        ['Needs review',$review,scca_desk_url(['view'=>'review'])],
        ['Active campaigns',$campaigns,scca_desk_url(['tab'=>'campaigns'])],
        ['Coalition partners',$partners,scca_desk_url(['tab'=>'coalitions'])],
        ['Paused meetings',$paused,scca_desk_url(['view'=>'paused'])],
    ];
    foreach ($cards as $c) {
        printf('<a href="%s" style="display:block;padding:10px 12px;border:1px solid #dcdcde;border-radius:4px;text-decoration:none;background:#f6f7f7"><span style="display:block;font-size:12px;color:#50575e">%s</span><strong style="font-size:20px;color:#134e39">%s</strong></a>',
            esc_url($c[2]),esc_html($c[0]),esc_html((string)$c[1]));
    }
    echo '</div>';

    if ($last_batch) {
        $b=$last_batch[0];
        $log=get_post_meta($b->ID,'_scca_log',true);
        $state=is_array($log)?($log['state']??'recorded'):'recorded';
        printf('<p style="margin:6px 0"><strong>Last Weekly JSON:</strong> <a href="%s">%s</a> (%s · %s)</p>',
            esc_url(admin_url('admin.php?page=scca-weekly&batch='.$b->ID)),
            esc_html($b->post_title),esc_html($state),esc_html(get_the_date('M j, Y',$b)));
    }

    $alerts=[];
    if (empty($cfg['donate'])) $alerts[]='<a href="'.esc_url(scca_desk_url(['tab'=>'homepage'])).'">Add Donate URL</a>';
    if (!empty($cfg['lorem'])) $alerts[]='<a href="'.esc_url(scca_desk_url(['tab'=>'homepage'])).'">Lorem ipsum placeholders are ON</a>';
    if ($alerts) echo '<p style="margin:8px 0;padding:8px 10px;background:#fcf9e8;border-left:3px solid #dba617"><strong>Site checks:</strong> '.implode(' · ',$alerts).'</p>';

    echo '<p style="display:flex;flex-wrap:wrap;gap:6px;margin:12px 0 0">';
    printf('<a class="button button-primary" href="%s">Open Command Center →</a>',esc_url(scca_desk_url()));
    printf('<a class="button" href="%s">Import Weekly JSON</a>',esc_url(admin_url('admin.php?page=scca-weekly')));
    printf('<a class="button" href="%s">Campaigns</a>',esc_url(scca_desk_url(['tab'=>'campaigns'])));
    printf('<a class="button" href="%s">Coalitions</a>',esc_url(scca_desk_url(['tab'=>'coalitions'])));
    echo '</p>';
}
add_action('wp_dashboard_setup',function(){
    if (current_user_can('edit_others_posts')) {
        wp_add_dashboard_widget('scca_command_center_summary','SCCA Command Center','scca_dashboard_widget');
    }
});
