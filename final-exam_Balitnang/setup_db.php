<?php
// Database Setup Script - Run this once via browser to create the database and table
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$port = '3306';

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS dbstudents");
    echo "<p style='color:green;'>✅ Database 'dbstudents' created or already exists.</p>";

    // Use database
    $pdo->exec("USE dbstudents");

    // Create table
    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INT(11) NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        surname VARCHAR(100) NOT NULL,
        middlename VARCHAR(100) NULL DEFAULT NULL,
        address TEXT NULL DEFAULT NULL,
        contact_number VARCHAR(20) NULL DEFAULT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $pdo->exec($sql);
    echo "<p style='color:green;'>✅ Table 'students' created or already exists.</p>";
    echo "<p><a href='index.php'>Go to Student Management System</a></p>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>If using a different port (e.g., 3308), edit the \$port variable in this file and in includes/db.php</p>";
}
?>
