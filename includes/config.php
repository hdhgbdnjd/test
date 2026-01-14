<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "software_store";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set Charset to UTF-8 for Arabic support
$conn->set_charset("utf8mb4");
?>
