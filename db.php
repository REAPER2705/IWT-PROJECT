<?php
/**
 * Database Connection File
 * This file handles the MySQLi connection to the student_db database
 * Uses configuration from config.local.php
 */

// Load local configuration
require_once 'config.local.php';

// Create a new MySQLi connection with explicit port
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset(DB_CHARSET);

// Return the connection object
?>
