<?php
/**
 * Task 1 / Task 4: Database connection using PDO with prepared-statement support.
 * Update these credentials to match your local XAMPP/WAMP/MAMP MySQL setup.
 */

$DB_HOST = 'localhost';
$DB_NAME = 'blog';
$DB_USER = 'root';
$DB_PASS = ''; // default is blank for XAMPP; set your own for WAMP/MAMP if different

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => true, // real prepared statements, not emulated
        ]
    );
} catch (PDOException $e) {
    // Never leak DB credentials or raw exception details to the browser.
    error_log($e->getMessage());
    die('Database connection failed. Please check the server configuration.');
}
