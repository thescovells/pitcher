<?php
/**
 * Patchwork - Database Connection Wrapper
 * Loads shared scovell.xyz DB credentials from ../../api/db-config.php when available.
 * Optional standalone/local overrides can be placed in config.local.php (gitignored).
 */

require_once __DIR__ . '/session.php';

// Timezone requirement: Pacific/Auckland
date_default_timezone_set('Pacific/Auckland');

// Load shared scovell.xyz DB config when present
$sharedDbConfig = dirname(__DIR__, 2) . '/api/db-config.php';
if (is_file($sharedDbConfig)) {
    require_once $sharedDbConfig;
}

// Optional standalone/local override (gitignored)
$localDbConfig = dirname(__DIR__) . '/config.local.php';
if (is_file($localDbConfig)) {
    require_once $localDbConfig;
}

$servername = defined('DB_HOST') ? DB_HOST : 'localhost';
$username   = defined('DB_USER') ? DB_USER : '';
$password   = defined('DB_PASS') ? DB_PASS : '';
$dbname     = defined('DB_NAME') ? DB_NAME : 'scovell';

try {
    $dsn = "mysql:host=$servername;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $username, $password, $options);
    $pdo->exec("SET time_zone = '+13:00'");
} catch (PDOException $e) {
    error_log("Patchwork DB Connection Failed: " . $e->getMessage());
    die("Sorry, Patchwork is having some trouble connecting to the database. Please try again later.");
}
