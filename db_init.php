<?php
/**
 * ShoeStore Database Initializer
 * This script creates the database and tables automatically.
 */

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP/WAMP password is empty
$sqlFile = 'setup.sql';

try {
    // 1. Connect to MySQL without selecting a database
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>ShoeStore Database Setup</h2>";

    // 2. Read the SQL file
    if (!file_exists($sqlFile)) {
        die("Error: $sqlFile not found. Please ensure it is in the same directory.");
    }
    
    $sql = file_get_contents($sqlFile);

    // 3. Execute the SQL script
    // We execute it as a single multi-query statement
    $pdo->exec($sql);

    echo "<p style='color: green;'>✅ Success! Database 'secure_portal' and tables created successfully.</p>";
    echo "<p>You can now log in at: <a href='login.php'>login.php</a></p>";
    echo "<p><strong>Note:</strong> Please delete this file (db_init.php) after use for security.</p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Ensure your MySQL server (XAMPP/WAMP) is running and your credentials in this file are correct.</p>";
}
?>
