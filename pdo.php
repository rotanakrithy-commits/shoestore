<?php
/**
 * DATABASE CONNECTION (pdo.php)
 * This file handles the connection to MySQL using PDO (PHP Data Objects).
 * PDO is used here because it is more secure and supports "Prepared Statements",
 * which protect the website from SQL Injection attacks.
 */

$host = 'localhost';
$db   = 'secure_portal';
$user = 'root';
$pass = ''; // Default XAMPP/WAMP password is empty
$charset = 'utf8mb4';

// DSN (Data Source Name) defines the type of database and connection details
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Options to make PDO more secure and easier to debug
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Shows clear errors if something goes wrong
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Returns data as an easy-to-use array
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Uses real prepared statements for max security
];

try {
     // Create the connection
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // If connection fails, show a friendly message
     die("Database connection failed: " . $e->getMessage());
}

/**
 * h() function - Security against XSS
 * This function "sanitizes" text before it's displayed in the browser.
 * It prevents malicious scripts from running by converting special characters like < and >.
 */
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
