<?php
session_start();  // Start the session

// Include the database configuration file (adjust the path if necessary)
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to fetch the stored hash for the entered username
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);  // Bind the username to the query
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $storedUsername, $storedPasswordHash, $role);
    $stmt->fetch();

    // Check if the username exists and the password is correct
    if ($stmt->num_rows > 0 && password_verify($password, $storedPasswordHash)) {
        // If credentials are correct, store user data in session
        $_SESSION['username'] = $storedUsername;
        $_SESSION['role'] = $role;
        $_SESSION['user_id'] = $id;  // Store the user ID (optional)

        // Redirect based on the user's role
        if ($role == 'admin') {
            header('Location: admin_dashboard.php');  // Admin dashboard
        } elseif ($role == 'client') {
            header('Location: client_dashboard.php');  // Client dashboard
        }
        exit();
    } else {
        // If the credentials are incorrect, show an error message
        $error = "Invalid username or password!";
    }

    // Close the prepared statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse Management Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>

        <?php if (isset($error)) { ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php } ?>

        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
