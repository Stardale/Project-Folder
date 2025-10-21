<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: setup.php'); // Link: Bounce back if no session
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success!</title>
    <style> body { font-family: Arial, sans-serif; text-align: center; margin: 50px; } .success { color: green; } </style>
</head>
<body>
    <h2 class="success">Account Made Successfully!</h2>
    <p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</p>
    <a href="login.php">Go to Login</a> <!-- Link: Simple hyperlink to login page -->
</body>
</html>