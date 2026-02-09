<?php
// ================= PRODUCTION CONFIG =================

// Disable all error output (very important)
error_reporting(0);
ini_set('display_errors', 0);

// Start session BEFORE any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database config (AKS / Docker ready)
$db_host = getenv("DB_HOST") ?: "localhost";
$db_user = getenv("DB_USER") ?: "root";
$db_pass = getenv("DB_PASS") ?: "";
$db_name = getenv("DB_NAME") ?: "hrms";   // use hrms (your actual DB)

// Create DB connection
$con = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Fail silently (NO echo / NO die message)
if (!$con) {
    exit;
}

