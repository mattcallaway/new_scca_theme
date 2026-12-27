<?php
defined('ABSPATH') || exit;
function scca_when($id) {
    $date=scca_info($id,'date');
    if(!$date) return '';
    $time=scca_info($id,'time');
    $tz=new DateTimeZone('America/Los_Angeles');
    $dt=new DateTimeImmutable($date.' '.($time?:'12:00'),$tz);
    return wp_date('D, M j, Y',$dt->getTimestamp(),$tz).' · '.($time?wp_date('g:i a',$dt->getTimestamp(),$tz).' PT':'Time to be confirmed');
}
function scca_destination($id){
    if(in_array(get_post_type($id),["page","post"],true) && scca_eligible($id) && scca_info($id,"url"))return [scca_info($id,"url"),scca_info($id,"label")?:"Read more"];
    if(!scca_open($id))return [];
    if(scca_info($id,'url'))return [scca_info($id,'url'),scca_info($id,'label')?:'Visit official page'];
    $action=(int)scca_info($id,'action');
    if($action && scca_open($action))return [get_permalink($action),get_the_title($action)];
    return [];
}
add_filter('the_title',function($title,$id){
    return $id && !is_admin() && get_post_meta($id,'_scca_sample',true) ? '[Demo] '.$title : $title;
},10,2);
add_filter('the_content',function($body){
    if(!is_singular(array_keys(scca_types())) || !in_the_loop() || !is_main_query() || post_password_required())return $body;
    $id=get_the_ID();$open=scca_open($id);
    ob_start();
    if(scca_info($id,'sample')) echo '<p><strong>Fictional staging example. No live participation.</strong></p>';
    if(!$open)echo '<p><strong>Inactive listing · participation links closed.</strong></p>';
    foreach(['date'=>'When','place'=>'Where','item'=>'Agenda item'] as $field=>$label){
        $text=$field==='date'?scca_when($id):scca_info($id,$field);
        if($text)printf('<p><strong>%s</strong> %s</p>',$label,esc_html($text));
    }
    if($v=scca_info($id,'source')) echo '<p><a href="'.esc_url($v).'">Official agenda</a></p>';
    if($v=scca_info($id,'why'))echo '<h2>Why it matters</h2>'.wpautop(esc_html($v));
    if($v=scca_info($id,'end'))echo '<p>Active through '.esc_html($v).' (Pacific)</p>';
    if($cta=scca_destination($id)) printf('<p><a class="scca-button" href="%s">%s</a></p>',esc_url($cta[0]),esc_html($cta[1]));
    $before=ob_get_clean();
    $related=[];
    foreach(['issue','partner','action'] as $key){
        $other=(int)scca_info($id,$key);
        if($other && scca_open($other) && ($key!=='action'||($open && scca_info($id,'url'))))$related[$other]=get_the_title($other);
    }
    if(in_array(get_post_type($id),['scca_issue','scca_partner'],true)){
        $key=get_post_type($id)==='scca_issue'?'issue':'partner';
        foreach(get_posts(['post_type'=>array_keys(scca_types()),'posts_per_page'=>-1,'meta_key'=>'_scca_'.$key,'meta_value'=>$id]) as $other)
            if(scca_open($other->ID) && (!$cta || $cta[0]!==get_permalink($other)))$related[$other->ID]=get_the_title($other);
    }
    $after='';
    if($related){
        $after='<h2>Related work</h2><ul>';
        foreach($related as $other=>$title)$after.='<li><a href="'.esc_url(get_permalink($other)).'">'.esc_html($title).'</a></li>';
        $after.='</ul>';
    }
    return $before.$body.$after;
},20);

// Keep past dates accessible below the current schedule.
add_action('pre_get_posts',function($q){
    if(is_admin() || !$q->is_main_query() || !$q->is_post_type_archive(['scca_event','scca_meeting']))return;
    $past=isset($_GET['scca_past']) && $_GET['scca_past']==='1';
    $q->set('meta_key','_scca_date');
    $q->set('meta_value',scca_clock()->format('Y-m-d'));
    $q->set('meta_compare',$past?'<':'>=');
    $q->set('orderby','meta_value');
    $q->set('order',$past?'DESC':'ASC');
});
