<?php
// config/database.php

$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$database = getenv('DB_NAME') ?: 'studyshare';

// Avoid uncaught mysqli_sql_exception on failed connect in PHP 8+
mysqli_report(MYSQLI_REPORT_OFF);

// Create connection
$conn = @mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    $error = mysqli_connect_error();
    die(
        "Database connection failed: {$error}<br>"
        . "Check MySQL is running and update DB settings in config/database.php "
        . "(or set DB_HOST, DB_USER, DB_PASS, DB_NAME)."
    );
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>