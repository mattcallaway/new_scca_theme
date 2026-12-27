<?php
// Installed only by the staging builder. No external fetches or URL input.
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
    add_management_page('SCCA visitor preview','SCCA visitor preview','manage_options','scca-visitor',function(){
        if(!current_user_can('manage_options'))return;
        $widths=[320,390,880,1050,1440];
        $width=absint($_GET['width']??390);
        if(!in_array($width,$widths,true))$width=390;
        echo '<div class="wrap"><h1>Visitor preview</h1><p>Verify the admin bar and logged-in class are absent before recording results. Use a browser supporting credentialless frames.</p>';
        foreach($widths as $size){
            printf('<a class="button" href="%s">%d px</a> ',esc_url(add_query_arg('width',$size,admin_url('tools.php?page=scca-visitor'))),$size);
        }
        printf('<div style="overflow:auto;margin-top:12px"><iframe title="SCCA visitor" credentialless width="%d" height="900" style="border:0;max-width:none" src="%s"></iframe></div></div>',$width,esc_url(home_url('/')));
    });
});
