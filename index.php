<?php
require_once 'session_config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'functions.php';
require_once 'connect.php';
require_once 'blade.php';


$search = trim($_GET['q'] ?? '');

$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);

$page = max(1, (int)($_GET['page'] ?? 1));

$perPage = 10;

// Build search and course filters
$where = [];
$params = [];

if ($search !== '') {
    $words = preg_split('/\s+/', $search);
    $wordConditions = [];

    foreach ($words as $index => $word) {
        $key = 'search' . $index;

        $wordConditions[] = "(
            r.Title LIKE :$key
            OR r.Description LIKE :$key
            OR r.ResourceType LIKE :$key
        )";

        $params[$key] = '%' . $word . '%';
    }

    $where[] = '(' . implode(' OR ', $wordConditions) . ')';
}

if ($courseId !== false && $courseId !== null) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = '
    FROM Resource r
    INNER JOIN Course c
        ON r.CourseID = c.CourseID
';

// Count matching resources
$countStmt = $pdo->prepare(
    'SELECT COUNT(*) ' . $fromSql . $whereSql
);

$countStmt->execute($params);

$totalRecords = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Get resources for current page
$sql = '
    SELECT
        r.ResourceID,
        r.Title,
        r.Description,
        r.ResourceType,
        r.ResourceLink,
        r.ThumbnailFile,
        c.CourseName
    ' . $fromSql . $whereSql . '
    ORDER BY r.ResourceID DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

// Get courses for dropdown
$courseStmt = $pdo->query(
    'SELECT CourseID, CourseName FROM Course ORDER BY CourseName'
);

$courses = $courseStmt->fetchAll();


$featuredCourses = [
    [
        "title" => "Physics",
        "description" => "Understand motion, energy, forces and the laws of nature.",
        "image" => "Images/physicslab.png",
        "alt" => "Physics Course",
        "link" => "https://www.collegenp.com/study-material/neb-grade-11-physics-book",
        "category" => [
            "Subject" => "Science",
            "Level" => "Beginner",
            "Length" => 12
        ]
    ],
    [
        "title" => "Chemistry",
        "description" => "Learn about elements, compounds, chemical reactions and experiments.",
        "image" => "Images/Chemistry Lab.png",
        "alt" => "Chemistry Course",
        "link" => "https://www.collegenp.com/study-material/neb-grade-11-chemistry-book",
        "category" => [
            "Subject" => "Science",
            "Level" => "Beginner",
            "Length" => 12
        ]
    ],
    [
        "title" => "Biology",
        "description" => "Discover living organisms, cells, plants and the human body.",
        "image" => "Images/Biology Lab.png",
        "alt" => "Biology and plant science",
        "link" => "https://www.collegenp.com/study-material/neb-grade-11-biology-book",
        "category" => [
            "Subject" => "Science",
            "Level" => "Beginner",
            "Length" => 12
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Learn programming, computer systems and modern technologies.",
        "image" => "Images/Computer Lab.png",
        "alt" => "Computer and programming workspace",
        "link" => "https://readersnepal.com/e-notes/neb-new-course-class-11/computer-science-2/948",
        "category" => [
            "Subject" => "Technology",
            "Level" => "Advanced",
            "Length" => 6
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
$username = $_SESSION['username'] ?? '';


echo $blade->run('home', [
    'username' => $username,
    'featuredCourses' => $featuredCourses,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks' => $totalWeeks,
    'search' => $search,
    'courseId' => $courseId,
    'courses' => $courses,
    'resources' => $resources,
    'page' => $page,
    'totalPages' => $totalPages
]);
