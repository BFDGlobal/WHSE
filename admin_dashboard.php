<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header('Location: index.html');  // Redirect if not an admin
    exit;
}

// Include config file
include 'config.php';

// Fetch data and display
$role = $_SESSION['role'];

if ($role == 'admin') {
    echo "<h1>Welcome Admin</h1>";

    $result = $conn->query("SELECT * FROM stock");
    while ($row = $result->fetch_assoc()) {
        echo "Item: " . $row['item_name'] . " Quantity: " . $row['quantity'] . "<br>";
    }
}
?>
