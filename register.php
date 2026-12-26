<?php
require_once 'session_config.php';
require_once 'connect.php';
require_once 'blade.php';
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

echo $blade->run('register', [
    'error' => $error
]);