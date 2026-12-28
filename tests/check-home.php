<?php
// Standalone smoke test. Stop at the first render call after selection.
function wp_list_pluck($rows,$field){return array_column($rows,$field);}
function scca_slots(){}
function get_header(){}
function get_page_by_path($slug){return null;}
function scca_config(){global $config; return $config;}
function scca_clock(){return new DateTimeImmutable('2026-12-27',new DateTimeZone('America/Los_Angeles'));}
function scca_eligible($id){return $id===42;}
function get_post($id){return (object)['ID'=>$id];}
function scca_records($type){global $issues; return $type==='scca_issue'?$issues:[];}
function get_option($key){return 3988;}
function get_posts($args){
    return [(object)['ID'=>4799,'post_name'=>'blue-green-eggs-ham-2026','post_title'=>'Blue Green Eggs & Ham 2026']];
}
function sca_slot($key,$fallback=''){return null;}
function sca_preview_content(){return false;}
class SelectionComplete extends Exception {}
function current_user_can($cap){throw new SelectionComplete();}
foreach([[0,'',[],0],[42,'2026-12-26',[],0],[42,'2026-12-27',[get_post(99)],42],[0,'',[get_post(99)],99]] as $case){
    list($id,$end,$issues,$expected)=$case;
    $config=['lead'=>$id,'from'=>'','until'=>$end];
    ob_start();
    try {
        require __DIR__.'/../theme/scca-action/front-page.php';
        throw new RuntimeException('Missing render boundary');
    } catch(SelectionComplete $done){
        if(($lead->ID??0)!==$expected || ($news[0]->ID??0)!==4799){
            throw new RuntimeException('Unexpected lead or missing dated article');
        }
    } finally {ob_end_clean();}
}
echo "Homepage selection passed\n";
