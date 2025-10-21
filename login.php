<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: setup.php'); // Link: Must setup first
    exit;
}

$errors = [];
if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['pass'] ?? '';

    if (empty($email) || empty($pass)) {
        $errors[] = "Email and password are required.";
    } elseif ($_SESSION['user']['email'] !== $email || $_SESSION['user']['pass'] !== $pass) {
        $errors[] = "Invalid email or password.";
    }

    if (empty($errors)) {
        // Login "success" – could redirect to dashboard.php here
        echo '<h2 style="color: green; text-align: center;">Login Successful!</h2>';
        echo '<p>Welcome back, ' . htmlspecialchars($_SESSION['user']['name']) . '!</p>';
        echo '<a href="setup.php">Back to Setup (Demo Reset)</a>'; // Optional reset link
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; }
        form { margin-bottom: 20px; }
        label { display: block; margin: 10px 0 5px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 8px; margin-bottom: 10px; }
        input[type="submit"] { background: #007bff; color: white; padding: 10px; border: none; cursor: pointer; width: 100%; }
        .error { color: red; margin: 10px 0; }
    </style>
</head>
<body>
    <h2>Login</h2>
    <?php if (!empty($errors)): ?>
        <div class="error"><ul><?php foreach ($errors as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST" action="login.php"> <!-- Link: Posts to self -->
        <label for="email">Gmail:</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label for="pass">Password:</label>
        <input type="password" id="pass" name="pass" required>

        <input type="submit" name="login" value="Login">
    </form>
    <a href="setup.php">Back to Setup</a>
</body>
</html>