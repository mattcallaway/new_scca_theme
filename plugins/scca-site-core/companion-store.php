<?php
defined('ABSPATH') || exit;

add_action('init',function(){
    register_post_type('scca_mtw_batch',['public'=>false,'show_ui'=>false,'show_in_rest'=>false,
        'rewrite'=>false,'query_var'=>false,'can_export'=>false,'supports'=>['title'],
        'capability_type'=>'scca_mtw_batch','map_meta_cap'=>false]);
});

function scca_mtw_records() {
    return get_posts(['post_type'=>array_merge(array_keys(scca_internal_types()),array_keys(scca_types())),
        'post_status'=>['draft','publish','future','pending','private'],'posts_per_page'=>-1,
        'orderby'=>'ID','order'=>'ASC','suppress_filters'=>true]);
}

function scca_mtw_canonical($v) {
    if (!is_array($v) || !$v) return $v;
    if (array_keys($v)!==range(0,count($v)-1)) ksort($v);
    foreach ($v as $k=>$item) $v[$k]=scca_mtw_canonical($item);
    return $v;
}

function scca_mtw_digest($row) {
    $data=$row['r'];
    unset($data['ref'],$data['meeting_ref']);
    return hash('sha256',wp_json_encode([$row['title'],scca_mtw_canonical($data)]));
}

function scca_mtw_plan($j) {
    $rows=scca_mtw_rows($j);
    $index=[];
    $review=[];
    foreach (scca_mtw_records() as $post) {
        $id=$post->ID;
        $key=get_post_meta($id,'_scca_mtw_key',true);
        if ($key) $index[$key][$id]=$id;
        $group=substr($post->post_type,5);
        $data=scca_structure_read($id);
        $parts=[];
        if ($group==='body') {
            foreach ($data['areas']??[] as $area) $index[scca_mtw_key('body',[$area,$post->post_title])][$id]=$id;
        } elseif ($group==='edition' && !empty($data['week'])) $parts=[$data['week']];
        elseif ($group==='event') $parts=[$post->post_title,scca_info($id,'date')];
        elseif ($group==='meeting') {
            $body=(int)($data['body']??0);
            if ($body && !empty($j['edition']['week_start']) && scca_info($id,'date')>=$j['edition']['week_start']
                && scca_info($id,'date')<=$j['edition']['week_end']) $review['body-'.$body][$id]=$id;
            $parts=[$body?'#'.$body:$post->post_title,scca_info($id,'date')];
        } elseif ($group==='item') {
            $mid=(int)($data['meeting']??0);
            $parts=[$mid,$data['number']??''];
            $original=get_post_meta($id,'_scca_mtw_source',true);
            foreach ($original['numbers']??[] as $num) $index[scca_mtw_key('item',[$mid,$num])][$id]=$id;
            $index[scca_mtw_key('item-title',[$mid,$post->post_title])][$id]=$id;
        }
        if ($parts) $index[scca_mtw_key($group,$parts)][$id]=$id;
    }
    foreach ($rows as $key=>&$row) {
        $r=$row['r'];
        $group=$row['group'];
        $matches=$index[$key]??[];
        $parent=$rows[$row['parent']]??[];
        $pid=$parent['id']??0;
        $row['state']='new';
        $row['id']=0;
        if (!$matches && $group==='event') $matches+=($index[scca_mtw_key('event',[$r['title'],substr($r['start_local'],0,10)])]??[]);
        if (!$matches && $group==='meeting') {
            foreach ([$r['body'],trim($row['title']),'#'.$pid] as $label) {
                $matches+=($index[scca_mtw_key('meeting',[$label,$r['date']])]??[]);
            }
        }
        if ($group==='meeting' && !$matches && empty($r['source_key']) && $pid && $j['scope']==='correction') {
            $matches=$review['body-'.$pid]??[];
        }
        if (!$matches && $group==='item' && $pid) {
            $matches+=($index[scca_mtw_key('item-title',[$pid,$r['title']])]??[]);
            foreach (array_merge([$r['number']],$r['numbers']??[]) as $n) {
                $matches+=($index[scca_mtw_key('item',[$pid,$n])]??[]);
            }
        }
        if (count($matches)>1 || in_array($parent['state']??'',['conflict','blocked'],true)) {
            $row['state']='blocked';
        } elseif ($matches) {
            $id=reset($matches);
            if (!scca_reference_ok($id,['scca_'.$group])) {
                $row['state']='blocked';
                continue;
            }
            $row['id']=$id;
            $row['saved_version']=scca_mtw_snapshot($id);
            $same=get_post_meta($id,'_scca_mtw_digest',true)===scca_mtw_digest($row);
            if ($group==='body') {
                $same=in_array($r['jurisdiction'],scca_structure_read($id)['areas']??[],true);
            }
            if ($group==='item') $same=$same && $pid && (int)(scca_structure_read($id)['meeting']??0)===$pid;
            if ($group==='meeting') {
                $saved=scca_structure_read($id);
                $same=$same && (int)($saved['body']??0)===$pid && scca_info($id,'date')===$r['date']
                    && scca_info($id,'time')===($r['start_time']??'') && !in_array($saved['status']??'',['changed','cancelled','held'],true);
            }
            $row['state']=$same?'existing':'conflict';
        }
    }
    unset($row);
    return $rows;
}

function scca_mtw_snapshot($id) {
    $p=get_post($id,ARRAY_A);
    if (!$p) return '';
    $meta=get_post_meta($id);
    unset($meta['_edit_lock'],$meta['_edit_last']);
    ksort($meta);
    $terms=wp_get_object_terms($id,get_object_taxonomies($p['post_type']),['fields'=>'ids']);
    if (is_wp_error($terms)) return '';
    sort($terms);
    return hash('sha256',serialize([$p['post_type'],$p['post_author'],$p['post_title'],$p['post_content'],
        $p['post_excerpt'],$p['post_status'],$p['post_password'],$p['post_parent'],$p['post_name'],$p['post_modified_gmt'],$meta,$terms]));
}

function scca_mtw_values($row,$parent,$items,$edit,$j) {
    $r=$row['r'];
    $title=$row['title'];
    $fields=$meta=[];
    $content='';
    switch ($row['group']) {
        case 'body':
            $fields=['areas'=>[$r['jurisdiction']]];
            break;
        case 'meeting':
            $fields=['body'=>$parent,'source_key'=>$r['source_key']??'',
                'status'=>($r['meeting_status']??'')==='cancelled'?'cancelled':'pending'];
            $meta=['date'=>$r['date'],'time'=>$r['start_time']??'','place'=>$r['location']??'',
                'source'=>$r['official_agenda_url']??'','paused'=>'1'];
            break;
        case 'item':
            $fields=['meeting'=>$parent,'number'=>$r['number'],'source_key'=>$r['source_key']??'',
                'source'=>$r['official_item_url']??$r['staff_report_url']??'','locator'=>$r['locator']??'',
                'stage'=>$r['decision_stage']??'','summary'=>$edit['summary']??$r['issue_summary'],
                'why'=>$edit['why']??$r['why_it_matters'],'points'=>$edit['points']??$r['talking_points']??''];
            foreach (['issues','actions'] as $field) {
                if (!empty($edit[$field])) $fields[$field]=[$edit[$field]];
            }
            break;
        case 'edition':
            $fields=['week'=>$r['week_start'],'items'=>$items,'coverage'=>$j['coverage_status']??'unknown'];
            break;
        case 'event':
            $content=str_replace(['[',']'],['&#91;','&#93;'],sanitize_textarea_field($edit['description']??$r['description']));
            $meta=['date'=>substr($r['start_local'],0,10),'time'=>substr($r['start_local'],11),
                'place'=>implode(', ',array_filter($r['location']??[])),'paused'=>'1'];
            if (!empty($r['end_local'])) $meta['end']=substr($r['end_local'],0,10);
            break;
    }
    $title=sanitize_text_field($edit['title']??$title);
    scca_mtw_require($title!=='','Enter a title for each selected record.');
    if ($fields) $fields=scca_structure_validate('scca_'.$row['group'],$fields);
    scca_mtw_require(!is_wp_error($fields),'Check the linked records for '.$title.'.');
    if ($row['group']==='item') scca_mtw_require(!empty($fields['summary']) && !empty($fields['why']),'Summary and Why it matters are required.');
    $result=['_scca_mtw_source'=>$r,'_scca_mtw_digest'=>scca_mtw_digest($row)];
    foreach ($fields as $name=>$value) $result['_scca_org_'.$name]=$value;
    foreach ($meta as $name=>$value) $result['_scca_'.$name]=sanitize_text_field($value);
    if ($row['group']==='edition') $result['_scca_mtw_coverage']=$j['coverage']??[];
    if (!empty($edit['priority'])) $result['_scca_mtw_priority']='review';
    return ['post_title'=>$title,'post_content'=>$content,'post_type'=>'scca_'.$row['group'],
        'post_status'=>'draft','meta_input'=>$result];
}

function scca_mtw_lock($fn) {
    scca_mtw_require(current_user_can('edit_others_posts'),'Editor access required.');
    $now=time();
    $got=add_option('scca_mtw_busy',$now,'',false);
    if (!$got) {
        $started=(int)get_option('scca_mtw_busy',0);
        if ($started && ($now-$started)>300) {
            delete_option('scca_mtw_busy');
            $got=add_option('scca_mtw_busy',$now,'',false);
        }
    }
    scca_mtw_require($got,'A companion operation is in progress. Retry after it finishes.');
    try { return $fn(); } finally { delete_option('scca_mtw_busy'); }
}

function scca_mtw_save_batch($batch,$log) {
    update_post_meta($batch,'_scca_log',wp_slash($log));
    scca_mtw_require(get_post_meta($batch,'_scca_log',true)===$log,'Unable to save the import journal.');
}

function scca_mtw_apply($j,$selected,$changes,$expected) {
    return scca_mtw_lock(function() use ($j,$selected,$changes,$expected){
        $rows=scca_mtw_plan($j);
        scca_mtw_require(hash_equals($expected,wp_hash(serialize($rows))),'The match list changed. Upload again to review.');
        $work=$used=$skipped=[];
        foreach ($rows as $key=>$row) {
            if (!isset($selected[$key]) || $row['state']!=='new' || $row['group']==='body') continue;
            if ($row['parent'] && $rows[$row['parent']]['state']==='new') {
                if ($row['group']==='item' && !isset($selected[$row['parent']])) {
                    $skipped[$key]='Parent meeting not selected';
                    continue;
                }
                $work[$row['parent']]=true;
            }
            $work[$key]=true;
        }
        scca_mtw_require($work,'No new records selected. Existing records have been preserved.');
        // Validate all user edits before creating the first draft. Relational fields are
        // checked again as their parent IDs become available.
        foreach ($work as $key=>$flag) {
            $edit=$changes[$key]??[];
            scca_mtw_require(is_array($edit),'Invalid edit.');
            foreach ($edit as $v) scca_mtw_require(is_string($v) && strlen($v)<=24000,'Invalid field.');
            foreach (['title','summary','why','description'] as $name) {
                if (isset($edit[$name])) scca_mtw_require(trim(sanitize_text_field($edit[$name]))!=='','A selected record has an empty '.$name.'.');
            }
            foreach (['issues'=>'scca_issue','actions'=>'scca_action'] as $name=>$type) {
                if (!empty($edit[$name])) scca_mtw_require(scca_reference_ok($edit[$name],[$type]),'Check the selected issue or action.');
            }
            $tags=array_filter(array_map('trim',explode(',',$edit['tags']??'')),'strlen');
            scca_mtw_require(count($tags)<=25,'Limit each item to 25 tags.');
            foreach ($tags as $slug) scca_mtw_require(preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/D',$slug) && strlen($slug)<=64,'Use lowercase hyphenated tag slugs.');
        }
        $batch=wp_insert_post(['post_type'=>'scca_mtw_batch','post_status'=>'private',
            'post_title'=>$j['scope'].' · '.($j['edition']['key']??$j['events'][0]['title'])],true);
        scca_mtw_require(!is_wp_error($batch) && $batch,'Could not start import journal.');
        $log=['state'=>'working','created'=>[],'skipped'=>$skipped,'counts'=>$j['counts'],'revision'=>$j['edition']['revision']??null,
            'notes'=>$j['review']['notes']??[],'matches'=>array_count_values(array_column($rows,'state'))];
        scca_mtw_save_batch($batch,$log);
        $items=[];
        try {
            foreach ($rows as $key=>$row) {
                if (!empty($row['id']) && $row['state']==='existing') {
                    $used[$key]=$row['id'];
                    if ($row['group']==='item' && isset($selected[$key])) $items[]=$row['id'];
                }
                if (empty($work[$key])) continue;
                $edit=$changes[$key]??[];
                $post=scca_mtw_values($row,$used[$row['parent']]??0,$items,$edit,$j);
                $post['meta_input']['_scca_mtw_key']=$key;
                $post['meta_input']['_scca_mtw_batch']=$batch;
                $id=wp_insert_post(wp_slash($post),true);
                scca_mtw_require(!is_wp_error($id) && $id,'Could not create the next draft.');
                $used[$key]=$id;
                $log['created'][$id]=scca_mtw_snapshot($id);
                scca_mtw_save_batch($batch,$log);
                scca_mtw_require(get_post_status($id)==='draft' && get_post_meta($id,'_scca_mtw_key',true)===$key,'Draft creation failed.');
                if ($row['group']==='item') {
                    $items[]=$id;
                    $tags=array_filter(array_map('trim',explode(',',$edit['tags']??implode(',',$row['r']['issue_tags']))),'strlen');
                    update_post_meta($id,'_scca_mtw_tags',array_values(array_unique($tags)));
                    $log['created'][$id]=scca_mtw_snapshot($id);
                    scca_mtw_save_batch($batch,$log);
                    if (!empty($edit['approve']) && $tags) {
                        scca_mtw_require(current_user_can(get_taxonomy('scca_issue_tag')->cap->assign_terms),'Cannot assign tags.');
                        $ids=[];
                        foreach (array_unique($tags) as $slug) {
                            $term=get_term_by('slug',$slug,'scca_issue_tag');
                            if (!$term) {
                                $new=wp_insert_term(scca_activity_topics()[$slug]??ucwords(str_replace('-',' ',$slug)),'scca_issue_tag',['slug'=>$slug]);
                                scca_mtw_require(!is_wp_error($new),'Could not create the reviewed tag.');
                                $ids[]=$new['term_id'];
                            } else $ids[]=$term->term_id;
                        }
                        scca_mtw_require(!is_wp_error(wp_set_object_terms($id,array_map('intval',$ids),'scca_issue_tag')),'Could not assign tags.');
                    }
                    $log['created'][$id]=scca_mtw_snapshot($id);
                    scca_mtw_save_batch($batch,$log);
                }
            }
            $log['state']='complete';
            scca_mtw_save_batch($batch,$log);
        } catch (Throwable $e) {
            $log['state']='incomplete';
            scca_mtw_save_batch($batch,$log);
            throw new RuntimeException('Batch #'.$batch.' stopped. Check history for partial drafts and rollback. '.$e->getMessage());
        }
        return $batch;
    });
}

// Never remove edited, published or reused records. Check every affected draft before touching any.
function scca_mtw_undo($batch) {
    return scca_mtw_lock(function() use ($batch){
        scca_mtw_require(EMPTY_TRASH_DAYS && get_post_type($batch)==='scca_mtw_batch','Rollback requires WordPress Trash and a valid batch.');
        $log=get_post_meta($batch,'_scca_log',true);
        scca_mtw_require(!empty($log['created']) && $log['state']!=='rolled back','No drafts to roll back.');
        $mine=$log['created'];
        foreach ($mine as $id=>$digest) {
            scca_mtw_require(current_user_can('delete_post',$id) && get_post_status($id)==='draft'
                && (int)get_post_meta($id,'_scca_mtw_batch',true)===$batch && $digest && $digest===scca_mtw_snapshot($id),
                'Rollback stopped. Record #'.$id.' changed, was published or is unavailable.');
        }
        foreach (scca_mtw_records() as $p) {
            if (isset($mine[$p->ID])) continue;
            $data=scca_structure_read($p->ID);
            $links=[];
            foreach (scca_structure()[$p->post_type]??[] as $name=>$field) {
                if (in_array($field[1],['ref','refs'],true)) $links=array_merge($links,(array)($data[$name]??[]));
            }
            foreach (['issue','action','partner','requires_meeting'] as $field) $links[]=scca_info($p->ID,$field);
            scca_mtw_require(!array_intersect(array_keys($mine),$links),'Rollback stopped. Record #'.$p->ID.' references this batch.');
        }
        foreach (array_reverse(array_keys($mine)) as $id) {
            scca_mtw_require(wp_trash_post($id) && get_post_status($id)==='trash','Trash failed at #'.$id.'. Check history before continuing.');
            unset($log['created'][$id]);
            $log['trashed'][]=$id;
            $log['state']=$log['created']?'partially rolled back':'rolled back';
            scca_mtw_save_batch($batch,$log);
        }
    });
}
