<?php
defined('ABSPATH') || exit;

function scca_import_panel(){
    $state=get_option('scca_job',[]);
    $urls=[home_url('/'),site_url('/'),wp_upload_dir(null,false)['baseurl']];
    $hosts=array_map(function($url){return wp_parse_url($url,PHP_URL_HOST);},$urls);
    $uploads=wp_upload_dir();
    $ready=empty($uploads['error']) && wp_is_writable($uploads['path']);
    $count=wp_count_posts('post')->publish;
    ?>
    <section id="scca-import">
    <h2>Hybrid staging setup · 0.4.0-alpha.1</h2>
    <p>Public site <strong><?php echo esc_html($urls[0]); ?></strong> · WordPress <?php echo esc_html($urls[1]); ?><br>
    Media <?php echo esc_html($urls[2]); ?> · <?php echo $ready?'Writable':'Check upload permissions'; ?></p>
    <?php if(count(array_unique($hosts))>1 || in_array('scconservationaction.org',$hosts,true)): ?>
    <p class="notice notice-warning inline">Check the destination domain before importing. Use Updraft migration tools to fix old database URLs first.</p>
    <?php endif; ?>
    <p>Published now: <?php echo (int)wp_count_posts('page')->publish; ?> pages, <?php echo (int)$count; ?> posts, <?php echo (int)wp_count_posts('scca_meeting')->publish; ?> meetings.</p>
    <p>After an Updraft restore, review existing pages before adding starter content. You can select them directly in Homepage below. This tool does not migrate backups or rewrite the database.</p>
    <p>Test sites only. Publishes up to 14 records and 16 images. Public Lorem ipsum stays off by default until enabled in Homepage settings. Save homepage changes first. Keep this tab open while running. Repeat checks preserve existing content.</p>
    <button class="button button-primary" id="scca-start" type="button">Start / recheck import</button>
    <button class="button" id="scca-resume" type="button">Resume</button>
    <button class="button" id="scca-pause" type="button" disabled>Pause</button>
    <p><progress id="scca-progress" max="30" value="0" style="width:100%"></progress></p>
    <p role="status" id="scca-status" aria-live="polite">Ready</p>
    <p id="scca-fail" role="alert" style="color:#972811;white-space:pre-line"></p>
    <details><summary>Item report</summary><ol id="scca-log"></ol></details>
    <noscript>Enable JavaScript to run the importer.</noscript>
    </section>
    <?php
    wp_enqueue_script('scca-import',plugins_url('import.js',__FILE__),[],'0.4.0-alpha.1',true);
    wp_localize_script('scca-import','sccaImport',['nonce'=>wp_create_nonce('scca_import'),'state'=>$state]);
}
function scca_import_image($key,$data){
    $media=get_option('scca_starter_media',[]);
    $id=(int)($media[$key]??0);
    if($id && get_post_type($id)==='attachment' && get_post_status($id)!=='trash' && is_file((string)get_attached_file($id))) return 'Reused image #'.$id;
    $bits=base64_decode($data,true);
    if(!$bits || substr($bits,0,3)!=="\xff\xd8\xff")throw new Exception('Invalid starter image. Reinstall the plugin ZIP.');
    $file=wp_upload_bits('scca-'.sanitize_key($key).'.jpg',null,$bits);
    if($file['error'])throw new Exception($file['error']);
    $id=wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>'SCCA '.sanitize_text_field($key),'post_status'=>'inherit'],$file['file'],0,true);
    if(is_wp_error($id))throw new Exception($id->get_error_message());
    if(!$id)throw new Exception('WordPress did not create the media item.');
    $media[$key]=$id;
    update_option('scca_starter_media',$media,false);
    require_once ABSPATH.'wp-admin/includes/image.php';
    wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$file['file']));
    return 'Added image #'.$id;
}
function scca_import_entry($key,$entry){
    $type=$entry['type']??'page';
    $ids=get_option('scca_starter_ids',[]);
    $media=get_option('scca_starter_media',[]);
    $c=scca_config();
    $found=!empty($ids[$key])?get_post($ids[$key]):null;
    if($found && $found->post_type!==$type)$found=null;
    if(!$found)$found=get_page_by_path($entry['slug'],OBJECT,[$type]);
    if(!$found && in_array($type,['post','page'],true)){
        $hits=get_posts(['post_type'=>$type,'title'=>$entry['title'],'post_status'=>'any','numberposts'=>1]);
        $found=$hits[0]??null;
    }
    if($found){
        if($found->post_status!=='publish' || $found->post_password)throw new Exception('Existing #'.$found->ID.' is not public. Review its status. No changes made.');
        $id=$found->ID;
        $result='Kept existing';
    }else{
        $body=$entry['body'];
        preg_match_all('/\{\{([a-z0-9]+)\}\}/i',$body,$matches);
        $required=$matches[1];
        if(isset($entry['image']))$required[]=$entry['image'];
        foreach($required as $name){
            $attached=$media[$name]??0;
            if(!$attached || !is_file((string)get_attached_file($attached)) || !wp_get_attachment_url($attached))
                throw new Exception('Missing image '.$name.'. Fix the media error and recheck.');
            $body=str_replace('{{'.$name.'}}',esc_url(wp_get_attachment_url($attached)),$body);
        }
        $meta=[];
        foreach(($entry['fields']??[]) as $field=>$value)$meta['_scca_'.sanitize_key($field)]=sanitize_text_field($value);
        if(isset($entry['image']))$meta['_thumbnail_id']=$media[$entry['image']];
        $id=wp_insert_post(wp_slash(['post_type'=>$type,'post_status'=>'publish','post_date'=>$entry['date']??current_time('mysql'),
            'post_name'=>$entry['slug'],'post_title'=>sanitize_text_field($entry['title']),
            'post_excerpt'=>sanitize_text_field($entry['excerpt']??''),'post_content'=>wp_kses_post($body),'meta_input'=>$meta]),true);
        if(is_wp_error($id))throw new Exception($id->get_error_message());
        if(!$id || get_post_status($id)!=='publish')throw new Exception('Publication failed. Check the record status.');
        $ids[$key]=$id;
        update_option('scca_starter_ids',$ids,false);
        $result='Published';
    }
    if(empty($c['starter_ready'])){
        if($key==='lead' && !$c['lead'])$c['lead']=$id;
        if(!empty($entry['slot']) && empty($c['slots'][$key]))$c['slots'][$key]=$id;
        update_option('scca_config',$c);
    }
    return $result.' #'.$id;
}
function scca_import_step($mode,$run,$cursor){
    if (!scca_desk_demo_allowed()) throw new RuntimeException('Starter content is unavailable on this site.');
    $state=get_option('scca_job',[]);
    $pack=is_readable(__DIR__.'/starter.json')?json_decode(file_get_contents(__DIR__.'/starter.json'),true):null;
    if(count((array)($pack['images']??[]))!==16 || count((array)($pack['entries']??[]))!==14)
        throw new Exception('Starter data missing or incomplete. Replace Site Core with the full ZIP.');
    $keys=array_merge(array_keys($pack['images']),array_keys($pack['entries']));
    if($mode==='start'){
        $state=['run'=>wp_generate_uuid4(),'total'=>count($keys),'log'=>[],'errors'=>[],'next'=>$keys[0]];
    }else{
        if(empty($state['run']) || $run!==$state['run'] || count($state['log'])!==$cursor)
            throw new Exception('Progress changed in another tab. Reload the Command Center.');
        if($cursor>=count($keys))return $state;
        $key=$keys[$cursor];
        try{
            $result=isset($pack['images'][$key])?scca_import_image($key,$pack['images'][$key]):scca_import_entry($key,$pack['entries'][$key]);
            $state['log'][]=$key.' — '.$result;
        }catch(Throwable $e){
            $msg=$key.' — '.sanitize_text_field(wp_strip_all_tags($e->getMessage()));
            $state['errors'][]=$msg;
            $state['log'][]='Failed: '.$msg;
        }
        $state['next']=$keys[$cursor+1]??'';
        if(!$state['next']){
            $c=scca_config();
            if(empty($c['starter_ready']) && !$state['errors']){
                $c['starter_ready']=true;
                update_option('scca_config',$c);
            }
        }
    }
    if(!update_option('scca_job',$state,false))throw new Exception('Could not save progress. Check database access.');
    return $state;
}
add_action('wp_ajax_scca_import',function(){
    if (!scca_desk_demo_allowed()) wp_send_json_error('Starter content is unavailable on this site.',403);
    check_ajax_referer('scca_import','nonce');
    foreach(['manage_options','publish_pages','publish_posts','upload_files'] as $cap)
        if(!current_user_can($cap))wp_send_json_error('Administrator with publishing and upload access required.',403);
    $lock=(int)get_option('scca_import_lock',0);
    if($lock && $lock<time()-180)delete_option('scca_import_lock');
    if(!add_option('scca_import_lock',time(),'','no'))wp_send_json_error('Another import request is active. Wait up to three minutes and reload.',409);
    try{
        $state=scca_import_step(sanitize_key($_POST['mode']??''),sanitize_text_field(wp_unslash($_POST['run']??'')),(int)($_POST['cursor']??-1));
    }catch(Throwable $e){$error=$e->getMessage();}
    finally{delete_option('scca_import_lock');}
    if(isset($error))wp_send_json_error($error);
    wp_send_json_success($state);
});
