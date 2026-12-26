
<?php

require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

/* GET COURSES FROM DATABASE */

$stmt = $pdo->prepare(
    "SELECT CourseID, CourseName, Description, Level, DurationWeeks
     FROM Courses
     ORDER BY CourseID"
);

$stmt->execute();
$databaseCourses = $stmt->fetchAll();

/* COURSE IMAGES */

$courseImages = [
    1 => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
    2 => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
    3 => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
    4 => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600"
];

/* PREPARE COURSES */

$featuredCourses = [];

foreach ($databaseCourses as $course) {
    $featuredCourses[] = [
        "title" => $course['CourseName'],
        "description" => $course['Description'] ?? '',
        "image" => $courseImages[$course['CourseID']]
            ?? "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Learning category: " . $course['CourseName'],
        "category" => [
            "Level" => $course['Level'],
            "Length" => $course['DurationWeeks'] . " weeks"
        ]
    ];
}

/* SEARCH, FILTER AND PAGINATION */

$search = trim($_GET['search'] ?? '');
$filterType = $_GET['type'] ?? '';

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page && $page > 0) ? $page : 1;

$perPage = 3;
$offset = ($page - 1) * $perPage;

$allowedTypes = ['Tutorial', 'Article', 'Video', 'Book', 'Other'];

if (!in_array($filterType, $allowedTypes, true)) {
    $filterType = '';
}

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(Resources.ResourceTitle LIKE :title
                 OR Resources.Description LIKE :description
                 OR Courses.CourseName LIKE :course)";

    $term = '%' . $search . '%';

    $params[':title'] = $term;
    $params[':description'] = $term;
    $params[':course'] = $term;
}

if ($filterType !== '') {
    $where[] = "Resources.ResourceType = :type";
    $params[':type'] = $filterType;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* COUNT RESOURCES */

$countSQL = "SELECT COUNT(*)
             FROM Resources
             INNER JOIN Courses
             ON Resources.CourseID = Courses.CourseID
             $whereSQL";

$stmt = $pdo->prepare($countSQL);
$stmt->execute($params);

$totalResources = (int) $stmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalResources / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

/* GET RESOURCES FOR CURRENT PAGE */

$sql = "SELECT Resources.*, Courses.CourseName
        FROM Resources
        INNER JOIN Courses
        ON Resources.CourseID = Courses.CourseID
        $whereSQL
        ORDER BY Resources.ResourceID DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSphere | Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- WEBSITE HEADER -->

<header class="header">

    <div class="logo">
        <span class="logo-icon">E</span>
        <h1>EduSphere</h1>
    </div>

    <nav class="navbar">
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <span>
                Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
            </span>

            <a href="logout.php">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php endif; ?>

    </nav>

</header>

<main>

    <!-- HERO SECTION -->

    <section class="hero" id="home">

        <div class="hero-content">

            <span class="tagline">LEARN • EXPLORE • GROW</span>

            <h2>
                Your Learning Journey
                Starts <span>Here.</span>
            </h2>

            <p>
                Discover useful study materials, online courses,
                tutorials and educational resources to improve
                your knowledge and skills.
            </p>

            <a href="#courses" class="primary-btn">
                Explore Courses →
            </a>

        </div>

        <figure class="hero-image">

            <img
                src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=900"
                alt="Students studying and working together with laptops">

            <figcaption>
                Learn something new every day.
            </figcaption>

        </figure>

    </section>

    <!-- LEARNING CATEGORIES -->

    <section class="categories" id="courses">

        <div class="section-heading">
            <span>EXPLORE YOUR INTERESTS</span>
            <h2>Popular Learning Categories</h2>
            <p>Choose a subject and start building your knowledge.</p>
        </div>

        <div class="category-grid">

            <?php foreach ($featuredCourses as $course): ?>

                <article class="category-card">

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>">

                    <div class="category-content">

                        <h3><?= htmlspecialchars($course["title"]) ?></h3>

                        <p><?= htmlspecialchars($course["description"]) ?></p>

                        <a href="#resources">Explore Resources →</a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- BEGINNER COURSES -->

        <div class="section-heading">
            <span>START YOUR JOURNEY</span>
            <h2>Beginner Courses</h2>
            <p>Courses designed for learners who are just getting started.</p>
        </div>

        <?php
        $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
        ?>

        <div class="category-grid">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="category-card">

                    <img
                        src="<?= htmlspecialchars($course["image"]) ?>"
                        alt="<?= htmlspecialchars($course["alt"]) ?>">

                    <div class="category-content">

                        <h3><?= htmlspecialchars($course["title"]) ?></h3>

                        <p><?= htmlspecialchars($course["description"]) ?></p>

                        <a href="#resources">Explore Resources →</a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- COURSE OVERVIEW -->

        <div class="section-heading">
            <span>COURSE OVERVIEW</span>
            <h2>Courses at a Glance</h2>
            <p>A quick overview of all available course durations.</p>
        </div>

        <?php
        $courseSummaries = getCourseSummaries($featuredCourses);
        ?>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li><?= htmlspecialchars($summary) ?></li>

            <?php endforeach; ?>

        </ul>

        <?php
        $totalWeeks = getTotalWeeks($featuredCourses);
        ?>

        <p>
            Total study time:
            <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
        </p>

    </section>

    <!-- LEARNING RESOURCES -->

    <section class="resources" id="resources">

        <div class="section-heading">

            <span>GROW YOUR KNOWLEDGE</span>
            <h2>Learning Resources</h2>
            <p>Explore useful materials to support your studies.</p>

            <?php if (isset($_SESSION['user_id'])): ?>

                <a href="add.php" class="primary-btn">
                    + Add New Resource
                </a>

            <?php endif; ?>

        </div>

        <!-- SEARCH AND FILTER FORM -->

        <form method="GET" action="index.php#resources"
              class="resource-search">

            <input
                type="text"
                name="search"
                placeholder="Search learning resources..."
                value="<?= htmlspecialchars($search) ?>">

            <select name="type">

                <option value="">All Resource Types</option>

                <?php foreach ($allowedTypes as $type): ?>

                    <option
                        value="<?= htmlspecialchars($type) ?>"
                        <?= $filterType === $type ? 'selected' : '' ?>>

                        <?= htmlspecialchars($type) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>
            <a href="index.php#resources">Clear</a>

        </form>

        <div class="resources-layout">

            <div class="resource-list">

                <?php if (count($resources) > 0): ?>

                    <?php foreach ($resources as $resource): ?>

                        <article class="resource-card">

                            <h3>
                                <?= htmlspecialchars($resource['ResourceTitle']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($resource['Description'] ?? '') ?>
                            </p>

                            <p>
                                <strong>Course:</strong>
                                <?= htmlspecialchars($resource['CourseName']) ?>
                            </p>

                            <p>
                                <strong>Type:</strong>
                                <?= htmlspecialchars($resource['ResourceType'] ?? 'Other') ?>
                            </p>

                            <?php if (!empty($resource['ResourceImage'])): ?>

                                <img
                                    src="uploads/<?= htmlspecialchars(basename($resource['ResourceImage'])) ?>"
                                    alt="<?= htmlspecialchars($resource['ResourceTitle']) ?>"
                                    style="max-width: 200px;">

                            <?php endif; ?>

                            <?php if (!empty($resource['ResourceURL'])): ?>

                                <a
                                    href="<?= htmlspecialchars($resource['ResourceURL']) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    Start Learning →

                                </a>

                            <?php endif; ?>

                            <?php if (isset($_SESSION['user_id'])): ?>

                                <p>
                                    <a href="edit.php?id=<?= (int)$resource['ResourceID'] ?>">
                                        Edit Resource
                                    </a>
                                </p>

                                <form
                                    method="POST"
                                    action="delete.php"
                                    onsubmit="return confirm('Are you sure you want to delete this resource?');">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$resource['ResourceID'] ?>">

                                    <button type="submit">
                                        Delete Resource
                                    </button>

                                </form>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>No learning resources found.</p>

                <?php endif; ?>

                <!-- PAGINATION -->

                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php if ($page > 1): ?>

                            <a href="?search=<?= urlencode($search) ?>&type=<?= urlencode($filterType) ?>&page=<?= $page - 1 ?>#resources">
                                ← Previous
                            </a>

                        <?php endif; ?>

                        <span>
                            Page <?= $page ?> of <?= $totalPages ?>
                        </span>

                        <?php if ($page < $totalPages): ?>

                            <a href="?search=<?= urlencode($search) ?>&type=<?= urlencode($filterType) ?>&page=<?= $page + 1 ?>#resources">
                                Next →
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

            <!-- RESOURCE SIDEBAR -->

            <aside class="resource-sidebar">

                <div class="sidebar-box">
                    <h3>📢 Announcements</h3>
                    <p>
                        New learning materials are being added regularly.
                        Check back for updates!
                    </p>
                </div>

                <div class="sidebar-box">

                    <h3>💡 Study Tips</h3>

                    <ul>
                        <li>Set a daily study goal.</li>
                        <li>Take short breaks.</li>
                        <li>Practise what you learn.</li>
                        <li>Revise your notes regularly.</li>
                    </ul>

                </div>

                <div class="sidebar-box">
                    <h3>⭐ Quick Reminder</h3>
                    <p>
                        Consistency is more important than studying
                        for long hours once in a while.
                    </p>
                </div>

            </aside>

        </div>

    </section>

    <!-- MULTIMEDIA LEARNING -->

    <section class="media-section" id="media">

        <div class="section-heading">
            <span>LEARN THROUGH MEDIA</span>
            <h2>Multimedia Learning</h2>
            <p>Improve your learning experience with videos and audio.</p>
        </div>

        <div class="media-grid">

            <article class="media-card">

                <h3>Watch Educational Videos</h3>
                <p>Explore video lessons and visual explanations.</p>

                <video controls>
                    <source
                        src="https://www.w3schools.com/html/mov_bbb.mp4"
                        type="video/mp4">

                    Your browser does not support HTML video.
                </video>

                <p class="media-caption">Sample educational video player.</p>

            </article>

            <article class="media-card">

                <h3>Listen and Learn</h3>
                <p>Use audio lessons to support your learning.</p>

                <audio controls>
                    <source
                        src="https://www.w3schools.com/html/horse.mp3"
                        type="audio/mpeg">

                    Your browser does not support HTML audio.
                </audio>

                <p class="media-caption">Sample audio player.</p>

            </article>

        </div>

    </section>

    <!-- ABOUT SECTION -->

    <section class="about" id="about">

        <div class="about-content">

            <span>ABOUT EDUSPHERE</span>

            <h2>Making Learning Accessible for Everyone</h2>

            <p>
                EduSphere is a student learning resource platform
                designed to help learners discover educational
                materials, improve their skills and explore new subjects.
            </p>

            <p>
                Our goal is to make learning simple, accessible
                and enjoyable through useful resources and multimedia content.
            </p>

        </div>

        <figure class="about-image">

            <img
                src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800"
                alt="University students collaborating and learning together">

            <figcaption>Learning together, growing together.</figcaption>

        </figure>

    </section>

</main>

<!-- FOOTER -->

<footer class="footer">

    <div class="footer-content">

        <div>
            <h2>EduSphere</h2>
            <p>Your journey towards knowledge starts here.</p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 EduSphere. All rights reserved.</p>
    </div>

</footer>

</body>
</html>
