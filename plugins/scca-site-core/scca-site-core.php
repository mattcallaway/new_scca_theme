<?php
/**
 * Plugin Name: SCCA Site Core
 * Description: Organizing records, manual Meetings to Watch and homepage controls.
 * Version: 0.4.0-alpha.1
 * Requires PHP: 7.2.24
 * Requires at least: 6.6
 * Text Domain: scca-site-core
 */
defined('ABSPATH') || exit;

function scca_types() {
    return [
        'scca_issue'=>__('Issues','scca-site-core'),
        'scca_action'=>__('Take Action','scca-site-core'),
        'scca_meeting'=>__('Meetings','scca-site-core'),
        'scca_event'=>__('Events','scca-site-core'),
        'scca_partner'=>__('Coalitions','scca-site-core')
    ];
}
function scca_register() {
    foreach (scca_types() as $type=>$label) {
        register_post_type($type, [
            'label'=>$label,'public'=>true,'show_in_menu'=>'scca','show_in_rest'=>true,
            'has_archive'=>true,'rewrite'=>['slug'=>'organize/'.substr($type,5),'with_front'=>false],
            'supports'=>['title','editor','excerpt','thumbnail','revisions','author']
        ]);
    }
}
add_action('init','scca_register');
register_activation_hook(__FILE__,function(){ scca_register(); flush_rewrite_rules(false); });
register_deactivation_hook(__FILE__,function(){
    foreach(array_keys(scca_types()) as $type) unregister_post_type($type);
    flush_rewrite_rules(false);
});

function scca_info($id,$key) {
    return (string)get_post_meta($id,'_scca_'.$key,true);
}
function scca_clock() {
    return current_datetime()->setTimezone(new DateTimeZone('America/Los_Angeles'));
}
function scca_valid_date($str) {
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$str);
    return $d && $d->format('Y-m-d')===$str;
}
function scca_open($id) {
    if (!$id || !isset(scca_types()[get_post_type($id)]) || get_post_status($id)!=='publish' ||
        get_post_field('post_password',$id) || scca_info($id,'paused')) return false;
    if (scca_test_only($id)) return false;
    if (get_post_type($id)==='scca_meeting' && !in_array(get_post_meta($id,'_scca_org_status',true),['','scheduled'],true)) return false;
    $today=scca_clock()->format('Y-m-d');
    $date=scca_info($id,'date');
    $end=scca_info($id,'end');
    if (get_post_type($id)==='scca_meeting' && (!scca_valid_date($date) || $date<$today)) return false;
    if (get_post_type($id)==='scca_event') {
        $last=scca_valid_date($end) && $end>=$date?$end:$date;
        if (!scca_valid_date($date) || $last<$today) return false;
    }
    if (get_post_type($id)==='scca_action') {
        if (!scca_valid_date($end) || !scca_link(scca_info($id,'url'))) return false;
        $bound=(int)scca_info($id,'requires_meeting');
        if ($bound && (get_post_type($bound)!=='scca_meeting' || !scca_open($bound)
            || scca_info($bound,'sample') || strpos(scca_info($bound,'org_source_key'),'scca-demo:')===0)) return false;
    }
    return $end==='' || (scca_valid_date($end) && $end >= $today);
}
function scca_records($type,$limit=0) {
    $q=['post_type'=>$type,'post_status'=>'publish','has_password'=>false,'posts_per_page'=>-1,'no_found_rows'=>true];
    if($type==='scca_meeting'){
        $q+=['meta_key'=>'_scca_date','meta_value'=>scca_clock()->format('Y-m-d'),'meta_compare'=>'>=','orderby'=>'meta_value','order'=>'ASC'];
    }
    $rows=array_values(array_filter(get_posts($q),function($r){return scca_open($r->ID);}));
    if(in_array($type,['scca_meeting','scca_event'],true)) usort($rows,function($a,$b){
        $first=scca_info($a->ID,'date').scca_sort_time($a->ID);
        $second=scca_info($b->ID,'date').scca_sort_time($b->ID);
        return strcmp($first,$second);
    });
    return $limit?array_slice($rows,0,$limit):$rows;
}
function scca_week(){
    $end=scca_clock()->modify('sunday this week')->format('Y-m-d');
    return array_filter(scca_records('scca_meeting'),function($r) use ($end){return scca_info($r->ID,'watch') && scca_info($r->ID,'date')<=$end;});
}
function scca_fields($type) {
    $f=[];
    if(in_array($type,['scca_event','scca_meeting'],true)){
        $f=['date'=>['date','Date (Pacific)'],'time'=>['time','Start time · leave blank if unknown'],'place'=>['text','Location or online instructions'],'midnight_verified'=>['checkbox','The agency or host confirms a midnight start']];
    }
    if($type==='scca_meeting') $f+=[
        'watch'=>['checkbox','Show in upcoming decisions until the meeting date'],
        'item'=>['text','Agenda item number and official title'],'source'=>['url','Official agenda URL'],
        'why'=>['textarea','Why it matters · public annotation']
    ];
    if($type==='scca_action') $f['requires_meeting']=['scca_meeting','Only valid for this meeting · optional, closes if the meeting becomes unavailable'];
    if(in_array($type,['scca_action','scca_issue'],true)) $f['public_partners']=['checkbox','Show the linked coalition partners publicly with this work'];
    if($type!=='scca_issue') $f['issue']=['scca_issue','Related issue'];
    if($type!=='scca_action') $f['action']=['scca_action','Related action'];
    if($type!=='scca_partner') $f['partner']=['scca_partner','Partner or cohost'];
    $f+=['url'=>['url','Public HTTPS link or EveryAction form'],'label'=>['text','Link text'],
        'end'=>['date','Last active day (inclusive, Pacific)'],'paused'=>['checkbox','Pause homepage and participation link'],
        'note'=>['textarea','Private staff note · editors only']];
    return $f;
}
function scca_link($v) {
    return strpos($v,'https://')===0 && wp_parse_url($v,PHP_URL_HOST) ? esc_url_raw($v,['https']) : '';
}
function scca_picker($name,$value,$types) {
    echo '<select style="max-width:100%" name="'.esc_attr($name).'"><option value="">—</option>';
    if ($name==='scca_values[requires_meeting]' && $value && (get_post_type($value)!=='scca_meeting' || get_post_status($value)!=='publish' || get_post_field('post_password',$value)))
        printf('<option selected value="%d">Unavailable meeting · action closed</option>',absint($value));
    foreach(get_posts(['post_type'=>$types,'post_status'=>'publish','has_password'=>false,'posts_per_page'=>-1,'orderby'=>'title','order'=>'ASC']) as $r)
        printf('<option value="%d" %s>%s</option>',$r->ID,selected($r->ID,$value,false),esc_html(get_the_title($r).' · '.(scca_types()[$r->post_type]??get_post_type_object($r->post_type)->labels->singular_name).' '.scca_info($r->ID,'date')));
    echo '</select>';
}
add_action('add_meta_boxes',function(){
    if(!current_user_can('edit_others_posts')) return;
    add_meta_box('scca-details','SCCA · Organizing details',function($post){
        wp_nonce_field('scca_record_'.$post->ID,'scca_token');
        $snap=[];
        foreach(scca_fields($post->post_type) as $key=>$unused) $snap[$key]=scca_info($post->ID,$key);
        echo '<input type="hidden" name="scca_details_version" value="'.esc_attr(wp_hash(serialize($snap))).'">';
        foreach(scca_fields($post->post_type) as $key=>[$kind,$title]){
            $name='scca_values['.$key.']';
            $v=scca_info($post->ID,$key);
            echo '<p><label><strong>'.esc_html($title).'</strong><br>';
            if(isset(scca_types()[$kind])) scca_picker($name,$v,$kind);
            elseif($kind==='textarea') printf('<textarea rows="3" class="widefat" name="%s">%s</textarea>',$name,esc_textarea($v));
            else printf('<input type="%s" name="%s" value="%s" %s>',$kind,$name,$kind==='checkbox'?'1':esc_attr($v),$kind==='checkbox'?checked($v,'1',false):'class="widefat"');
            echo '</label></p>';
        }
    },array_keys(scca_types()),'normal','high');
});
add_action('save_post',function($id,$post){
    if(!isset(scca_types()[$post->post_type],$_POST['scca_token'],$_POST['scca_values']) || !is_array($_POST['scca_values']) ||
       wp_is_post_autosave($id) || wp_is_post_revision($id) || !current_user_can('edit_others_posts') || !current_user_can('edit_post',$id) ||
       !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['scca_token'])),'scca_record_'.$id)) return;
    if (isset($_POST['scca_details_version'])) {
        $snap=[];
        foreach(scca_fields($post->post_type) as $key=>$unused) $snap[$key]=scca_info($id,$key);
        if (!is_string($_POST['scca_details_version']) || !hash_equals(wp_hash(serialize($snap)),$_POST['scca_details_version'])) {
            set_transient('scca_org_error_'.get_current_user_id().'_'.$id,__('Another editor changed the organizing details. Reload before retrying.','scca-site-core'),120);
            return;
        }
    }
    $data=wp_unslash($_POST['scca_values']);
    foreach(scca_fields($post->post_type) as $key=>[$kind]){
        $v=isset($data[$key]) && is_string($data[$key])?trim($data[$key]):'';
        switch($kind){
            case 'url': $v=scca_link($v); break;
            case 'date': $v=scca_valid_date($v)?$v:''; break;
            case 'time': $v=preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/D',$v)?$v:''; break;
            case 'checkbox': $v=$v?'1':''; break;
            case 'textarea': $v=sanitize_textarea_field($v); break;
            case 'text': $v=sanitize_text_field($v); break;
            default:
                if ($key==='requires_meeting' && $v && get_post_type(absint($v))!==$kind) continue 2;
                $v=absint($v) && get_post_type(absint($v))===$kind?absint($v):'';
        }
        update_post_meta($id,'_scca_'.$key,wp_slash((string)$v));
    }
},10,2);
require_once __DIR__.'/organizing.php';
require_once __DIR__.'/organizing-admin.php';
require_once __DIR__.'/admin.php';
require_once __DIR__.'/display.php';
require_once __DIR__.'/hybrid.php';
require_once __DIR__.'/companion.php';
require_once __DIR__.'/activity.php';
require_once __DIR__.'/desk-actions.php';
require_once __DIR__.'/desk.php';

require_once __DIR__.'/publication.php';
require_once __DIR__.'/selection.php';
