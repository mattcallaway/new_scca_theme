<?php
/** Internal organizing records. Public eligibility stays with the existing five types. */
defined('ABSPATH') || exit;

function scca_jurisdictions() {
    return apply_filters('scca_jurisdictions', [
        'sonoma-county'=>'Sonoma County', 'cloverdale'=>'Cloverdale', 'cotati'=>'Cotati',
        'healdsburg'=>'Healdsburg', 'petaluma'=>'Petaluma', 'rohnert-park'=>'Rohnert Park',
        'santa-rosa'=>'Santa Rosa', 'sebastopol'=>'Sebastopol',
        'city-of-sonoma'=>'City of Sonoma', 'windsor'=>'Windsor'
    ]);
}

function scca_internal_types() {
    return [
        'scca_body'=>[__('Governing bodies','scca-site-core'), __('Governing body','scca-site-core')],
        'scca_item'=>[__('Agenda items','scca-site-core'), __('Agenda item','scca-site-core')],
        'scca_edition'=>[__('Weekly editions','scca-site-core'), __('Weekly edition','scca-site-core')],
        'scca_placement'=>[__('Placements','scca-site-core'), __('Placement','scca-site-core')],
        'scca_outcome'=>[__('Outcomes','scca-site-core'), __('Outcome','scca-site-core')]
    ];
}

// One schema for field controls, validation and protected revision metadata.
// ref and refs contain allowed post types.
function scca_structure() {
    $source = [__('Official source','scca-site-core'),'url'];
    $body = [__('Governing body','scca-site-core'),'ref',['scca_body']];
    $meeting = [__('Meeting','scca-site-core'),'ref',['scca_meeting']];
    $issues = [__('Related issues','scca-site-core'),'refs',['scca_issue']];
    $actions = [__('Related actions','scca-site-core'),'refs',['scca_action']];
    $partners = [__('Coalition partners','scca-site-core'),'refs',['scca_partner']];
    $key = [__('Stable source key (include provider)','scca-site-core'),'text'];
    $areas = [__('Jurisdictions','scca-site-core'),'areas',scca_jurisdictions()];
    return [
        'scca_body'=>['areas'=>$areas,'source'=>$source,'participation'=>[__('Participation instructions','scca-site-core'),'url']],
        'scca_meeting'=>['body'=>$body,'source_key'=>$key,
            'status'=>[__('Schedule status','scca-site-core'),'choice',[
                'pending'=>__('Unconfirmed','scca-site-core'),'scheduled'=>__('Scheduled','scca-site-core'),
                'changed'=>__('Changed','scca-site-core'),'cancelled'=>__('Cancelled','scca-site-core'),
                'held'=>__('Held','scca-site-core')]]],
        'scca_item'=>['meeting'=>$meeting,'number'=>[__('Official item number','scca-site-core'),'text'],
            'source_key'=>$key,'source'=>$source,'locator'=>[__('Page or section','scca-site-core'),'text'],
            'stage'=>[__('Decision stage','scca-site-core'),'text'],
            'summary'=>[__('Issue summary','scca-site-core'),'notes'],
            'why'=>[__('Why it matters','scca-site-core'),'notes'],
            'points'=>[__('Draft talking points','scca-site-core'),'notes'],
            'issues'=>$issues,'actions'=>$actions,'partners'=>$partners],
        'scca_issue'=>['areas'=>$areas,'actions'=>$actions,'partners'=>$partners],
        'scca_action'=>['areas'=>$areas,'issues'=>$issues,'partners'=>$partners],
        'scca_edition'=>['week'=>[__('Monday of edition week (Pacific)','scca-site-core'),'date'],
            'items'=>[__('Selected agenda items','scca-site-core'),'refs',['scca_item']],
            'coverage'=>[__('Coverage and gaps','scca-site-core'),'notes']],
        'scca_placement'=>['target'=>[__('Promoted record','scca-site-core'),'ref',
                ['scca_issue','scca_item','scca_action','scca_partner','scca_event']],
            'areas'=>$areas,'body'=>$body,'meeting'=>$meeting,
            'slot'=>[__('Display area','scca-site-core'),'choice',[
                'home'=>__('Homepage','scca-site-core'),'local'=>__('Local priority','scca-site-core')]],
            'start'=>[__('Starts (Pacific)','scca-site-core'),'date'],
            'end'=>[__('Ends (inclusive)','scca-site-core'),'date'],
            'review'=>[__('Review by','scca-site-core'),'date']],
        'scca_outcome'=>['item'=>[__('Original agenda item','scca-site-core'),'ref',['scca_item']],
            'source'=>$source,'result'=>[__('What happened','scca-site-core'),'notes'],
            'next'=>[__('Next agenda item','scca-site-core'),'ref',['scca_item']]]
    ];
}

function scca_register_structure() {
    foreach (scca_internal_types() as $type=>$labels) {
        register_post_type($type, [
            'labels'=>['name'=>$labels[0],'singular_name'=>$labels[1]],
            'public'=>false,'publicly_queryable'=>false,'exclude_from_search'=>true,
            'show_ui'=>true,'show_in_menu'=>'scca','show_in_rest'=>false,'show_in_nav_menus'=>false,
            'rewrite'=>false,'query_var'=>false,'can_export'=>false,'supports'=>['title','revisions'],
            'map_meta_cap'=>false,'capabilities'=>array_fill_keys([
                'create_posts','edit_post','edit_posts','edit_others_posts','publish_posts',
                'read_post','read_private_posts','delete_post','delete_posts','delete_private_posts',
                'delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'
            ], 'edit_others_posts')
        ]);
    }
    register_taxonomy('scca_issue_tag',['scca_issue','scca_item','scca_action'],[
        'label'=>__('Issue tags','scca-site-core'),'public'=>false,'show_ui'=>true,
        'show_in_rest'=>false,'rewrite'=>false,'query_var'=>false,'show_admin_column'=>true,
        'capabilities'=>array_fill_keys(['manage_terms','edit_terms','delete_terms','assign_terms'],'edit_others_posts')
    ]);
    foreach (scca_structure() as $type=>$fields) {
        foreach ($fields as $name=>$field) {
            $kind=$field[1];
            register_post_meta($type,'_scca_org_'.$name,[
                'single'=>true,'show_in_rest'=>false,'revisions_enabled'=>true,
                'type'=>in_array($kind,['refs','areas'],true)?'array':($kind==='ref'?'integer':'string'),
                'auth_callback'=>function(){ return current_user_can('edit_others_posts'); }
            ]);
        }
    }
}
add_action('init','scca_register_structure',11);

function scca_structure_read($id) {
    $data=[];
    foreach (scca_structure()[get_post_type($id)] ?? [] as $name=>$field) {
        if (metadata_exists('post',$id,'_scca_org_'.$name)) {
            $data[$name]=get_post_meta($id,'_scca_org_'.$name,true);
        }
    }
    return $data;
}

function scca_reference_ok($id,$types) {
    if ((!is_string($id) && !is_int($id)) || !preg_match('/^[1-9][0-9]*$/D',(string)$id) || (string)(int)$id!==(string)$id) return false;
    $post=get_post((int)$id);
    return $post && in_array($post->post_type,$types,true)
        && in_array($post->post_status,['publish','draft','private','pending','future'],true)
        && current_user_can('edit_post',$post->ID);
}

function scca_structure_validate($type,$input) {
    $fields=scca_structure()[$type] ?? [];
    $error=new WP_Error('scca_invalid',__('Check the organizing fields and linked records.','scca-site-core'));
    if (!$fields || !is_array($input) || array_diff_key($input,$fields)) return $error;
    $data=[];
    foreach ($input as $name=>$value) {
        if ($value==='' || $value===[]) continue;
        $field=$fields[$name];
        $kind=$field[1];
        if ($kind==='refs' || $kind==='areas') {
            if (!is_array($value)) return $error;
            $clean=[];
            foreach ($value as $v) {
                if ($kind==='areas') {
                    if (!is_string($v) || !isset($field[2][$v])) return $error;
                    $clean[]=$v;
                } else {
                    if (!scca_reference_ok($v,$field[2])) return $error;
                    $clean[]=(int)$v;
                }
            }
            $data[$name]=array_values(array_unique($clean));
            continue;
        }
        if (!is_string($value) && !is_int($value)) return $error;
        if ($kind==='ref') {
            if (!scca_reference_ok($value,$field[2])) return $error;
            $data[$name]=(int)$value;
            continue;
        }
        $value=(string)$value;
        if ($kind==='date' && (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$value) || !scca_valid_date($value))) return $error;
        if ($kind==='choice' && !isset($field[2][$value])) return $error;
        if ($kind==='url') {
            if (!scca_link($value) || !filter_var($value,FILTER_VALIDATE_URL) || wp_parse_url($value,PHP_URL_USER)!==null) return $error;
            $data[$name]=scca_link($value);
        } else {
            $data[$name]=$kind==='notes'?sanitize_textarea_field($value):sanitize_text_field($value);
        }
    }
    if (isset($data['week']) && (new DateTimeImmutable($data['week']))->format('N')!=='1') {
        return new WP_Error('week',__('Choose a Monday for the edition.','scca-site-core'));
    }
    if (isset($data['week'],$data['items'])) {
        $last=(new DateTimeImmutable($data['week']))->modify('+6 days')->format('Y-m-d');
        foreach ($data['items'] as $item) {
            $meeting=(int)get_post_meta($item,'_scca_org_meeting',true);
            $date=scca_info($meeting,'date');
            if (!scca_reference_ok($meeting,['scca_meeting']) || !scca_valid_date($date) || $date<$data['week'] || $date>$last) {
                return new WP_Error('outside_week',__('Each selection needs a meeting dated within this edition.','scca-site-core'));
            }
        }
    }
    if (isset($data['start'],$data['end']) && $data['start']>$data['end']) return $error;
    if (isset($data['item'],$data['next']) && $data['item']===$data['next']) return $error;
    if ($type==='scca_placement') {
        $target=$data['target'] ?? 0;
        $meeting=$data['meeting'] ?? 0;
        if ($target && get_post_type($target)==='scca_item') {
            $parent=(int)get_post_meta($target,'_scca_org_meeting',true);
            if (!scca_reference_ok($parent,['scca_meeting']) || ($meeting && $parent!==$meeting)) return $error;
            $meeting=$parent;
        }
        $body=$data['body'] ?? 0;
        if ($meeting) {
            $parent=(int)get_post_meta($meeting,'_scca_org_body',true);
            if ($body && $body!==$parent) return $error;
            $body=$parent;
        }
        if ($body && !scca_reference_ok($body,['scca_body'])) return $error;
        if ($body && !empty($data['areas']) && array_diff($data['areas'],(array)get_post_meta($body,'_scca_org_areas',true))) return $error;
    }
    return $data;
}

// Editorial lookup only. Never use working drafts as public selections.
function scca_agenda_items($meeting,$tag='') {
    if (!scca_reference_ok($meeting,['scca_meeting'])) return [];
    $query=['post_type'=>'scca_item','post_status'=>['draft','pending','publish','private','future'],
        'meta_key'=>'_scca_org_meeting','meta_value'=>(int)$meeting,
        'orderby'=>'ID','order'=>'ASC','posts_per_page'=>-1];
    if ($tag!=='') {
        $query['tax_query']=[['taxonomy'=>'scca_issue_tag','field'=>'slug','terms'=>[$tag]]];
    }
    return array_values(array_filter(get_posts($query),function($item){
        return current_user_can('edit_post',$item->ID);
    }));
}
