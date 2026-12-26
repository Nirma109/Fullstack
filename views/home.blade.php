@extends('layout')

@section('title', 'Student Platform | Learning Resources')

@section('content')

<main id="home">

    <!-- Original Hero Section -->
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
            <img src="Images/image1.png"
                 alt="Students studying and learning together">
            <figcaption>
                Knowledge is the key to a better future.
            </figcaption>
        </figure>
    </section>

    <div class="content-layout">

        <div class="main-content">

            <!-- Popular Courses -->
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

                    @forelse ($featuredCourses as $course)

                        <article class="course-card">

                            <img src="{{ $course['image'] }}"
                                 alt="{{ $course['alt'] }}">

                            <div class="card-content">

                                <span class="course-tag">
                                    {{ $course['category']['Subject'] }}
                                </span>

                                <h3>{{ $course['title'] }}</h3>

                                <p>{{ $course['description'] }}</p>

                                <p>
                                    Level: {{ $course['category']['Level'] }}
                                </p>

                                <p>
                                    Duration:
                                    {{ formatDuration($course['category']['Length']) }}
                                </p>

                                <a href="{{ $course['link'] }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Explore Course &rarr;
                                </a>

                            </div>
                        </article>

                    @empty
                        <p>No courses available.</p>
                    @endforelse

                </div>
            </section>

            <!-- Beginner Courses -->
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

                    @forelse ($beginnerCourses as $course)

                        <article class="course-card">

                            <img src="{{ $course['image'] }}"
                                 alt="{{ $course['alt'] }}">

                            <div class="card-content">

                                <span class="course-tag">
                                    {{ $course['category']['Subject'] }}
                                </span>

                                <h3>{{ $course['title'] }}</h3>

                                <p>{{ $course['description'] }}</p>

                                <p>
                                    Duration:
                                    {{ formatDuration($course['category']['Length']) }}
                                </p>

                            </div>
                        </article>

                    @empty
                        <p>No beginner courses available.</p>
                    @endforelse

                </div>
            </section>

            <!-- Course Summary -->
            <section id="course-summary" class="page-section">

                <div class="section-heading">
                    <p class="head">COURSE INFORMATION</p>
                    <h2>Course at a Glance</h2>
                    <p>Check the duration of each available course.</p>
                </div>

                <ul>
                    @forelse ($courseSummaries as $summary)
                        <li>{{ $summary }}</li>
                    @empty
                        <li>No course summaries available.</li>
                    @endforelse
                </ul>

            </section>

            <!-- Total Study Time -->
            <section id="study-time" class="page-section">

                <div class="section-heading">
                    <p class="head">STUDY DURATION</p>
                    <h2>Total Study Time</h2>
                </div>

                <p>
                    Total duration of all featured courses:
                    <strong>{{ $totalWeeks }} weeks</strong>
                </p>

            </section>

            <!-- Learning Resources -->
            <section id="resources" class="page-section">

                <div class="section-heading">
                    <p class="head">KEEP PRACTISING</p>
                    <h2>Study Resources</h2>
                    <p>
                        Find helpful materials to make your study routine
                        easier and more effective.
                    </p>
                </div>

                <!-- Search and Filter -->
                <form method="GET" action="index.php"
                      class="filter-form">

                    <input
                        type="text"
                        name="q"
                        placeholder="Search resources..."
                        value="{{ $search }}"
                    >

                    <select name="course">
                        <option value="">All Courses</option>

                        @foreach ($courses as $course)
                            <option
                                value="{{ $course['CourseID'] }}"
                                {{ (string)$courseId === (string)$course['CourseID'] ? 'selected' : '' }}
                            >
                                {{ $course['CourseName'] }}
                            </option>
                        @endforeach

                    </select>

                    <button type="submit">Search / Filter</button>
                    <a href="index.php">Reset</a>

                </form>

                <!-- Database Resources -->
                <div class="resource-grid">

                    @forelse ($resources as $resource)

                        <article class="resource-card">

                            @if (!empty($resource['ThumbnailFile']))
                                <img
                                    src="uploads/{{ $resource['ThumbnailFile'] }}"
                                    alt="{{ $resource['Title'] }}"
                                    class="resource-thumbnail"
                                >
                            @endif

                            <div class="resource-icon">
                                {{ $resource['ResourceID'] }}
                            </div>

                            <h3>{{ $resource['Title'] }}</h3>

                            <p>
                                {{ $resource['Description'] ?? '' }}
                            </p>

                            <p>
                                <strong>Type:</strong>
                                {{ $resource['ResourceType'] }}
                            </p>

                            <p>
                                <strong>Course:</strong>
                                {{ $resource['CourseName'] }}
                            </p>

                            <a href="{{ $resource['ResourceLink'] }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                View Resource
                            </a>

                            <div class="resource-actions">

                                <a href="edit-resource.php?id={{ $resource['ResourceID'] }}"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form action="delete-resource.php"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to delete this resource?');">

                                    <input type="hidden"
                                           name="ResourceID"
                                           value="{{ $resource['ResourceID'] }}">

                                    <button type="submit"
                                            class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </article>

                    @empty
                        <p>No resources found.</p>
                    @endforelse

                </div>

                <!-- Pagination -->
                @if ($totalPages > 1)

                    <div class="pagination">

                        @for ($i = 1; $i <= $totalPages; $i++)

                            <a
                                href="?q={{ urlencode($search) }}&course={{ urlencode((string)($courseId ?: '')) }}&page={{ $i }}"
                                class="{{ $i === $page ? 'active' : '' }}"
                            >
                                {{ $i }}
                            </a>

                        @endfor

                    </div>

                @endif

                <!-- Useful Websites -->
                <div class="resource-links">

                    <h3>Useful Learning Websites</h3>

                    <ul>
                        <li>
                            <a href="https://www.w3schools.com/"
                               target="_blank"
                               rel="noopener noreferrer">
                                W3Schools
                            </a>
                        </li>

                        <li>
                            <a href="https://developer.mozilla.org/en-US/"
                               target="_blank"
                               rel="noopener noreferrer">
                                MDN Web Docs
                            </a>
                        </li>

                        <li>
                            <a href="https://www.khanacademy.org/"
                               target="_blank"
                               rel="noopener noreferrer">
                                Khan Academy
                            </a>
                        </li>

                        <li>
                            <a href="https://www.coursera.org/"
                               target="_blank"
                               rel="noopener noreferrer">
                                Coursera
                            </a>
                        </li>
                    </ul>

                </div>

            </section>

            <!-- Academic Support -->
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

            <!-- Media Library -->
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
                            <source src="Media/video.mp4"
                                    type="video/mp4">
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
                            <source src="Media/audio.mp3"
                                    type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>

                        <p>
                            Listen to audio lessons while reviewing
                            your study notes.
                        </p>

                    </article>

                </div>

            </section>

            <!-- About Us -->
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

            <!-- Contact -->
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

        <!-- Original Sidebar -->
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

@endsection
