
<?php
require_once 'auth_check.php';
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'ResourceID', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get the thumbnail filename before deleting the resource
$stmt = $pdo->prepare(
    'SELECT ThumbnailFile FROM Resource WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if ($resource) {

    $stmt = $pdo->prepare(
        'DELETE FROM Resource WHERE ResourceID = :id'
    );

    $stmt->execute(['id' => $id]);

    // Delete the thumbnail after successful database deletion
    if ($stmt->rowCount() > 0 && !empty($resource['ThumbnailFile'])) {

        $imagePath = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }
}

header('Location: index.php');
exit;
