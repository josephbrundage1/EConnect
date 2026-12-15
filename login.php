<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    if (currentUser()['role'] === 'admin') {
        header('Location: ' . appBasePath() . '/admin/index.php');
    } else {
        header('Location: ' . appBasePath() . '/index.php');
    }
    exit;
}

$email = '';
$error = '';
$message = getFlash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    try {
        $conn = connectDB();
        $user = findUser($conn, $email);

        if ($user !== null && password_verify($password, $user['password_hash'])) {
            loginUser($user);

            $intendedUrl = $_SESSION['intended_url'] ?? '';
            unset($_SESSION['intended_url']);

            $basePath = appBasePath();
            $adminPath = $basePath . '/admin/';

            if ($user['user_role'] === 'admin') {
                $defaultUrl = $basePath . '/admin/index.php';
            } else {
                $defaultUrl = $basePath . '/index.php';
            }

            if (
                $intendedUrl !== '' &&
                strpos($intendedUrl, '/') === 0 &&
                strpos($intendedUrl, '//') !== 0 &&
                strpos($intendedUrl, '://') === false &&
                strpos($intendedUrl, $basePath . '/') === 0 &&
                ($user['user_role'] === 'admin' || strpos($intendedUrl, $adminPath) !== 0)
            ) {
                header('Location: ' . $intendedUrl);
            } else {
                header('Location: ' . $defaultUrl);
            }

            exit;
        }

        $error = 'Invalid email or password';
    } catch (PDOException $exception) {
        $error = 'Unable to log in. Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Login</h1>
        <?php if ($message): ?>
            <p class="notice"><?= e($message) ?></p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="error-box"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                autocomplete="username"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">Sign In</button>
        </form>
        <p>Don't have an account? <a href="register.php">Create Account</a></p>
        <p><a href="index.php">Back to events</a></p>
    </section>
</main>
</body>
</html>
