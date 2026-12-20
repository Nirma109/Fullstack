
<?php
require_once 'session_config.php';
require_once 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';

    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';

    } else {

        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'Username already exists.';

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | LearnBright</title>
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

            <h1>Start Your Learning Journey!</h1>

            <p>
                Create your LearnBright account and discover
                new opportunities to learn, explore and grow.
                Access useful courses and learning resources
                all in one place.
            </p>

            <p class="auth-highlight">
                Learn. Explore. Grow.
            </p>

        </section>

        <!-- Right registration form -->
        <section class="auth-card">

            <h2>Create Your Account</h2>

            <p class="auth-subtitle">
                Join LearnBright and begin your learning journey today.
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
                    placeholder="Choose a username"
                    required
                >

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password (minimum 8 characters)"
                    required
                >

                <button type="submit">Create Account</button>

            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </section>

    </main>

</body>
</html>

