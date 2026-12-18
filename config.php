<?php 
$env = parse_ini_file(dirname(__FILE__) . '/.env');

define ('LOGIN_USER', $env['LOGIN_USER']);
define ('LOGIN_PASS', $env['LOGIN_PASS']);



 ?>