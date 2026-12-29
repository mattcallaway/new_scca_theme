<?php
// No WordPress or database required. Run from a fresh CLI process.
if (PHP_SAPI !== 'cli') exit(2);
define('ABSPATH', __DIR__);
$root = dirname(__DIR__);
$home = $site = 'https://gomadr.com';
$environment = 'production';
$placeholder = true;
$actions = [];
$valid_nonce = false;
$caps = [];

function home_url($path = '') { return $GLOBALS['home'].$path; }
function site_url($path = '') { return $GLOBALS['site'].$path; }
function wp_parse_url($url, $component) { return parse_url($url, $component); }
function wp_get_environment_type() { return $GLOBALS['environment']; }
function scca_placeholder() { return $GLOBALS['placeholder']; }
function is_admin() { return false; }
function add_filter(...$args) {}
function add_action($name, $callback, ...$args) { $GLOBALS['actions'][$name][] = $callback; }
function wp_send_json_error($message, $status) { throw new UnexpectedValueException($message, $status); }
function check_ajax_referer(...$args) { if (!$GLOBALS['valid_nonce']) throw new DomainException('Nonce check reached'); }
function current_user_can($cap) { return in_array($cap,$GLOBALS['caps'],true); }
function get_option(...$args) { throw new LogicException('A database option was accessed'); }

function expect($test, $message) {
    if (!$test) throw new RuntimeException($message);
}

require $root.'/plugins/scca-site-core/desk-actions.php';
require $root.'/plugins/scca-site-core/import.php';
$theme = $argv[1] ?? $root.'/theme/scca-action';
require $theme.'/functions.php';

foreach ([
    ['https://scconservationaction.org','https://scconservationaction.org','production'],
    ['https://gomadr.com','https://scconservationaction.org','production'],
    ['https://scconservationaction.org','https://gomadr.com','production'],
    ['https://preview.example','https://preview.example','staging'],
    ['https://gomadr.com','https://www.gomadr.com','production'],
    ['http://localhost','http://127.0.0.1','local'],
] as [$home,$site,$environment]) {
    try {
        $actions['wp_ajax_scca_import'][0]();
        throw new LogicException('Starter handler did not deny the request');
    } catch (UnexpectedValueException $ex) {
        expect($ex->getCode() === 403, 'Denied starter must return HTTP 403');
    }
    try {
        scca_import_step('start', '', -1);
        throw new LogicException('Starter step did not deny a direct call');
    } catch (RuntimeException $ex) {
        expect($ex->getMessage() === 'Starter content is unavailable on this site.', 'Unexpected starter failure');
    }
}

$home = $site = 'https://gomadr.com';
$environment = 'production';
try {
    $actions['wp_ajax_scca_import'][0]();
    throw new LogicException('Allowed host did not reach the nonce check');
} catch (DomainException $ex) {
    expect($ex->getMessage() === 'Nonce check reached', 'Unexpected nonce check');
}

$valid_nonce = true;
foreach ([
    'administrator'=>['manage_options','publish_pages','publish_posts','upload_files'],
    'editor'=>['publish_pages','publish_posts','upload_files'],
    'subscriber'=>[],
    'anonymous'=>[]
] as $role=>$caps) {
    try {
        $actions['wp_ajax_scca_import'][0]();
        throw new LogicException('Starter handler did not return');
    } catch (UnexpectedValueException $ex) {
        expect($role!=='administrator' && $ex->getCode()===403,'Unexpected role rejection');
    } catch (LogicException $ex) {
        expect($role==='administrator' && $ex->getMessage()==='A database option was accessed','Denied role reached database');
    }
}
expect(empty($actions['wp_ajax_nopriv_scca_import']),'Anonymous starter hook must not exist');
$valid_nonce = false;

$marked = is_file($theme.'/staging-preview.php');
expect(sca_preview_content() === $marked, 'gomadr.com with production environment requires matching staging package');
$placeholder = false;
expect(!sca_preview_content(), 'Preview-off must suppress placeholders');
$placeholder = true;
$site = 'https://preview.example';
$environment = 'staging';
expect(!sca_preview_content(), 'Different home and site hosts must suppress placeholders');
$site = $home = 'https://scconservationaction.org';
expect(!sca_preview_content(), 'Production domain must suppress placeholders regardless of environment');
$site = $home = 'https://preview.example';
expect(sca_preview_content() === !$marked, 'Matching test hosts must still honor the package marker');
echo 'G1 starter and preview host-policy checks passed'.PHP_EOL;
