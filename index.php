
<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Programming",
        "description" => "Learn programming fundamentals, problem-solving and languages like Java, Python and C#.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Computer screen displaying programming code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Web Development",
        "description" => "Discover HTML, CSS and JavaScript to design and build modern websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Laptop displaying a web development workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Database Management",
        "description" => "Understand databases, SQL queries and how information is stored and managed.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database technology and data visualisation",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]
];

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
        </nav>

    </header>


    <!-- MAIN WEBSITE CONTENT -->
    <main>

        <!-- HERO SECTION -->
        <section class="hero" id="home">

            <div class="hero-content">

                <span class="tagline">
                    LEARN • EXPLORE • GROW
                </span>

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


        <!-- LEARNING CATEGORIES SECTION -->
        <section class="categories" id="courses">

            <div class="section-heading">
                <span>EXPLORE YOUR INTERESTS</span>
                <h2>Popular Learning Categories</h2>
                <p>Choose a subject and start building your knowledge.</p>
            </div>

            <!-- DYNAMIC COURSE CARDS USING FOREACH -->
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


            <!-- BEGINNER COURSES USING getCoursesByLevel() -->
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


            <!-- COURSE AT A GLANCE USING getCourseSummaries() -->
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


            <!-- TOTAL STUDY TIME USING getTotalWeeks() -->
            <?php
            $totalWeeks = getTotalWeeks($featuredCourses);
            ?>

            <p>
                Total study time:
                <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
            </p>

        </section>


        <!-- LEARNING RESOURCES SECTION -->
        <section class="resources" id="resources">

            <div class="section-heading">
                <span>GROW YOUR KNOWLEDGE</span>
                <h2>Learning Resources</h2>
                <p>Explore useful materials to support your studies.</p>
            </div>

            <div class="resources-layout">

                <div class="resource-list">

                    <article class="resource-card">
                        <h3>Introduction to HTML and CSS</h3>
                        <p>Learn how to structure web pages with HTML and style them using CSS.</p>
                        <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development" target="_blank" rel="noopener noreferrer">Start Learning →</a>
                    </article>

                    <article class="resource-card">
                        <h3>Java Programming Fundamentals</h3>
                        <p>Understand variables, loops, methods, classes and object-oriented programming.</p>
                        <a href="https://dev.java/learn/" target="_blank" rel="noopener noreferrer">Start Learning →</a>
                    </article>

                    <article class="resource-card">
                        <h3>Database and SQL Basics</h3>
                        <p>Explore relational databases, SQL queries and basic database operations.</p>
                        <a href="https://www.w3schools.com/sql/" target="_blank" rel="noopener noreferrer">Start Learning →</a>
                    </article>

                </div>


                <!-- RESOURCE SIDEBAR -->
                <aside class="resource-sidebar">

                    <div class="sidebar-box">
                        <h3>📢 Announcements</h3>
                        <p>New learning materials are being added regularly. Check back for updates!</p>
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
                        <p>Consistency is more important than studying for long hours once in a while.</p>
                    </div>

                </aside>

            </div>

        </section>


        <!-- MULTIMEDIA LEARNING SECTION -->
        <section class="media-section" id="media">

            <div class="section-heading">
                <span>LEARN THROUGH MEDIA</span>
                <h2>Multimedia Learning</h2>
                <p>Improve your learning experience with videos and audio.</p>
            </div>

            <div class="media-grid">

                <!-- VIDEO LEARNING -->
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


                <!-- AUDIO LEARNING -->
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
