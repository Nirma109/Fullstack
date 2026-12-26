<?php
require_once 'auth_check.php';
require_once 'connect.php';
require_once 'blade.php';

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
echo $blade->run('add-resource', [
    'message' => $message,
    'courses' => $courses
]);