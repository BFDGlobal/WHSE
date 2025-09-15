<?php
$servername = "localhost";
$username = "root";  // Your database username
$password = "";  // Your database password
$dbname = "warehouse_db";  // Your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
