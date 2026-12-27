<?php
// ---------------------------------------------------------------
//  BloodLink configuration
//  For XAMPP keep DB_DRIVER = 'mysql' and import database/schema.sql
//  For a quick demo without MySQL set DB_DRIVER = 'sqlite'
//  (the database file is created automatically).
// ---------------------------------------------------------------

define('DB_DRIVER', getenv('BL_DB_DRIVER') ?: 'mysql');   // 'mysql' or 'sqlite'

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'bloodlink');
define('DB_USER', 'root');
define('DB_PASS', '');            // XAMPP default: empty password

define('SQLITE_PATH', __DIR__ . '/../database/bloodlink.sqlite');

define('APP_NAME', 'BloodLink');
define('DONATION_GAP_DAYS', 90);  // a donor can give blood again after 90 days

date_default_timezone_set('Asia/Dhaka');
