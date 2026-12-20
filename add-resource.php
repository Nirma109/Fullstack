

<?php
require_once 'auth_check.php';
require_once 'connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['Title'] ?? '');
    $description = trim($_POST['Description'] ?? '');
    $resourceType = trim($_POST['ResourceType'] ?? '');
    $resourceLink = trim($_POST['ResourceLink'] ?? '');
    $courseID = $_POST['CourseID'] ?? '';
    $otherCourse = trim($_POST['OtherCourse'] ?? '');

    $thumbnailFile = null;
    $uploadValid = true;

    // Check required fields
    if ($title === '' || $resourceType === '') {
        $message = 'Please fill in all required fields.';
        $uploadValid = false;
    }

    // Check course selection
    if ($uploadValid && $otherCourse === '') {
        $courseID = filter_var($courseID, FILTER_VALIDATE_INT);

        if (!$courseID || $courseID < 1) {
            $message = 'Please select a course or enter a new course.';
            $uploadValid = false;
        }
    }

    // Validate thumbnail upload
    if (
        $uploadValid &&
        isset($_FILES['ThumbnailFile']) &&
        $_FILES['ThumbnailFile']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['ThumbnailFile']['error'] !== UPLOAD_ERR_OK) {
            $message = 'Image upload failed.';
            $uploadValid = false;

        } elseif ($_FILES['ThumbnailFile']['size'] > 2 * 1024 * 1024) {
            $message = 'Image must be smaller than 2 MB.';
            $uploadValid = false;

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
                $uploadValid = false;

            } else {

                $thumbnailFile = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$fileType];

                $uploadPath = __DIR__ . '/uploads/' . $thumbnailFile;

                if (!move_uploaded_file(
                    $_FILES['ThumbnailFile']['tmp_name'],
                    $uploadPath
                )) {
                    $thumbnailFile = null;
                    $message = 'Could not save the uploaded image.';
                    $uploadValid = false;
                }
            }
        }
    }

    // Insert course and resource
    if ($uploadValid) {

        try {

            $pdo->beginTransaction();

            // Add a new course if entered
            if ($otherCourse !== '') {

                $courseStmt = $pdo->prepare(
                    'INSERT INTO Course (CourseName)
                     VALUES (:name)'
                );

                $courseStmt->execute([
                    'name' => $otherCourse
                ]);

                $courseID = $pdo->lastInsertId();
            }

            // Insert resource into Resource table
            $stmt = $pdo->prepare(
                'INSERT INTO Resource
                (Title, Description, ResourceType, ResourceLink, CourseID, ThumbnailFile)
                VALUES
                (:title, :description, :type, :link, :courseID, :thumbnail)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'type' => $resourceType,
                'link' => $resourceLink,
                'courseID' => $courseID,
                'thumbnail' => $thumbnailFile
            ]);

            $pdo->commit();

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($thumbnailFile !== null) {
                $uploadPath = __DIR__ . '/uploads/' . $thumbnailFile;

                if (is_file($uploadPath)) {
                    unlink($uploadPath);
                }
            }

            error_log($e->getMessage());
            $message = 'Could not add the resource. Please check your database details.';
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
    <title>Add New Resource</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="add-resource-container">

    <h1>Add New Resource</h1>

    <p class="add-resource-message">
    <?= htmlspecialchars($message) ?>
</p>

    <form method="POST" enctype="multipart/form-data">

        <label>Resource Title:</label>
        <input type="text" name="Title" required>

        <br><br>

        <label>Description:</label>
        <textarea name="Description"></textarea>

        <br><br>

        <label>Resource Type:</label>
        <select name="ResourceType" required>
            <option value="">Select Type</option>
            <option value="Lecture Notes">Lecture Notes</option>
            <option value="Practice Exercises">Practice Exercises</option>
            <option value="Online Tutorials">Online Tutorials</option>
            <option value="Study Material">Study Material</option>
        </select>

        <br><br>

        <label>Resource Link:</label>
        <input type="url" name="ResourceLink">

        <br><br>

        <label>Thumbnail Image:</label>
        <input type="file" name="ThumbnailFile"
               accept="image/jpeg,image/png,image/webp">

        <br><br>

        <label>Existing Course:</label>
        <select name="CourseID">
            <option value="">Select Existing Course</option>

            <?php foreach ($courses as $course): ?>
                <option value="<?= (int)$course['CourseID'] ?>">
                    <?= htmlspecialchars($course['CourseName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Or Enter a New Course:</label>
        <input type="text" name="OtherCourse"
               placeholder="e.g. Biology, Mathematics">

        <br><br>

        <button type="submit">Add Resource</button>

    </form>

    <a href="index.php" class="back-home">Back to Homepage</a>

</body>
</html>
