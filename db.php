<?php
$servername = "localhost";
$username = "root";
$password = ""; // Assuming no password for root
$dbname = "g13_research_publication";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();
?>
