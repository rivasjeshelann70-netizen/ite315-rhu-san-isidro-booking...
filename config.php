<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'rhu_sanisidro');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_URL', 'http://localhost/Rhu sanisidro');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
