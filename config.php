<?php
session_start();
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'movie_db';

// Establish database connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
