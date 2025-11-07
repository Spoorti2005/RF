<?php
// Database configuration for Docker
$host = 'db';  // Use 'db' service name from docker-compose.yml
$username = 'user';
$password = 'password';
$database = 'registration_db';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
