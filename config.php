<?php 
$env = parse_ini_file(dirname(__FILE__) . '/.env');

define ('DB_HOST', $env['DB_HOST']);
define ('DB_USER', $env['DB_USER']);
define ('DB_PASS', $env['DB_PASS']);

define ('DB_NAME1', $env['DB_NAME1']);
define ('DB_NAME2', $env['DB_NAME2']);
define ('DB_NAME3', $env['DB_NAME3']);

define ('LOGIN_USER', $env['LOGIN_USER']);
define ('LOGIN_PASS', $env['LOGIN_PASS']);



 ?>