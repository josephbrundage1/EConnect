<?php
require_once_ __DIR__.'/includes/functions.php'
require_once_ __DIR__.'/includes/auth.php'

if(isLoggedIn()){
    if($user['role'] == 'admin'){
        header('Location: admin/index.php');
        exit;
    }
    else(
        header('Location: event.php');
        exit;
    )
    
}

$email = '';
$error = '';
$conn = connectDB();

// TODO: Build the login form and processing here.
// 1. Start the session.
// 2. Read the submitted email and password.
// 3. Find the account using a prepared PDO statement.
// 4. Verify the password with password_verify().
// 5. Store the user's ID and role in the session.
// 6. Redirect to the event list or the admin area.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = findUser($conn,$email);
    

    if($user !== null){
        if(password_verify($password,$user['password_hash'])){
            loginUser($user);
            $temp = $_SESSION['intended_url'] ?? 'event.php';
            $_SESSION['intended_url'] = '';
            header('Location: '.($temp));
            exit;
        }
        else{
            $error = 'Invalid email or password';
        }
    }
    else{
            $error = 'Invalid email or password';
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - EConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Login</h1>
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
    </section>
</main>
</body>
</html>
