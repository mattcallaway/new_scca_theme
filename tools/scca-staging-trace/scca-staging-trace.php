<?php
/**
 * Plugin Name: SCCA Staging Trace
 * Description: Temporary administrator-only template diagnostics. Remove after testing.
 * Version: 0.3.0-alpha.1
 * Requires PHP: 7.2.24
 */
defined('ABSPATH') || exit;

add_action('admin_bar_menu', function($bar) {
    if (is_admin() || !current_user_can('manage_options')) return;
    $bar->add_node([
        'id'=>'scca-trace',
        'title'=>'Trace this page',
        'href'=>add_query_arg('scca_trace',wp_create_nonce('scca_trace'))
    ]);
}, 95);

add_action('template_redirect', function() {
    if (!isset($_GET['scca_trace']) || !is_string($_GET['scca_trace'])
        || !current_user_can('manage_options')
        || !wp_verify_nonce(wp_unslash($_GET['scca_trace']), 'scca_trace')) return;

    nocache_headers();
    if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE',true);
    $id = get_queried_object_id();
    $report = [
        'Theme'=>get_stylesheet(),
        'Object ID'=>$id,
        'Assigned template'=>is_singular() ? (get_page_template_slug($id) ?: 'default') : 'archive or other',
        'Primary menu'=>has_nav_menu('primary') ? 'assigned' : 'unassigned',
        'Selected file'=>'unobserved'
    ];
    add_filter('template_include', function($path) use (&$report) {
        $report['Selected file']=basename(dirname($path)).'/'.basename($path);
        return $path;
    }, PHP_INT_MAX);
    add_action('wp_footer', function() use (&$report) {
        foreach (['get_header','get_footer','wp_head','__after_header','__before_main_wrapper',
                  'loop_start','before_content','after_content','loop_end','__before_footer'] as $hook) {
            $report[$hook]=did_action($hook);
        }
        $report['Content filter calls']=did_filter('the_content');
        echo '<details class="scca-trace"><summary>SCCA template trace</summary><dl>';
        foreach ($report as $label=>$value) {
            echo '<dt>'.esc_html($label).'</dt><dd>'.esc_html((string)$value).'</dd>';
        }
        echo '</dl></details>';
    }, PHP_INT_MAX);
}, 0);
