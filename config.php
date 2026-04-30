<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'chat_app';
$username = 'root'; // Default XAMPP MySQL user
$password = ''; // Default XAMPP MySQL password

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
?>