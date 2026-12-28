<?php
defined('ABSPATH') || exit;
function scca_when($id) {
    $date=scca_info($id,'date');
    if(!scca_valid_date($date)) return '';
    $time=scca_info($id,'time');
    if (($time==='00:00' && !scca_info($id,'midnight_verified')) || !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D',$time)) $time='';
    $tz=new DateTimeZone('America/Los_Angeles');
    $dt=new DateTimeImmutable($date.' '.($time?:'12:00'),$tz);
    return wp_date('D, M j, Y',$dt->getTimestamp(),$tz).' · '.($time?wp_date('g:i a',$dt->getTimestamp(),$tz).' PT':'Time to be confirmed');
}
function scca_destination($id,$scope=null){
    if ($scope===null && (isset($_GET['scca_place']) || isset($_GET['scca_topic']))) $scope=scca_scope(scca_selection_input());
    if ($scope && $scope['filtered'] && !isset($scope['by_type'][get_post_type($id)][$id])
        && !(get_post_type($id)==='scca_meeting' && !$scope['topic'] && isset($scope['groups'][$id]))) return [];
    // A meeting-wide link cannot be assumed to apply to a particular agenda item.
    if ($scope && $scope['topic'] && get_post_type($id)==='scca_meeting') return [];
    if(in_array(get_post_type($id),["page","post"],true) && scca_eligible($id) && scca_link(scca_info($id,"url")))return [scca_info($id,"url"),scca_info($id,"label")?:"Read more"];
    if(!scca_open($id) || scca_info($id,'sample') || strpos(scca_info($id,'org_source_key'),'scca-demo:')===0)return [];
    if(scca_link(scca_info($id,'url')))return [scca_info($id,'url'),scca_info($id,'label')?:'Visit official page'];
    $action=(int)scca_info($id,'action');
    if ($scope && $scope['filtered'] && !isset($scope['by_type']['scca_action'][$action])) return [];
    if($action && get_post_type($action)==='scca_action' && scca_open($action))return [$scope?scca_public_link($action,$scope):get_permalink($action),get_the_title($action)];
    return [];
}
add_filter('the_title',function($title,$id){
    return $id && !is_admin() && get_post_meta($id,'_scca_sample',true) ? '[Demo] '.$title : $title;
},10,2);
add_filter('the_content',function($body){
    if(!is_singular(array_keys(scca_types())) || !in_the_loop() || !is_main_query() || post_password_required())return $body;
    $id=get_the_ID();$open=scca_open($id);
    ob_start();
    if(get_post_type($id)==='scca_meeting'){ob_end_clean();return scca_meeting_page($id,$body);}
    $scope=scca_scope(scca_selection_input());
    if ($scope['label']) echo '<a class="scope-return" href="'.esc_url(scca_activity_url($scope['place'],$scope['topic'])).'">← Back to '.esc_html($scope['label']).'</a>';
    if(scca_info($id,'sample')) echo '<p><strong>Fictional staging example. No live participation.</strong></p>';
    if(!$open)echo '<p class="scca-status"><strong>'.esc_html(get_post_type($id)==='scca_event'?'Past or inactive event · registration closed':'Inactive listing · participation links closed').'</strong></p>';
    foreach(['date'=>'When','place'=>'Where','item'=>'Agenda item'] as $field=>$label){
        $text=$field==='date'?scca_when($id):scca_info($id,$field);
        if($text)printf('<p><strong>%s</strong> %s</p>',$label,esc_html($text));
    }
    if($v=scca_info($id,'source')) echo '<p><a href="'.esc_url($v).'">Official agenda</a></p>';
    if($v=scca_info($id,'why'))echo '<h2>Why it matters</h2>'.wpautop(esc_html($v));
    if($v=scca_info($id,'end'))echo '<p>'.($open?'Active through ':'Listed end date ').esc_html($v).' (Pacific)</p>';
    if($cta=scca_destination($id)) printf('<p><a class="scca-button" href="%s">%s</a></p>',esc_url($cta[0]),esc_html($cta[1]));
    $before=ob_get_clean();
    $related=[];
    foreach(['issue','partner','action'] as $key){
        if ($key==='partner' && in_array(get_post_type($id),['scca_action','scca_issue'],true) && !scca_info($id,'public_partners')) continue;
        $other=(int)scca_info($id,$key);
        if($other && scca_open($other) && ($key!=='action'||($open && scca_info($id,'url'))))$related[$other]=get_the_title($other);
    }
    if(in_array(get_post_type($id),['scca_issue','scca_partner'],true)){
        $key=get_post_type($id)==='scca_issue'?'issue':'partner';
        $plural=$key==='issue'?'_scca_org_issues':'_scca_org_partners';
        $candidates=get_posts(['post_type'=>array_keys(scca_types()),'posts_per_page'=>-1,'meta_query'=>['relation'=>'OR',
            ['key'=>'_scca_'.$key,'value'=>$id],
            ['key'=>$plural,'compare'=>'EXISTS']]]);
        foreach($candidates as $other){
            $match=(int)scca_info($other->ID,$key)===$id || in_array($id,array_map('absint',(array)get_post_meta($other->ID,$plural,true)),true);
            if($match && ($key!=='partner' || !in_array($other->post_type,['scca_action','scca_issue'],true) || scca_info($other->ID,'public_partners')) && scca_open($other->ID) && (!$cta || $cta[0]!==get_permalink($other))) $related[$other->ID]=get_the_title($other);
        }
    }
    if ($open && scca_info($id,'public_partners')) {
        foreach ((array)get_post_meta($id,'_scca_org_partners',true) as $partner) {
            if ($partner && get_post_type($partner)==='scca_partner' && scca_open($partner) && !scca_info($partner,'sample')) $related[$partner]=get_the_title($partner);
        }
    }
    $after='';
    if (!$open || scca_info($id,'sample')) $body=wpautop(function_exists('scca_closed_projection') && scca_closed_projection(get_post($id))?$body:esc_html(wp_strip_all_tags($body)));
    foreach ($related as $other=>$unused) {
        if ((!$open && get_post_type($other)==='scca_action') ||
            ($scope['filtered'] && !isset($scope['by_type'][get_post_type($other)][$other]) && !isset($scope['partners'][$other]))) unset($related[$other]);
    }
    if($related){
        $after='<h2>Related work</h2><ul>';
        foreach($related as $other=>$title)$after.='<li><a href="'.esc_url(scca_public_link($other,$scope)).'">'.esc_html($title).'</a></li>';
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
