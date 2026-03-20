<?php
/**
 * OcBox Sitemap CLI
 *
 * @package    OcBox Sitemap
 * @author     OcBox Team
 * @copyright  Copyright (c) 2025-2026, ocbox.com.ua
 * @license    OcBox Commercial License
 * @link       https://ocbox.com.ua
 * @version    1.0.3
 */

// CLI only
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    die('CLI access only');
}

// Parse arguments
$options = getopt('', array('action:', 'token:', 'help', 'verbose'));

if (isset($options['help'])) {
    echo "OcBox Sitemap CLI\n";
    echo "=================\n\n";
    echo "Usage:\n";
    echo "  php oc_box_sitemap.php --action=ACTION --token=TOKEN [--verbose]\n\n";
    echo "Actions:\n";
    echo "  generate  - Generate sitemap\n";
    echo "  all       - Same as generate\n\n";
    echo "Options:\n";
    echo "  --token    Security token (required)\n";
    echo "  --verbose  Show detailed output\n";
    echo "  --help     Show this help\n\n";
    exit(0);
}

$action = isset($options['action']) ? $options['action'] : '';
$token = isset($options['token']) ? $options['token'] : '';
$verbose = isset($options['verbose']);

if (empty($action)) {
    die("Error: --action is required. Use --help for usage.\n");
}

if (empty($token)) {
    die("Error: --token is required. Use --help for usage.\n");
}

// Config
require_once(dirname(__FILE__) . '/../config.php');

// Define catalog directories for CLI context
if (!defined('DIR_APPLICATION')) {
    define('DIR_APPLICATION', dirname(__FILE__) . '/../catalog/');
}
if (!defined('DIR_CATALOG')) {
    define('DIR_CATALOG', dirname(__FILE__) . '/../catalog/');
}
if (!defined('HTTPS_CATALOG')) {
    define('HTTPS_CATALOG', HTTPS_SERVER);
}
if (!defined('HTTP_CATALOG')) {
    define('HTTP_CATALOG', HTTP_SERVER);
}

// Verify token
$db = new mysqli(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
if ($db->connect_error) {
    die("Error: Database connection failed.\n");
}
$db->set_charset('utf8');

$result = $db->query("SELECT value FROM `" . DB_PREFIX . "setting` WHERE `key` = 'module_oc_box_sitemap_cron_token'");
if (!$result || $result->num_rows == 0) {
    $db->close();
    die("Error: Cron token not configured.\n");
}

$row = $result->fetch_assoc();
if ($row['value'] !== $token) {
    $db->close();
    die("Error: Invalid token.\n");
}
$db->close();

// Server variables for OpenCart
$_SERVER['SERVER_PORT'] = 443;
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$_SERVER['REQUEST_METHOD'] = 'GET';

// Validate action
switch ($action) {
    case 'generate':
    case 'all':
        break;
    default:
        die("Error: Unknown action: {$action}\n");
}

// Verbose flag for controller
if ($verbose) {
    $_GET['verbose'] = '1';
}

// Startup
require_once(DIR_SYSTEM . 'startup.php');
start('oc_box_sitemap');
