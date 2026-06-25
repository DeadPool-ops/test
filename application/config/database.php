<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS
| -------------------------------------------------------------------
| All values are read from the .env file in the project root.
| Edit .env — do not hardcode credentials here.
|
| DB_HOSTNAME  — database server (default: localhost)
| DB_USERNAME  — database user
| DB_PASSWORD  — database password
| DB_DATABASE  — database name
| DB_PORT      — port (default: 3306)
| DB_PREFIX    — optional table prefix
| DB_DEBUG     — show DB errors (true in dev, false in prod)
*/

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn'         => '',
	'hostname'    => getenv('DB_HOSTNAME') ?: 'localhost',
	'username'    => getenv('DB_USERNAME') ?: '',
	'password'    => getenv('DB_PASSWORD') ?: '',
	'database'    => getenv('DB_DATABASE') ?: '',
	'port'        => (int)(getenv('DB_PORT') ?: 3306),
	'dbdriver'    => 'mysqli',
	'dbprefix'    => getenv('DB_PREFIX') ?: '',
	'pconnect'    => FALSE,
	'db_debug'    => filter_var(getenv('DB_DEBUG') !== false ? getenv('DB_DEBUG') : 'true', FILTER_VALIDATE_BOOLEAN),
	'cache_on'    => FALSE,
	'cachedir'    => '',
	'char_set'    => 'utf8',
	'dbcollat'    => 'utf8_general_ci',
	'swap_pre'    => '',
	'encrypt'     => FALSE,
	'compress'    => FALSE,
	'stricton'    => FALSE,
	'failover'    => array(),
	'save_queries' => TRUE
);
