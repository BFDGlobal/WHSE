<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'client') {
    header('Location: index.html');  // Redirect if not a client
    exit;
}

// Include config file
include 'config.php';

// Display a client-friendly message or info
echo "<h1>Welcome Client</h1>";

$result = $conn->query("SELECT * FROM stock");
while ($row = $result->fetch_assoc()) {
    echo "Item: " . $row['item_name'] . " Quantity: " . $row['quantity'] . "<br>";
}
?>
