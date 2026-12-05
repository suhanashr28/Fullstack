
<?php
require_once 'functions.php';
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to build websites.",
        "image" => "web.jpg",
        "alt" => "Web development coding on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Build strong programming and coding skills.",
        "image" => "programming.jpg",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical and problem-solving skills.",
        "image" => "maths.jpg",
        "alt" => "Mathematics equations and calculations",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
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
    <title>Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <nav>
        <a href="#home" class="logo">Learning <span>Hub</span></a>

        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#course">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>

        <div class="auth-links">
            <a href="#login">Log In</a>
            <a href="signin" class="signin">Sign In</a>
        </div>
    </nav>
</header>

<main id="home">

    <section class="hero">

        <div class="hero-content">
            <h1>Unlock Your Potential Through Learning</h1>

            <p>
                Discover quality learning resources, interactive lessons
                and expert guidance to help you achieve your academic goals.
            </p>

            <a href="#course" class="btn">Explore Course →</a>
        </div>

        <div class="hero-image">
            <img src="hero.jpg" alt="Books and laptop on a study desk">
        </div>

    </section>

    <div class="page-layout">

        <div class="main-content">

            <!-- POPULAR COURSES -->
            <section class="section" id="course">

                <h2 class="section-title">Popular Courses</h2>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

                        <div>
                            <h3><?= $course["title"] ?></h3>

                            <p><?= $course["description"] ?></p>

                            <a href="#resources">Learn More →</a>
                        </div>

                    </article>

                    <?php endforeach; ?>

                </div>

            </section>


            
            <section class="section" id="beginner-courses">

                <h2 class="section-title">Beginner Courses</h2>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">

                        <div>
                            <h3><?= $course["title"] ?></h3>

                            <p><?= $course["description"] ?></p>

                            <a href="#resources">Learn More →</a>
                        </div>

                    </article>

                    <?php endforeach; ?>

                </div>

            </section>


            
            <section class="section" id="course-glance">

                <h2 class="section-title">Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                    <li><?= $summary ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>


            
            <section class="section" id="total-study-time">

                <h2 class="section-title">Total Study Time</h2>

                <p>
                    Total study time: <?= formatDuration($totalWeeks) ?>
                </p>

            </section>


            
            <section class="section" id="tutors">

                <h2 class="section-title">Meet Our Tutors</h2>

                <div class="tutor-container">

                    <article class="tutor-card">
                        <img src="tutor1.jpg" alt="John Smith">
                        <div>
                            <h3>John Smith</h3>
                            <p>Web Development Tutor</p>
                        </div>
                    </article>

                    <article class="tutor-card">
                        <img src="tutor2.jpg" alt="Sarah Johnson">
                        <div>
                            <h3>Sarah Johnson</h3>
                            <p>Programming Tutor</p>
                        </div>
                    </article>

                    <article class="tutor-card">
                        <img src="tutor3.jpg" alt="David Brown">
                        <div>
                            <h3>David Brown</h3>
                            <p>Mathematics Tutor</p>
                        </div>
                    </article>

                </div>

            </section>


            
            <div class="learning-area">

                <section class="section" id="resources">

                    <h2 class="section-title">Learning Resources</h2>

                    <div class="resource-container">

                        <article class="resource-card">
                            <div class="resource-icon"></div>
                            <h3>Study Notes</h3>
                            <p>Access useful notes for different subjects.</p>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon"></div>
                            <h3>Tutorials</h3>
                            <p>Learn through video tutorials.</p>
                        </article>

                        <article class="resource-card">
                            <div class="resource-icon"></div>
                            <h3>Practice Questions</h3>
                            <p>Test your knowledge.</p>
                        </article>

                    </div>

                </section>


                
                <section class="section" id="media">

                    <h2 class="section-title">Multimedia Learning</h2>

                    <div class="media-container">

                        <article class="media-card">

                            <video controls poster="images/video.jpg">
                                <source src="video.mp4" type="video/mp4">
                                Your browser does not support video.
                            </video>

                            <p>Watch educational video lessons.</p>

                        </article>

                        <article class="media-card audio-card">

                            <div class="resource-icon"></div>

                            <h3>Audio Lesson</h3>

                            <p>Listen and learn.</p>

                            <audio controls>
                                <source src="audio.mp3" type="audio/mpeg">
                                Your browser does not support audio.
                            </audio>

                        </article>

                    </div>

                </section>

            </div>

        </div>


        <aside class="sidebar">

            
            <section class="side-card" id="about">

                <h2>About Learning Hub</h2>

                <p>
                    Learning Hub is an online learning platform designed
                    to help students improve their knowledge and skills.
                    Our goal is to make learning simple, accessible
                    and enjoyable.
                </p>

                <a href="#contact" class="btn">Learn More →</a>

            </section>


            
            <section class="side-card">

                <h2>Latest Announcements</h2>

                <ul class="announcement-list">
                    <li>New courses are available!</li>
                    <li>Assignment submission this Friday.</li>
                    <li>Study materials uploaded.</li>
                </ul>

            </section>


           
            <section class="side-card" id="contact">

                <h2>✉ Contact Us</h2>

                <p>Have questions? Get in touch with us.</p>

                <form action="#" method="post">

                    <input type="text" placeholder="Your Name" required>

                    <input type="email" placeholder="Your Email" required>

                    <textarea rows="3" placeholder="Your Message" required></textarea>

                    <button type="submit">Send Message</button>

                </form>

            </section>

        </aside>

    </div>

</main>


<footer>

    <div class="footer-logo">Learning <span>Hub</span></div>

    <p>Learn More. Achieve More.</p>

    <small>© 2026 Learning Hub. All Rights Reserved.</small>

</footer>

</body>
</html>
