<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . appBasePath() . '/index.php');
    exit;
}

$name = '';
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $error = 'Name is required.';
    } elseif (strlen($name) < 2 || strlen($name) > 50) {
        $error = 'Name must be between 2 and 50 characters.';
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
        $error = 'Only letters, hyphens, apostrophes, and spaces are allowed.';
    } elseif ($email === '') {
        $error = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif ($password === '') {
        $error = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif (
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        $error = 'Password must include at least one uppercase letter, one lowercase letter, and one number.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $conn = connectDB();

            $stmt = $conn->prepare('SELECT user_id FROM users WHERE user_email = ?');
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $error = 'An account with this email already exists.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare(
                    'INSERT INTO users (user_name, user_email, password_hash, user_role)
                     VALUES (?, ?, ?, ?)'
                );

                $stmt->execute([$name, $email, $passwordHash, 'user']);

                setFlash('Your account was created successfully. Please log in.');

                header('Location: ' . appBasePath() . '/login.php');
                exit;
            }
        } catch (PDOException $exception) {
            $error = 'Unable to create your account. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - EConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="container">
    <?php if ($error !== ''): ?>
        <div class="error-box"><?= e($error) ?></div>
    <?php endif; ?>

    <section class="panel">
        <h1>Create Account</h1>
        <form method="POST" action="register.php">
            <label for="name">Customer Name</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" minlength="2" maxlength="50" required>

            <label for="email">Customer Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password" required>

            <button type="submit">Create Account</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
        <p><a href="index.php">Back to events</a></p>
    </section>
</main>
</body>
</html>
