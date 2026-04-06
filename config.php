

<?php
// config.php

$host = 'localhost';
$dbname = 'echachat_db';
$username = 'root';
$password = '';   // Default for XAMPP

// Create connection
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Select database (it should already exist from database.sql)
$conn->select_db($dbname);

session_start();
?>