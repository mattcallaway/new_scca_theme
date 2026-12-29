<?php
/** Private review of Meetings to Watch companions. Never execute uploaded instructions. */
defined('ABSPATH') || exit;

function scca_mtw_require($ok,$message) {
    if (!$ok) throw new RuntimeException($message);
}

// Only the subset of JSON Schema used in companion.schema.json. Keep objects distinct from lists.
function scca_mtw_check($v,$rule,$path) {
    if (isset($rule['anyOf'])) {
        if ($v===null) return;
        $rule=$rule['anyOf'][0];
    }
    if (array_key_exists('const',$rule)) {
        scca_mtw_require($v===$rule['const'],$path.' has an unsupported value.');
        return;
    }
    if (isset($rule['enum'])) {
        scca_mtw_require(in_array($v,$rule['enum'],true),$path.' must be one of '.implode(', ',$rule['enum']).'.');
        return;
    }
    switch ($rule['type']) {
        case 'object':
            scca_mtw_require(is_object($v),$path.' must be an object.');
            foreach ($rule['required'] as $k) scca_mtw_require(property_exists($v,$k),$path.'.'.$k.' is missing.');
            foreach ($v as $k=>$value) {
                scca_mtw_require(isset($rule['properties'][$k]),$path.' contains an unknown field: '.substr($k,0,80));
                scca_mtw_check($value,$rule['properties'][$k],$path.'.'.$k);
            }
            break;
        case 'array':
            scca_mtw_require(is_array($v) && count($v)<=$rule['maxItems'],$path.' must be a list of at most '.$rule['maxItems'].' entries.');
            foreach ($v as $i=>$value) scca_mtw_check($value,$rule['items'],$path.'['.$i.']');
            break;
        case 'integer':
            scca_mtw_require(is_int($v) && $v>=$rule['minimum'] && $v<=($rule['maximum']??PHP_INT_MAX),$path.' must be a valid integer.');
            break;
        case 'string':
            scca_mtw_require(is_string($v) && trim($v)!=='' && !preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]|<\/?[a-z][^>]*>/i',$v)
                && preg_match_all('/./us',$v)<=$rule['maxLength'],$path.' must be plain text (up to '.$rule['maxLength'].' characters).');
            if (isset($rule['pattern'])) scca_mtw_require(preg_match('~'.$rule['pattern'].'~D',$v),$path.' has an invalid format.');
            if (substr($path,-3)==='url') {
                // Some historical S3 bucket labels contain underscores. Preserve as inert evidence only.
                $host=wp_parse_url($v,PHP_URL_HOST);
                $archive=substr($path,-16)==='.source_link.url' && preg_match('/^[a-z0-9_]+\.s3\.amazonaws\.com$/D',(string)$host);
                scca_mtw_require(($archive || filter_var($v,FILTER_VALIDATE_URL)) && scca_link($v) && wp_parse_url($v,PHP_URL_USER)===null,$path.' needs a valid HTTPS URL without credentials.');
            }
            break;
        default: throw new RuntimeException('Unsupported schema rule.');
    }
}

function scca_mtw_parse($raw) {
    scca_mtw_require(is_string($raw) && strlen($raw)<=1048576,'Use a JSON file of at most 1 MiB.');
    if (substr($raw,0,3)==="\xEF\xBB\xBF") $raw=substr($raw,3);
    $obj=json_decode($raw,false,24);
    scca_mtw_require(json_last_error()===JSON_ERROR_NONE,'Cannot read JSON. '.json_last_error_msg());
    $schema=json_decode(file_get_contents(__DIR__.'/companion.schema.json'),true);
    scca_mtw_require(!empty($schema['properties']),'Reinstall the plugin with its schema.');
    scca_mtw_check($obj,$schema,'file');
    $j=json_decode($raw,true,24);
    $ed=$j['edition'];
    $scope=$j['scope'];
    foreach (['week_start','week_end','source_range_start','source_range_end'] as $k) {
        if (isset($ed[$k])) scca_mtw_require(scca_valid_date($ed[$k]),'Invalid edition '.$k);
    }
    $fragment=$scope==='event_fragment';
    if ($fragment) {
        scca_mtw_require(!$j['meetings'] && !$j['agenda_items'] && !empty($j['events']),'Event fragments can contain only events.');
    } else {
        scca_mtw_require($ed['key']!==null && $ed['week_start'] && $ed['week_end'],'Supply an edition key and Pacific Monday–Sunday dates.');
        $start=new DateTimeImmutable($ed['week_start'],new DateTimeZone('America/Los_Angeles'));
        scca_mtw_require($start->format('N')==='1' && $start->modify('+6 days')->format('Y-m-d')===$ed['week_end'],'Edition must run from Monday through Sunday.');
        if ($scope==='correction') scca_mtw_require(!empty($ed['revision']),'Provide a revision number for corrections.');
    }
    $refs=[];
    foreach (['meetings','agenda_items','events'] as $group) {
        scca_mtw_require(count($j[$group])===$j['counts'][$group],'Count mismatch for '.$group.'.');
        foreach ($j[$group] as $r) {
            scca_mtw_require(!isset($refs[$r['ref']]),'Repeated reference '.$r['ref']);
            $refs[$r['ref']]=$group;
        }
    }
    scca_mtw_require($refs,'There are no records to review.');
    $zones=new DateTimeZone('America/Los_Angeles');
    foreach ($j['meetings'] as $m) {
        $date=$m['date'];
        scca_mtw_require(scca_valid_date($date) && $date>=$ed['week_start'] && $date<=$ed['week_end'],'Check meeting date for '.$m['ref'].'.');
        if ($m['start_time']) {
            $v=$date.'T'.$m['start_time'];
            scca_mtw_require((new DateTimeImmutable($v,$zones))->format('Y-m-d\TH:i')===$v,'Invalid local time for '.$m['ref']);
        }
        $by_ref[$m['ref']]=$m;
    }
    foreach ($j['coverage']??[] as $c) {
        if (isset($c['meeting_ref'])) scca_mtw_require(($by_ref[$c['meeting_ref']]['jurisdiction']??null)===$c['jurisdiction'],'Coverage does not match its meeting.');
    }
    foreach ($j['agenda_items'] as $i) {
        scca_mtw_require(isset($by_ref[$i['meeting_ref']]),'Unknown meeting for '.$i['ref']);
        $nums=$i['numbers']??[$i['number']];
        scca_mtw_require($nums,'Supply at least one item number.');
        foreach (array_unique(array_merge($nums,[$i['number']])) as $n) {
            $key=$i['meeting_ref'].'|'.strtolower(trim($n));
            scca_mtw_require(!isset($numbers[$key]),'Repeated item number '.$n.' at '.$i['meeting_ref']);
            $numbers[$key]=true;
        }
    }
    foreach ($j['events'] as $e) {
        foreach ([$e['start_local'],$e['end_local']??null,$e['rsvp']['deadline']??null] as $v) {
            if ($v!==null) scca_mtw_require(scca_valid_date(substr($v,0,10)) && (new DateTimeImmutable($v,$zones))->format('Y-m-d\TH:i')===$v,'Check event time for '.$e['ref']);
        }
        scca_mtw_require(!isset($e['end_local']) || $e['end_local']>$e['start_local'],'Event must end after its start.');
    }
    return $j;
}

// Stable identity deliberately excludes file-local references and changeable meeting time.
function scca_mtw_key($type,$parts) {
    return $type.'-'.hash('sha256',wp_json_encode(array_map(function($v){
        return strtolower(trim(preg_replace('/\s+/u',' ',(string)$v)));
    },$parts)));
}

function scca_mtw_rows($j) {
    $rows=[];
    $map=[];
    $add=function($group,$parts,$title,$r,$parent='') use (&$rows) {
        $key=scca_mtw_key($group,$parts);
        if (isset($rows[$key]) && $group==='body') return $key;
        scca_mtw_require(!isset($rows[$key]),'Two '.$group.' records have the same identity. Check session and source keys.');
        $rows[$key]=compact('group','title','r','parent');
        return $key;
    };
    foreach ($j['meetings'] as $m) {
        $b=$add('body',[$m['jurisdiction'],$m['body']],$m['body'],['jurisdiction'=>$m['jurisdiction']]);
        $map[$m['ref']]=$add('meeting',isset($m['source_key'])?[$m['source_key']]:[$b,$m['date'],$m['session_type']??''],
            $m['body'].' · '.$m['date'].' '.($m['session_type']??''),$m,$b);
    }
    foreach ($j['agenda_items'] as $i) {
        $parent=$map[$i['meeting_ref']];
        $add('item',[$parent,$i['source_key']??$i['number']],$i['title'],$i,$parent);
    }
    foreach ($j['events'] as $e) {
        $add('event',isset($e['source_key'])?[$e['source_key']]:[$e['title'],substr($e['start_local'],0,10)],$e['title'],$e);
    }
    if ($j['meetings']) $add('edition',[$j['edition']['week_start']],'Meetings to Watch · '.$j['edition']['week_start'],$j['edition']);
    return $rows;
}

require_once __DIR__.'/companion-store.php';
require_once __DIR__.'/companion-admin.php';
