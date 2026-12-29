<?php
// Disposable local WordPress G5 scale benchmark (100 / 1,000 / 10,000 agenda items).
// Usage:
//   SCCA_DISPOSABLE=yes php tests/check-g5-benchmark.php <wp-load.php> seed <item_count>
//   SCCA_DISPOSABLE=yes php tests/check-g5-benchmark.php <wp-load.php> measure
if (PHP_SAPI !== 'cli' || getenv('SCCA_DISPOSABLE') !== 'yes' || count($argv) < 3) exit(2);

define('WP_ADMIN', true);
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/wp-admin/';
require $argv[1];
if (wp_get_environment_type() !== 'local' || !function_exists('scca_activity_data')) exit(3);
require_once ABSPATH . 'wp-admin/includes/admin.php';
add_filter('pre_wp_mail', '__return_true');

$admin = (int) get_users(['role' => 'administrator', 'fields' => 'ID', 'number' => 1])[0];
wp_set_current_user($admin);

$mode = $argv[2];

if ($mode === 'seed') {
    $n_items = max(10, (int) ($argv[3] ?? 100));
    $n_meetings = max(2, (int) floor($n_items / 5));
    $span_days = $n_items <= 100 ? 30 : ($n_items <= 1000 ? 365 : 1825);
    $today = scca_clock();

    global $wpdb;
    // Clear prior benchmark posts cleanly
    $old = $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('scca_meeting','scca_item','scca_action','scca_body')");
    if ($old) {
        $chunks = array_chunk($old, 500);
        foreach ($chunks as $ch) {
            $in = implode(',', array_map('intval', $ch));
            $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE post_id IN ($in)");
            $wpdb->query("DELETE FROM {$wpdb->term_relationships} WHERE object_id IN ($in)");
            $wpdb->query("DELETE FROM {$wpdb->posts} WHERE ID IN ($in)");
        }
    }

    $places = array_keys(scca_jurisdictions());
    $topics = ['water', 'open-space', 'smart', 'climate', 'housing', 'transit', 'land-use', 'trees', 'habitat'];
    $place_tt = [];
    foreach ($places as $slug) {
        $t = get_term_by('slug', $slug, 'scca_location');
        if (!$t) {
            $ins = wp_insert_term(scca_jurisdictions()[$slug], 'scca_location', ['slug' => $slug]);
            $t = get_term($ins['term_id'], 'scca_location');
        }
        $place_tt[$slug] = (int) $t->term_taxonomy_id;
    }
    $topic_tt = [];
    foreach ($topics as $slug) {
        $t = get_term_by('slug', $slug, 'scca_issue_tag');
        if (!$t) {
            $ins = wp_insert_term(ucwords(str_replace('-', ' ', $slug)), 'scca_issue_tag', ['slug' => $slug]);
            $t = get_term($ins['term_id'], 'scca_issue_tag');
        }
        $topic_tt[$slug] = (int) $t->term_taxonomy_id;
    }

    $t0 = microtime(true);
    $now_sql = current_time('mysql');
    $now_gmt = current_time('mysql', 1);

    // Insert 10 bodies
    $body_ids = [];
    foreach ($places as $idx => $slug) {
        $bid = wp_insert_post([
            'post_type' => 'scca_body',
            'post_title' => scca_jurisdictions()[$slug] . ' Council',
            'post_status' => 'publish',
            'meta_input' => ['_scca_org_areas' => [$slug]],
        ]);
        $body_ids[$slug] = $bid;
    }

    // Batch insert meetings + items in SQLite transaction for speed
    $wpdb->query('BEGIN');
    $meeting_ids = [];
    $meeting_places = [];
    for ($m = 0; $m < $n_meetings; $m++) {
        $slug = $places[$m % 10];
        // Balanced past & upcoming dates across span_days
        $offset = (int) round((($m / max(1, $n_meetings - 1)) - 0.5) * $span_days);
        $d_str = $today->modify(($offset >= 0 ? '+' : '') . $offset . ' days')->format('Y-m-d');
        $title = scca_jurisdictions()[$slug] . " Council · $d_str";
        $wpdb->insert($wpdb->posts, [
            'post_author' => $admin, 'post_date' => $now_sql, 'post_date_gmt' => $now_gmt,
            'post_content' => '', 'post_title' => $title, 'post_excerpt' => '',
            'post_status' => 'publish', 'comment_status' => 'closed', 'ping_status' => 'closed',
            'post_name' => "g5-mtg-$m", 'post_modified' => $now_sql, 'post_modified_gmt' => $now_gmt,
            'post_type' => 'scca_meeting', 'guid' => "http://localhost/?p=g5m$m",
        ]);
        $mid = (int) $wpdb->insert_id;
        $meeting_ids[$m] = $mid;
        $meeting_places[$m] = $slug;

        $watch = ($offset >= 0 && $m < 10) ? '1' : '';
        $meta_rows = [
            ['_scca_date', $d_str],
            ['_scca_time', '18:00'],
            ['_scca_org_body', (string) $body_ids[$slug]],
            ['_scca_org_status', $offset < 0 ? 'held' : 'scheduled'],
            ['_scca_watch', $watch],
        ];
        foreach ($meta_rows as $mr) {
            $wpdb->insert($wpdb->postmeta, ['post_id' => $mid, 'meta_key' => $mr[0], 'meta_value' => $mr[1]]);
        }
        $wpdb->insert($wpdb->term_relationships, ['object_id' => $mid, 'term_taxonomy_id' => $place_tt[$slug], 'term_order' => 0]);
    }

    for ($i = 0; $i < $n_items; $i++) {
        $m_idx = $i % $n_meetings;
        $mid = $meeting_ids[$m_idx];
        $slug = $meeting_places[$m_idx];
        // Popular: santa-rosa + water; Sparse: cloverdale + smart (~1%)
        if ($slug === 'cloverdale' && ($i % 25) === 0) {
            $tag = 'smart';
        } elseif ($slug === 'santa-rosa') {
            $tag = ($i % 2 === 0) ? 'water' : $topics[$i % 9];
        } else {
            $tag = $topics[$i % 9];
        }
        $public = ($i % 5 !== 4) ? '1' : ''; // 80% approved for hubs, 20% unapproved children
        $wpdb->insert($wpdb->posts, [
            'post_author' => $admin, 'post_date' => $now_sql, 'post_date_gmt' => $now_gmt,
            'post_content' => '', 'post_title' => "G5 Agenda Item #$i ($slug / $tag)", 'post_excerpt' => '',
            'post_status' => 'publish', 'comment_status' => 'closed', 'ping_status' => 'closed',
            'post_name' => "g5-item-$i", 'post_modified' => $now_sql, 'post_modified_gmt' => $now_gmt,
            'post_type' => 'scca_item', 'guid' => "http://localhost/?p=g5i$i",
        ]);
        $iid = (int) $wpdb->insert_id;
        $meta_rows = [
            ['_scca_org_meeting', (string) $mid],
            ['_scca_org_number', (string) (($i % 5) + 1) . '.A'],
            ['_scca_org_summary', "Summary for G5 benchmark item $i."],
            ['_scca_org_why', "Local stakes for G5 benchmark item $i."],
            ['_scca_public_item', $public],
        ];
        foreach ($meta_rows as $mr) {
            $wpdb->insert($wpdb->postmeta, ['post_id' => $iid, 'meta_key' => $mr[0], 'meta_value' => $mr[1]]);
        }
        $wpdb->insert($wpdb->term_relationships, ['object_id' => $iid, 'term_taxonomy_id' => $topic_tt[$tag], 'term_order' => 0]);
    }

    // Add 4 actions (2 active, 2 expired)
    for ($a = 0; $a < 4; $a++) {
        $end_d = $today->modify($a < 2 ? '+14 days' : '-14 days')->format('Y-m-d');
        $aid = wp_insert_post([
            'post_type' => 'scca_action',
            'post_title' => "G5 Action #$a",
            'post_status' => 'publish',
            'meta_input' => ['_scca_end' => $end_d, '_scca_url' => 'https://conservationaction.org/take-action/'],
        ]);
        wp_set_object_terms($aid, ['santa-rosa'], 'scca_location');
        wp_set_object_terms($aid, ['water'], 'scca_issue_tag');
    }
    $wpdb->query('COMMIT');

    printf("SEEDED items=%d meetings=%d span_days=%d in %.2fs\n", $n_items, $n_meetings, $span_days, microtime(true) - $t0);
    exit(0);
}

if ($mode === 'measure') {
    global $wpdb;
    $q0 = $wpdb->num_queries;
    $t0 = microtime(true);
    $data = scca_activity_data();
    $t_data = (microtime(true) - $t0) * 1000.0;
    $q_data = $wpdb->num_queries - $q0;

    $t1 = microtime(true);
    $home_sel = scca_activity_selection([], $data);
    $t_home = (microtime(true) - $t1) * 1000.0;

    $t2 = microtime(true);
    $pop_sel = scca_activity_selection(['scca_place' => 'santa-rosa', 'scca_topic' => 'water'], $data);
    $t_pop = (microtime(true) - $t2) * 1000.0;

    $t3 = microtime(true);
    $sparse_sel = scca_activity_selection(['scca_place' => 'cloverdale', 'scca_topic' => 'smart'], $data);
    $t_sparse = (microtime(true) - $t3) * 1000.0;

    $q_desk0 = $wpdb->num_queries;
    $t4 = microtime(true);
    ob_start();
    scca_desk_list();
    $desk_html = ob_get_clean();
    $t_desk = (microtime(true) - $t4) * 1000.0;
    $q_desk = $wpdb->num_queries - $q_desk0;

    $peak_mb = memory_get_peak_usage(true) / (1024 * 1024);
    echo json_encode([
        'rows_loaded' => count($data['rows']),
        'meetings_loaded' => count($data['meetings']),
        'data_ms' => round($t_data, 1),
        'data_queries' => $q_data,
        'home_ms' => round($t_home, 2),
        'home_counts' => [count($home_sel['alerts']), count($home_sel['upcoming']), count($home_sel['recent'])],
        'pop_ms' => round($t_pop, 2),
        'pop_counts' => [count($pop_sel['alerts']), count($pop_sel['upcoming']), count($pop_sel['recent'])],
        'sparse_ms' => round($t_sparse, 2),
        'sparse_counts' => [count($sparse_sel['alerts']), count($sparse_sel['upcoming']), count($sparse_sel['recent'])],
        'desk_ms' => round($t_desk, 1),
        'desk_queries' => $q_desk,
        'desk_kb' => round(strlen($desk_html) / 1024, 1),
        'peak_mb' => round($peak_mb, 1),
        'php_limit' => ini_get('memory_limit'),
    ]) . "\n";
    exit(0);
}
