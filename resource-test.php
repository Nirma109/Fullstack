<?php
require_once 'auth_check.php';
require_once 'connect.php';

$stmt = $pdo->prepare(
    'SELECT
        r.ResourceID,
        r.Title,
        r.Description,
        r.ResourceType,
        r.ResourceLink,
        r.ThumbnailFile,
        c.CourseName
    FROM Resource r
    INNER JOIN Course c
        ON r.CourseID = c.CourseID
    ORDER BY r.ResourceID DESC'
);

$stmt->execute();

$resources = $stmt->fetchAll();

echo '<pre>';
print_r($resources);
echo '</pre>';
?>