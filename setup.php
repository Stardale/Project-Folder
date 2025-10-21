<?php
session_start();

// Helper functions (same as before)
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) && strpos($email, '@gmail.com') !== false;
}
function isValidPassword($pass) {
    return strlen($pass) >= 6;
}

$errors = [];
if (isset($_POST['setup'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['pass'] ?? '';

    if (empty($name)) $errors[] = "Name is required.";
    if (!isValidEmail($email)) $errors[] = "Valid Gmail address is required.";
    if (!isValidPassword($pass)) $errors[] = "Password must be at least 6 characters.";

    if (empty($errors)) {
        $_SESSION['user'] = ['name' => $name, 'email' => $email, 'pass' => $pass];
        header('Location: success.php'); // Link: Redirect to success page
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Setup</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; }
        form { margin-bottom: 20px; }
        label { display: block; margin: 10px 0 5px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 8px; margin-bottom: 10px; }
        input[type="submit"] { background: #007bff; color: white; padding: 10px; border: none; cursor: pointer; width: 100%; }
        .error { color: red; margin: 10px 0; }
    </style>
</head>
<body>
    <h2>Account Setup</h2>
    <?php if (!empty($errors)): ?>
        <div class="error"><ul><?php foreach ($errors as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST" action="setup.php"> <!-- Link: Posts to self for processing -->
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

        <label for="email">Gmail:</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label for="pass">Password:</label>
        <input type="password" id="pass" name="pass" required>

        <input type="submit" name="setup" value="Setup Account">
    </form>
</body>
</html>