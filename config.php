<?php

date_default_timezone_set('UTC');
ini_set('allow_url_fopen', 1);
ini_set('allow_url_include', 1);
ini_set('memory_limit', '-1');
ini_set('display_errors', 1);
error_reporting(E_ALL);
// error_fatal(E_ALL^E_NOTICE);

$white_list = array('192.168.1.141', '127.0.0.1', '::1', 'localhost');

$PROJECT_FOLDER_NAME = 'city_complaint/';
$DB_NAME = 'city_issue';
$ASSETS_PATH = './';

if (!in_array($_SERVER['REMOTE_ADDR'], $white_list)) {
    // PRODUCTION
    $PROTOCOL = 'http://';
    $IS_LIVE = true;
    $DB_USER = 'root';
    $DB_PASSWORD = '[REDACTED]';
} else {
    // LOCALHOST
    $PROTOCOL = 'http://';
    $IS_LIVE = false;
    $DB_USER = 'root';
    $DB_PASSWORD = '[REDACTED]';
}

define("IS_LIVE", $IS_LIVE);
define('PROTOCOL', $PROTOCOL);

// Database config
define('DB_NAME', $DB_NAME);
define('DB_USER', $DB_USER);
define('DB_PASSWORD', $DB_PASSWORD);

// PATH & URLs
define('PROJECT_FOLDER_NAME', $PROJECT_FOLDER_NAME);
define('ASSETS_PATH', $ASSETS_PATH);

// Site Description
define('SITE_TITLE', 'City Complaint');
define('ENCRYPTION_KEY', '$city_complaint$');

// Emails
define('DEV_EMAIL_ID', 'user@example.com');
define('DEFAULT_EMAIL_ID', 'user@example.com');
define('ADMIN_EMAIL_ID', 'user@example.com');

// URLs
define('SITE_URL', PROTOCOL . $_SERVER['HTTP_HOST'] . '/' . PROJECT_FOLDER_NAME);
define('BASE_URL', PROTOCOL . $_SERVER['HTTP_HOST'] . '/' . PROJECT_FOLDER_NAME);
define('ADMIN_URL', PROTOCOL . $_SERVER['HTTP_HOST'] . "/" . PROJECT_FOLDER_NAME . "admin");

// DUMMY IMAGE
define('LOGO', SITE_URL . 'assets/admin/img/logo-2.png');
define('MOBILE_LOGO', SITE_URL . 'assets/admin/img/logo-2-mob.png');

define('AVATAR', SITE_URL . 'assets/admin/img/photo-64-1.jpg');
// define('AVATAR', SITE_URL . 'assets/admin/img/avatar-sign.png');

