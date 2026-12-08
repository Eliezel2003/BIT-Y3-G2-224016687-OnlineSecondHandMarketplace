<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Server-side validation

    if (strlen($username) < 3 || strlen($username) > 100) {
        $errors[] = 'Username must contain 3 to 100 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {

        try {

            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
                    (username, email, password_hash, role)
                    VALUES (:username, :email, :password_hash, 'buyer')";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password_hash' => $password_hash
            ]);

            header('Location: login.php?registered=1');
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $errors[] = 'This email address is already registered.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="auth-container">

    <h1>Create Your Account</h1>

    <p>Join SecondLife Marketplace today.</p>

    <?php foreach ($errors as $error): ?>

        <p class="error">
            <?= e($error) ?>
        </p>

    <?php endforeach; ?>

    <form method="POST" action="register.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>Username</label>

        <input
            type="text"
            name="username"
            value="<?= e($username) ?>"
            required
            minlength="3"
            maxlength="100"
        >

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="<?= e($email) ?>"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
            minlength="8"
        >

        <label>Confirm Password</label>

        <input
            type="password"
            name="confirm_password"
            required
            minlength="8"
        >

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

</div>

</body>
</html>