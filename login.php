
<?php
require_once 'session_config.php';
require_once 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, username, password FROM users WHERE username = ?'
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    } else {
        $error = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | LearnBright</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <main class="auth-container">

        <!-- Left welcome section -->
        <section class="auth-intro">

            <a href="index.php" class="auth-brand">
                Learn<span>Bright</span>
            </a>

            <h1>Welcome Back!</h1>

            <p>
                Continue your learning journey with LearnBright.
                Explore courses, access learning resources and
                develop new skills for your future.
            </p>

            <p class="auth-highlight">
                Learn. Explore. Grow.
            </p>

        </section>

        <!-- Right login form -->
        <section class="auth-card">

            <h2>Login to Your Account</h2>

            <p class="auth-subtitle">
                Enter your details below to continue learning.
            </p>

            <?php if ($error): ?>
                <p class="auth-error">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <form method="POST" class="auth-form">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    required
                >

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <button type="submit">Login</button>

            </form>

            <p class="auth-switch">
                Don't have an account?
                <a href="register.php">Create an account</a>
            </p>

        </section>

    </main>

</body>
</html>

</html>
