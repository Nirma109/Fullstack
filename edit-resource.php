

<?php
require_once 'auth_check.php';
require_once 'connect.php';

$message = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die('Invalid Resource ID.');
}

// Get existing resource
$stmt = $pdo->prepare(
    'SELECT * FROM Resource WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    die('Resource not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['Title'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $resourceType = trim($_POST['ResourceType'] ?? '');
    $resourceLink = trim($_POST['ResourceLink'] ?? '');

    $courseID = filter_var(
        $_POST['CourseID'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Keep the old thumbnail unless a new one is uploaded
    $thumbnailFile = $resource['ThumbnailFile'];
    $newThumbnailFile = null;
    $valid = true;

    if ($title === '' || $resourceType === '' || !$courseID || $courseID < 1) {
        $message = 'Please complete all required fields correctly.';
        $valid = false;
    }

    // Check new image upload
    if (
        $valid &&
        isset($_FILES['ThumbnailFile']) &&
        $_FILES['ThumbnailFile']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['ThumbnailFile']['error'] !== UPLOAD_ERR_OK) {
            $message = 'Image upload failed.';
            $valid = false;

        } elseif ($_FILES['ThumbnailFile']['size'] > 2 * 1024 * 1024) {
            $message = 'Image must be smaller than 2 MB.';
            $valid = false;

        } else {

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $fileType = $finfo->file($_FILES['ThumbnailFile']['tmp_name']);

            if (!isset($allowedTypes[$fileType])) {
                $message = 'Only JPG, PNG and WEBP images are allowed.';
                $valid = false;

            } else {

                $newThumbnailFile = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$fileType];

                $uploadPath = __DIR__ . '/uploads/' . $newThumbnailFile;

                if (move_uploaded_file(
                    $_FILES['ThumbnailFile']['tmp_name'],
                    $uploadPath
                )) {
                    $thumbnailFile = $newThumbnailFile;
                } else {
                    $message = 'Could not save the uploaded image.';
                    $valid = false;
                }
            }
        }
    }

    if ($valid) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET Title = :title,
                     Description = :description,
                     ResourceType = :type,
                     ResourceLink = :link,
                     CourseID = :courseID,
                     ThumbnailFile = :thumbnail
                 WHERE ResourceID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'type' => $resourceType,
                'link' => $resourceLink,
                'courseID' => $courseID,
                'thumbnail' => $thumbnailFile,
                'id' => $id
            ]);

            // Delete the previous image after successful update
            if (
                $newThumbnailFile !== null &&
                !empty($resource['ThumbnailFile'])
            ) {
                $oldImagePath = __DIR__ . '/uploads/' .
                    basename($resource['ThumbnailFile']);

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove the new image if the database update fails
            if ($newThumbnailFile !== null) {
                $newImagePath = __DIR__ . '/uploads/' . $newThumbnailFile;

                if (is_file($newImagePath)) {
                    unlink($newImagePath);
                }
            }

            error_log($e->getMessage());
            $message = 'Could not update the resource.';
        }
    }
}

// Fetch courses for dropdown
$courseStmt = $pdo->query(
    'SELECT CourseID, CourseName FROM Course ORDER BY CourseName ASC'
);

$courses = $courseStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource</title>
</head>
<body>

    <h1>Edit Resource</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST" enctype="multipart/form-data">

        <label>Resource Title:</label>
        <input type="text" name="Title"
               value="<?= htmlspecialchars($resource['Title']) ?>"
               required>

        <br><br>

        <label>Description:</label>
        <textarea name="Description"><?= htmlspecialchars($resource['Description'] ?? '') ?></textarea>

        <br><br>

        <label>Resource Type:</label>
        <select name="ResourceType" required>

            <?php
            $types = [
                'Lecture Notes',
                'Practice Exercises',
                'Online Tutorials',
                'Study Material'
            ];

            foreach ($types as $type):
            ?>
                <option value="<?= htmlspecialchars($type) ?>"
                    <?= $resource['ResourceType'] === $type ? 'selected' : '' ?>>
                    <?= htmlspecialchars($type) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Resource Link:</label>
        <input type="url" name="ResourceLink"
               value="<?= htmlspecialchars($resource['ResourceLink'] ?? '') ?>">

        <br><br>

        <label>New Thumbnail Image:</label>
        <input type="file" name="ThumbnailFile"
               accept="image/jpeg,image/png,image/webp">

        <br><br>

        <label>Course:</label>
        <select name="CourseID" required>

            <?php foreach ($courses as $course): ?>
                <option value="<?= (int)$course['CourseID'] ?>"
                    <?= $resource['CourseID'] == $course['CourseID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($course['CourseName']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Update Resource</button>

    </form>

    <p><a href="index.php">Back to Homepage</a></p>

</body>
</html>
