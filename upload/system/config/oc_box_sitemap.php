<?php
/**
 * OcBox Sitemap CLI Config
 *
 * @package    OcBox Sitemap
 * @author     OcBox Team
 * @copyright  Copyright (c) 2025-2026, ocbox.com.ua
 * @license    OcBox Commercial License
 * @link       https://ocbox.com.ua
 * @version    1.0.3
 */

// Version
define('VERSION', '1.0.3');

// Site
$_['site_base'] = HTTP_SERVER;
$_['site_ssl'] = HTTPS_SERVER;

// Url
$_['url_autostart'] = true;

// Language
$_['language_default'] = 'en-gb';
$_['language_autoload'] = array('en-gb');

// Session - enabled for url->link() language switching to work
// But no cookies in CLI, so session is memory-only
$_['session_autostart'] = true;
$_['session_engine'] = 'file';
$_SERVER['HTTPS'] = true;

// Database
$_['db_autostart'] = true;
$_['db_type'] = DB_DRIVER;
$_['db_hostname'] = DB_HOSTNAME;
$_['db_username'] = DB_USERNAME;
$_['db_password'] = DB_PASSWORD;
$_['db_database'] = DB_DATABASE;
$_['db_port'] = DB_PORT;
$_['db_prefix'] = DB_PREFIX;

// Cache
$_['cache_type'] = 'file';
$_['cache_expire'] = 3600;

// Error
$_['config_error_display'] = false;
$_['config_error_log'] = true;
$_['config_error_filename'] = 'sitemap_cron.log';

// Autoload Configs
$_['config_autoload'] = array();

// Autoload Libraries
$_['library_autoload'] = array();

// Actions
$_['action_pre_action'] = array();
$_['action_default'] = 'extension/module/oc_box_sitemap/cron';
