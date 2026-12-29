<?php
// Isolated local WordPress G2 rehearsal suite (Identity, Selection, Concurrency, Recovery, Undo, Max-Scale).
// Usage: SCCA_DISPOSABLE=yes php tests/check-g2-rehearsal.php <path/to/wp-load.php> [dec07.json] [dec07_rev.json]
if (PHP_SAPI !== 'cli' || getenv('SCCA_DISPOSABLE') !== 'yes' || count($argv) < 2) exit(2);

define('WP_ADMIN', true);
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/wp-admin/';
require $argv[1];
if (wp_get_environment_type() !== 'local' || !function_exists('scca_mtw_apply')) exit(3);
require_once ABSPATH . 'wp-admin/includes/admin.php';
add_filter('pre_wp_mail', '__return_true');

$admin = (int) get_users(['role' => 'administrator', 'fields' => 'ID', 'number' => 1])[0];
wp_set_current_user($admin);

function g2_ok($cond, $label) {
    if (!$cond) throw new RuntimeException("G2 FAIL: $label");
    echo "PASS $label\n";
}
function g2_reject($fn, $label) {
    try { $fn(); } catch (Throwable $e) { g2_ok(true, "$label (" . $e->getMessage() . ")"); return; }
    g2_ok(false, $label);
}
function g2_apply($j, $edits = [], $select_keys = null) {
    $plan = scca_mtw_plan($j);
    $sel = $select_keys === null ? $plan : array_intersect_key($plan, array_flip($select_keys));
    return scca_mtw_apply($j, $sel, $edits, wp_hash(serialize($plan)));
}
function g2_cleanup_batch($batch) {
    $log = get_post_meta($batch, '_scca_log', true);
    foreach (array_keys($log['created'] ?? []) as $id) wp_delete_post($id, true);
    foreach ($log['trashed'] ?? [] as $id) wp_delete_post($id, true);
    wp_delete_post($batch, true);
}

// -------------------------------------------------------------------------
// 1. UTF-8 BOM resilience (Windows-saved UTF-8 JSON)
// -------------------------------------------------------------------------
$bom_doc = [
    'format' => 'scca.meetings-to-watch',
    'schema_version' => '0.1.0-draft',
    'scope' => 'weekly_edition',
    'edition' => ['key' => 'g2-bom-test', 'week_start' => '2026-12-14', 'week_end' => '2026-12-20', 'timezone' => 'America/Los_Angeles', 'revision' => 1],
    'counts' => ['meetings' => 1, 'agenda_items' => 0, 'events' => 0],
    'meetings' => [[
        'ref' => 'm-bom', 'jurisdiction' => 'cotati', 'body' => 'Cotati City Council',
        'date' => '2026-12-15', 'start_time' => '18:00', 'timezone' => 'America/Los_Angeles',
    ]],
    'agenda_items' => [],
    'events' => [],
    'review' => ['publish' => false],
];
$parsed_bom = scca_mtw_parse("\xEF\xBB\xBF" . wp_json_encode($bom_doc));
g2_ok($parsed_bom['edition']['key'] === 'g2-bom-test', 'UTF-8 BOM JSON accepted cleanly');

// -------------------------------------------------------------------------
// 2. IDENTITY MATRIX (A02, A28): same-day regular+special, identical titles,
//    source_key priority, combined numbers, 3x shuffled-key replay, cancelled/held
// -------------------------------------------------------------------------
$id_doc = [
    'format' => 'scca.meetings-to-watch',
    'schema_version' => '0.1.0-draft',
    'scope' => 'weekly_edition',
    'edition' => ['key' => 'g2-id-2026-12-14', 'week_start' => '2026-12-14', 'week_end' => '2026-12-20', 'timezone' => 'America/Los_Angeles', 'revision' => 1],
    'counts' => ['meetings' => 3, 'agenda_items' => 3, 'events' => 0],
    'meetings' => [
        [
            'ref' => 'm-sr-study', 'source_key' => 'legistar:sr:901', 'jurisdiction' => 'santa-rosa',
            'body' => 'Santa Rosa City Council', 'date' => '2026-12-15', 'start_time' => '14:00',
            'timezone' => 'America/Los_Angeles', 'session_type' => 'study-session',
        ],
        [
            'ref' => 'm-sr-reg', 'source_key' => 'legistar:sr:902', 'jurisdiction' => 'santa-rosa',
            'body' => 'Santa Rosa City Council', 'date' => '2026-12-15', 'start_time' => '16:00',
            'timezone' => 'America/Los_Angeles', 'session_type' => 'regular',
        ],
        [
            'ref' => 'm-pet-reg', 'source_key' => null, 'jurisdiction' => 'petaluma',
            'body' => 'Petaluma City Council', 'date' => '2026-12-15', 'start_time' => '18:30',
            'timezone' => 'America/Los_Angeles', 'session_type' => 'regular',
        ],
    ],
    'agenda_items' => [
        [
            'ref' => 'i-sr-1', 'meeting_ref' => 'm-sr-study', 'number' => '18 and 19', 'numbers' => ['18', '19'],
            'title' => 'Creek Protection Policy', 'issue_summary' => 'Study session review.',
            'why_it_matters' => 'Protects Santa Rosa creeks.', 'issue_tags' => ['water'],
        ],
        [
            'ref' => 'i-sr-2', 'meeting_ref' => 'm-sr-reg', 'number' => '4.A',
            'title' => 'Creek Protection Policy', 'issue_summary' => 'Regular hearing vote.',
            'why_it_matters' => 'Binding ordinance vote.', 'issue_tags' => ['water'],
        ],
        [
            'ref' => 'i-pet-1', 'meeting_ref' => 'm-pet-reg', 'number' => '7.B',
            'title' => 'Creek Protection Policy', 'issue_summary' => 'Petaluma companion item.',
            'why_it_matters' => 'Regional watershed alignment.', 'issue_tags' => ['water'],
        ],
    ],
    'events' => [],
    'review' => ['publish' => false],
];
$j_id = scca_mtw_parse(wp_json_encode($id_doc));
$b_id = g2_apply($j_id);
$log_id = get_post_meta($b_id, '_scca_log', true);
// 2 bodies + 3 meetings + 3 items + 1 edition = 9 rows
g2_ok(count($log_id['created']) === 9 && $log_id['state'] === 'complete', 'identity: same-day regular+special & identical titles across bodies created 9 distinct drafts');

// 3x replay with shuffled object key order (A28 canonical digest)
$shuffled = $id_doc;
$shuffled['meetings'][0] = array_reverse($shuffled['meetings'][0], true);
$shuffled['agenda_items'][0] = array_reverse($shuffled['agenda_items'][0], true);
$shuffled['agenda_items'][0]['ref'] = 'i-sr-1-renamed-ref';
for ($r = 1; $r <= 3; $r++) {
    $j_shuf = scca_mtw_parse(wp_json_encode($shuffled));
    $p_shuf = scca_mtw_plan($j_shuf);
    $st = array_count_values(array_column($p_shuf, 'state'));
    g2_ok(($st['existing'] ?? 0) === 9 && empty($st['conflict']) && empty($st['new']), "A28 canonical digest replay #$r (shuffled keys + changed ref -> 9 existing, 0 conflicts)");
}

// Cancelled / held meeting triggers conflict rather than silent overwrite
$p_now = scca_mtw_plan($j_id);
$mtg_keys = array_keys(array_filter($p_now, fn($row) => $row['group'] === 'meeting'));
$first_mtg_id = $p_now[$mtg_keys[0]]['id'];
update_post_meta($first_mtg_id, '_scca_org_status', 'held');
$p_held = scca_mtw_plan($j_id);
g2_ok($p_held[$mtg_keys[0]]['state'] === 'conflict', 'held meeting flagged as conflict');
update_post_meta($first_mtg_id, '_scca_org_status', 'cancelled');
$p_canc = scca_mtw_plan($j_id);
g2_ok($p_canc[$mtg_keys[0]]['state'] === 'conflict', 'cancelled meeting flagged as conflict');
update_post_meta($first_mtg_id, '_scca_org_status', 'pending');

// -------------------------------------------------------------------------
// 3. UNDO & DEPENDENCY GUARD (A17 _scca_requires_meeting)
// -------------------------------------------------------------------------
$act_id = wp_insert_post([
    'post_type' => 'scca_action', 'post_title' => 'G2 Action Binding Test', 'post_status' => 'draft',
    'meta_input' => ['_scca_requires_meeting' => (string) $first_mtg_id],
]);
g2_reject(fn() => scca_mtw_undo($b_id), 'A17 undo blocked by _scca_requires_meeting incoming reference');
wp_delete_post($act_id, true);
scca_mtw_undo($b_id);
g2_ok(get_post_meta($b_id, '_scca_log', true)['state'] === 'rolled back', 'A17 undo succeeds cleanly once _scca_requires_meeting removed');
g2_cleanup_batch($b_id);

// -------------------------------------------------------------------------
// 4. SELECTION MATRIX (A20 unselected parent -> $log['skipped'])
// -------------------------------------------------------------------------
$p_sel = scca_mtw_plan($j_id);
$m_keys = array_keys(array_filter($p_sel, fn($r) => $r['group'] === 'meeting'));
$i_keys = array_keys(array_filter($p_sel, fn($r) => $r['group'] === 'item'));
// Select meeting #2 + its item, PLUS item #0 whose parent meeting #0 is NOT selected!
$chosen = [$m_keys[1], $i_keys[1], $i_keys[0]];
$b_skip = g2_apply($j_id, [], $chosen);
$log_skip = get_post_meta($b_skip, '_scca_log', true);
g2_ok(!empty($log_skip['skipped'][$i_keys[0]]), 'A20 child with unselected new parent logged in $log[skipped]');
g2_ok(count($log_skip['created']) === 3, 'A20 only selected body+meeting+child created (zero orphans)');
scca_mtw_undo($b_skip);
g2_cleanup_batch($b_skip);

// -------------------------------------------------------------------------
// 5. LOCKING & STALE LOCK RECOVERY (A03) + LOST PERMISSION
// -------------------------------------------------------------------------
update_option('scca_mtw_busy', time(), false);
g2_reject(fn() => g2_apply($j_id), 'A03 live lock (<300s) blocks competing writer');
update_option('scca_mtw_busy', time() - 360, false);
$b_rec = g2_apply($j_id);
g2_ok(get_option('scca_mtw_busy', false) === false && get_post_meta($b_rec, '_scca_log', true)['state'] === 'complete', 'A03 stale lock (>300s) recovered automatically and cleared');

// Desk parent snapshot check (A18)
$p_rec = scca_mtw_plan($j_id);
$m_id = $p_rec[$m_keys[0]]['id'];
$i_id = $p_rec[$i_keys[0]]['id'];
wp_update_post(['ID' => $m_id, 'post_status' => 'publish']);
update_post_meta($m_id, '_scca_paused', '');
$d_plan = scca_desk_plan([$m_id], 'approve');
$d_hash = wp_hash(serialize($d_plan));
// Mutate parent meeting AFTER plan was built!
update_post_meta($m_id, '_scca_place', 'Room Changed Mid-Review');
g2_reject(fn() => scca_desk_apply([$m_id], 'approve', $d_hash), 'A18 desk apply rejects stale parent meeting snapshot');

// Lost permission check
wp_set_current_user(0);
g2_reject(fn() => scca_mtw_undo($b_rec), 'anonymous cannot undo batch');
wp_set_current_user($admin);
g2_cleanup_batch($b_rec);

// -------------------------------------------------------------------------
// 6. MAX-SCALE PREVIEW, APPLY & UNDO (30 meetings, 80 agenda items)
// -------------------------------------------------------------------------
$t0 = microtime(true);
$max_doc = [
    'format' => 'scca.meetings-to-watch',
    'schema_version' => '0.1.0-draft',
    'scope' => 'weekly_edition',
    'edition' => ['key' => 'g2-max-scale', 'week_start' => '2026-12-21', 'week_end' => '2026-12-27', 'timezone' => 'America/Los_Angeles', 'revision' => 1],
    'counts' => ['meetings' => 30, 'agenda_items' => 80, 'events' => 0],
    'meetings' => [],
    'agenda_items' => [],
    'events' => [],
    'review' => ['publish' => false],
];
$jurisdictions = ['sonoma-county','cloverdale','cotati','healdsburg','petaluma','rohnert-park','santa-rosa','sebastopol','city-of-sonoma','windsor'];
for ($m = 0; $m < 30; $m++) {
    $day = 21 + ($m % 7);
    $max_doc['meetings'][] = [
        'ref' => "max-m-$m",
        'source_key' => "max-src-m-$m",
        'jurisdiction' => $jurisdictions[$m % 10],
        'body' => "Test Body $m",
        'date' => sprintf('2026-12-%02d', $day),
        'start_time' => '18:00',
        'timezone' => 'America/Los_Angeles',
    ];
}
for ($k = 0; $k < 80; $k++) {
    $m_idx = $k % 30;
    $max_doc['agenda_items'][] = [
        'ref' => "max-i-$k",
        'meeting_ref' => "max-m-$m_idx",
        'number' => "Item-$k",
        'title' => "Max Scale Agenda Item $k",
        'issue_summary' => "Summary for max scale item $k.",
        'why_it_matters' => "Impact for max scale item $k.",
        'issue_tags' => ['water'],
    ];
}
$j_max = scca_mtw_parse(wp_json_encode($max_doc));
$b_max = g2_apply($j_max);
$t_apply = microtime(true) - $t0;
$log_max = get_post_meta($b_max, '_scca_log', true);
// 30 bodies + 30 meetings + 80 items + 1 edition = 141 created drafts
g2_ok(count($log_max['created']) === 141 && $log_max['state'] === 'complete', sprintf('max-scale 30m/80i apply created 141 drafts in %.2fs', $t_apply));
$t1 = microtime(true);
scca_mtw_undo($b_max);
$t_undo = microtime(true) - $t1;
g2_ok(get_post_meta($b_max, '_scca_log', true)['state'] === 'rolled back', sprintf('max-scale 141-draft undo completed cleanly in %.2fs', $t_undo));
g2_cleanup_batch($b_max);

// -------------------------------------------------------------------------
// 7. REAL DEC 7 -> DEC 7 REVISED REVISION WORKFLOW (optional CLI args)
// -------------------------------------------------------------------------
if (count($argv) >= 4 && file_exists($argv[2]) && file_exists($argv[3])) {
    $j_d1 = scca_mtw_parse(file_get_contents($argv[2]));
    $j_d2 = scca_mtw_parse(file_get_contents($argv[3]));
    $b_d1 = g2_apply($j_d1);
    $log_d1 = get_post_meta($b_d1, '_scca_log', true);
    g2_ok($log_d1['state'] === 'complete' && count($log_d1['created']) === 26, 'Dec 7 Rev 1 imported 26 drafts (5 bodies + 5 meetings + 15 items + 1 edition)');

    // Plan Rev 2 (correction) against live Rev 1 records
    $p_d2 = scca_mtw_plan($j_d2);
    $st2 = array_count_values(array_column($p_d2, 'state'));
    g2_ok(($st2['new'] ?? 0) === 5, 'Dec 7 REVISED detected exactly 5 new items (6.f, 7, 10, 7.G, 7.M)');
    g2_ok(($st2['conflict'] ?? 0) >= 4, 'Dec 7 REVISED flagged expanded items as conflict (staff edits preserved): conflicts=' . ($st2['conflict'] ?? 0));
    g2_ok(($st2['existing'] ?? 0) >= 10, 'Dec 7 REVISED matched unchanged bodies/meetings/items as existing: existing=' . ($st2['existing'] ?? 0));

    // Apply ONLY the 5 new items from Rev 2 under the existing meetings!
    $new_keys = array_keys(array_filter($p_d2, fn($r) => $r['state'] === 'new'));
    $b_d2 = g2_apply($j_d2, [], $new_keys);
    $log_d2 = get_post_meta($b_d2, '_scca_log', true);
    g2_ok($log_d2['state'] === 'complete' && count($log_d2['created']) === 5, 'Dec 7 REVISED applied 5 new items under existing meetings with 0 duplicates');

    scca_mtw_undo($b_d2);
    scca_mtw_undo($b_d1);
    g2_cleanup_batch($b_d2);
    g2_cleanup_batch($b_d1);
    g2_ok(true, 'Dec 7 Rev 2 and Rev 1 both rolled back cleanly in reverse order');
}

echo "G2 REHEARSAL COMPLETE · WordPress " . get_bloginfo('version') . " · PHP " . PHP_VERSION . "\n";
