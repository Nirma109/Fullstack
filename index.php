

<?php
require_once 'functions.php';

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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Platform | Learning Resources</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">

        <a class="logo" href="#home">
            <img src="Images/image.png" width="150" alt="LearnBright logo">
        </a>

        <nav aria-label="Main navigation">
            <a href="#home">Home</a>
            <a href="#about">About Us</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#academic">Academic Support</a>
            <a href="#media">Media Library</a>
            <a href="#contact">Contact</a>
        </nav>

    </header>


    <main id="home">

        <!-- Hero Section -->

        <section class="hero">

            <div class="hero-content">

                <p class="head">LEARN . EXPLORE . GROW</p>

                <h1>Your Learning Journey Starts Here.</h1>

                <p class="hero-description">
                    Discover new subjects, improve your knowledge and develop
                    useful skills. Everything you need for learning is
                    available in one place.
                </p>

                <div class="hero-buttons">
                    <a class="primary-link" href="#courses">Explore Courses</a>
                    <a class="secondary-link" href="#about">Learn More</a>
                </div>

                <div class="hero-info">

                    <div>
                        <h3>Learn</h3>
                        <p>At your own pace</p>
                    </div>

                    <div>
                        <h3>Explore</h3>
                        <p>New opportunities</p>
                    </div>

                    <div>
                        <h3>Grow</h3>
                        <p>Build your future</p>
                    </div>

                </div>

            </div>

            <figure class="hero-figure">
                <img src="Images/image1.png" alt="Students studying and learning together">
                <figcaption>Knowledge is the key to a better future.</figcaption>
            </figure>

        </section>

        <div class="content-layout">

            <div class="main-content">


                <!-- Featured Courses: foreach loop -->

                <section id="courses" class="page-section">

                    <div class="section-heading">
                        <p class="head">START LEARNING</p>
                        <h2>Popular Courses</h2>
                        <p>
                            Explore different subjects and improve your knowledge
                            with useful learning materials.
                        </p>
                    </div>

                    <div class="course-grid">

                        <?php foreach ($featuredCourses as $course): ?>

                            <article class="course-card">

                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >

                                <div class="card-content">

                                    <span class="course-tag">
                                        <?= htmlspecialchars($course["category"]["Subject"]) ?>
                                    </span>

                                    <h3>
                                        <?= htmlspecialchars($course["title"]) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course["description"]) ?>
                                    </p>

                                    <p>
                                        Level:
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    </p>

                                    <p>
                                        Duration:
                                        <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                                    </p>

                                    <a
                                        href="<?= htmlspecialchars($course["link"]) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Explore Course &rarr;
                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <section id="beginner-courses" class="page-section">

                    <div class="section-heading">
                        <p class="head">START WITH THE BASICS</p>
                        <h2>Beginner Courses</h2>
                        <p>
                            Explore courses suitable for students
                            who are starting their learning journey.
                        </p>
                    </div>

                    <div class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="course-card">

                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >

                                <div class="card-content">

                                    <span class="course-tag">
                                        <?= htmlspecialchars($course["category"]["Subject"]) ?>
                                    </span>

                                    <h3>
                                        <?= htmlspecialchars($course["title"]) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course["description"]) ?>
                                    </p>

                                    <p>
                                        Duration:
                                        <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                                    </p>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <section id="course-summary" class="page-section">

                    <div class="section-heading">
                        <p class="head">COURSE INFORMATION</p>
                        <h2>Course at a Glance</h2>
                        <p>
                            Check the duration of each available course.
                        </p>
                    </div>

                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>

                </section>


                <!-- Total Study Time: array_reduce -->

                <section id="study-time" class="page-section">

                    <div class="section-heading">
                        <p class="head">STUDY DURATION</p>
                        <h2>Total Study Time</h2>
                    </div>

                    <p>
                        Total duration of all featured courses:
                        <strong><?= $totalWeeks ?> weeks</strong>
                    </p>

                </section>

                <section id="resources" class="page-section">

                    <div class="section-heading">
                        <p class="head">KEEP PRACTISING</p>
                        <h2>Study Resources</h2>
                        <p>
                            Find helpful materials to make your study routine
                            easier and more effective.
                        </p>
                    </div>

                    <div class="resource-grid">

                        <article class="resource-card">
                            <div class="resource-icon">01</div>
                            <h3>Lecture Notes</h3>
                            <p>Review important concepts and classroom topics.</p>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon">02</div>
                            <h3>Practice Exercises</h3>
                            <p>Test your understanding by solving practice questions.</p>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon">03</div>
                            <h3>Online Tutorials</h3>
                            <p>Learn new topics through educational websites.</p>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon">04</div>
                            <h3>Study Materials</h3>
                            <p>Access useful reference books and learning documents.</p>
                        </article>

                    </div>

                    <div class="resource-links">

                        <h3>Useful Learning Websites</h3>

                        <ul>
                            <li>
                                <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a>
                            </li>

                            <li>
                                <a href="https://developer.mozilla.org/en-US/" target="_blank" rel="noopener noreferrer">MDN Web Docs</a>
                            </li>

                            <li>
                                <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Khan Academy</a>
                            </li>

                            <li>
                                <a href="https://www.coursera.org/" target="_blank" rel="noopener noreferrer">Coursera</a>
                            </li>
                        </ul>

                    </div>

                </section>

                <section id="academic" class="page-section">

                    <div class="section-heading">
                        <p class="head">WE ARE HERE TO HELP</p>
                        <h2>Academic Support</h2>
                        <p>
                            Develop better learning habits and make your
                            academic journey successful.
                        </p>
                    </div>

                    <div class="support-box">

                        <article>
                            <h3>Study Planning</h3>
                            <p>
                                Create a weekly timetable and organise your
                                subjects according to your priorities.
                            </p>
                        </article>

                        <article>
                            <h3>Exam Preparation</h3>
                            <p>
                                Revise important topics, solve practice questions
                                and prepare before examination day.
                            </p>
                        </article>

                        <article>
                            <h3>Learning Guidance</h3>
                            <p>
                                Use online resources and tutorials whenever
                                you need additional help understanding a topic.
                            </p>
                        </article>

                    </div>

                </section>

                <section id="media" class="page-section">

                    <div class="section-heading">
                        <p class="head">LEARN IN DIFFERENT WAYS</p>
                        <h2>Media Library</h2>
                        <p>
                            Watch videos and listen to audio lessons to make
                            learning more interesting.
                        </p>
                    </div>

                    <div class="media-grid">

                        <article class="media-card">

                            <h3>Video Learning</h3>

                            <video controls preload="metadata">
                                <source src="Media/video.mp4" type="video/mp4">
                                Your browser does not support the video element.
                            </video>

                            <p>
                                Watch educational videos and understand
                                topics visually.
                            </p>

                        </article>

                        <article class="media-card">

                            <h3>Audio Learning</h3>

                            <audio controls preload="metadata">
                                <source src="Media/audio.mp3" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>

                            <p>
                                Listen to audio lessons while reviewing
                                your study notes.
                            </p>

                        </article>

                    </div>

                </section>

                <section id="about" class="page-section about-section">

                    <div class="section-heading">
                        <p class="head">GET TO KNOW US</p>
                        <h2>About LearnBright</h2>
                    </div>

                    <p>
                        LearnBright is a student learning resource platform
                        designed to make education easier and more accessible.
                        Our aim is to bring useful courses, study materials,
                        tutorials and multimedia lessons together in one place.
                    </p>

                    <p>
                        Whether you want to understand a difficult topic
                        or explore something new, this platform provides
                        a starting point for your learning journey.
                    </p>

                </section>

                <section id="contact" class="page-section contact-section">

                    <div class="section-heading">
                        <p class="head">GET IN TOUCH</p>
                        <h2>Contact Us</h2>
                        <p>
                            Have a question or suggestion?
                            Feel free to contact us.
                        </p>
                    </div>

                    <div class="contact-box">

                        <p>
                            <strong>Email:</strong>
                            learnbright@gmail.com
                        </p>

                        <p>
                            <strong>Platform:</strong>
                            Student Learning Resource Platform
                        </p>

                        <p>
                            <strong>Purpose:</strong>
                            Learning and Academic Support
                        </p>

                    </div>

                </section>

            </div>

            <aside class="sidebar">

                <section class="sidebar-card">

                    <h2>Announcements</h2>

                    <article class="announcement">
                        <span class="date">IMPORTANT</span>
                        <h3>New Learning Resources</h3>
                        <p>
                            Explore the available courses and educational websites.
                        </p>
                    </article>

                    <article class="announcement">
                        <span class="date">REMINDER</span>
                        <h3>Keep Practising</h3>
                        <p>
                            Make time every week to review your notes
                            and complete exercises.
                        </p>
                    </article>

                    <article class="announcement">
                        <span class="date">STUDY TIP</span>
                        <h3>Learning Something New</h3>
                        <p>
                            Try exploring a new topic and developing a useful skill.
                        </p>
                    </article>

                </section>


                <section class="sidebar-card">

                    <h2>Study Tips</h2>

                    <ul class="tips-list">
                        <li>Create a study timetable.</li>
                        <li>Take short breaks.</li>
                        <li>Practice what you learn.</li>
                        <li>Review your notes regularly.</li>
                        <li>Avoid distractions while studying.</li>
                    </ul>

                </section>


                <section class="sidebar-card quote-card">

                    <h2>Daily Motivation</h2>

                    <p>
                        "The beautiful thing about learning is that nobody
                        can take it away from you."
                    </p>

                </section>


                <section class="sidebar-card">

                    <h2>Quick Links</h2>

                    <ul class="quick-links">
                        <li><a href="#courses">Browse Courses</a></li>
                        <li><a href="#resources">Study Resources</a></li>
                        <li><a href="#academic">Academic Support</a></li>
                        <li><a href="#media">Media Library</a></li>
                    </ul>

                </section>

            </aside>

        </div>

    </main>

    <footer class="footer">

        <div class="footer-content">

            <div class="footer-about">

                <a href="#home" class="logo footer-logo">
                    <span>LearnBright<span class="logo-light">Hub</span></span>
                </a>

                <p>
                    Making learning simple, accessible and enjoyable
                    for every student.
                </p>

            </div>


            <div class="footer-links">

                <h3>Quick Navigation</h3>

                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#about">About</a>

            </div>


            <div class="footer-links">

                <h3>Explore More</h3>

                <a href="#academic">Academic Support</a>
                <a href="#media">Media Library</a>
                <a href="#contact">Contact Us</a>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                &copy; <?= date("Y") ?> LearnBright. All rights reserved.
            </p>

            <a href="#home">Back to Top &uarr;</a>

        </div>

    </footer>

</body>
</html>
