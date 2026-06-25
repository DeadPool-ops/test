<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------
| Libraries and helpers are configured via .env in the project root.
|
| AUTOLOAD_LIBRARIES        — comma-separated CI3 library names
| AUTOLOAD_HELPERS          — comma-separated CI3 helper names
| DB_ENABLED                — false removes 'database' from libraries
| LOAD_PAGINATION_HELPER    — true adds pagination_helper
| LOAD_CART_HELPER          — true adds cart_helper (needs session)
*/

function _env_csv($key, array $default) {
	$val = getenv($key);
	if ($val === false || trim($val) === '') return $default;
	return array_filter(array_map('trim', explode(',', $val)));
}

// FCPATH is the project root — models/ and libraries/ there are searched first
$autoload['packages']  = array(FCPATH);
$autoload['drivers']   = array();
$autoload['config']    = array();
$autoload['language']  = array();
$autoload['model']     = array();

$autoload['libraries'] = _env_csv('AUTOLOAD_LIBRARIES', array(
	'database', 'session', 'form_validation', 'email', 'pagination', 'upload'
));

// DB_ENABLED=false removes 'database' from autoload regardless of AUTOLOAD_LIBRARIES
$_db_enabled = filter_var(getenv('DB_ENABLED') !== false ? getenv('DB_ENABLED') : 'true', FILTER_VALIDATE_BOOLEAN);
if (!$_db_enabled) {
	$autoload['libraries'] = array_values(array_filter($autoload['libraries'], function($lib) {
		return $lib !== 'database';
	}));
}
unset($_db_enabled);

// 'view' is always autoloaded — it provides render(), set_alert(), modal(), popup()
$_base_helpers = array_merge(
    ['view'],
    _env_csv('AUTOLOAD_HELPERS', array('url', 'form', 'html', 'security', 'file', 'text', 'cookie', 'date'))
);
$autoload['helper'] = array_unique($_base_helpers);
unset($_base_helpers);

// Optional helpers — toggled individually in .env
$_flag = function($key) { return filter_var(getenv($key) ?: 'false', FILTER_VALIDATE_BOOLEAN); };

if ($_flag('LOAD_PAGINATION_HELPER')) $autoload['helper'][] = 'pagination';
if ($_flag('LOAD_CART_HELPER'))       $autoload['helper'][] = 'cart';

unset($_flag);
