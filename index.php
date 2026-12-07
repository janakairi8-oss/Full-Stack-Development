<?php
require_once 'functions.php';
require_once 'functions.php';

$Courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML and CSS to create websites.",
        "image" => "https://i.pinimg.com/736x/6e/f9/8e/6ef98e0b6bf51dc4c72001feb56a8470.jpg",
        "alt" => "Students studying in a classroom",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Learn Java and Python programming.",
        "image" => "https://i.pinimg.com/736x/c2/a1/64/c2a164c4cbb2c17debb58096dcb08757.jpg",
        "alt" => "Books in a library",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical skills.",
        "image" => "https://i.pinimg.com/1200x/fe/a7/ac/fea7acfad66b7102539fdb36db0bbc5d.jpg",
        "alt" => "Students learning mathematics",
        "category" => [
            "Level" => "Advanced",
            "Length" => "8 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($Courses, "Beginner");
$courseSummaries = getCourseSummaries($Courses);
$totalWeeks = getTotalWeeks($Courses);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sikai Chautari</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Sikai Chautari</h1>
        <p>Learning Today, Leading Tomorrow</p>
        <section class="contact">
            <h3>CONTACT US</h3>
            <p>Phone: 9812786959</p>
            <p>Email: SikaiChautari01@gmail.com</p>
        </section>
    </header>

    <nav>
        <a href="home">Home</a>
        <a href="courses">Courses</a>
        <a href="resources">Resources</a>
        <a href="media">Media</a>
        <a href="about">About Us</a>
    </nav>

    <main>
        <section class="welcome" id="home">
            <h2>Welcome to Sikai Chautari</h2>
            <p>We provide quality education and learning resources to help students improve their knowledge and skills.</p>
            <p>Explore different courses, study materials and tutorials to make your learning easier.</p>
        </section>

        <section class="courses" id="courses">
            <h2>Our Learning Categories</h2>

            <?php foreach ($Courses as $course): ?>
                <article>
                    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <p>Level: <?= $course["category"]["Level"] ?></p>
                    <p>Duration: <?= formatDuration((int)$course["category"]["Length"]) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <h2>Beginner Courses</h2>
        <?php foreach ($beginnerCourses as $course): ?>
            <p><?= $course["title"] ?></p>
        <?php endforeach; ?>

        <h2>Course Summaries</h2>
        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
                <li><?= $summary ?></li>
            <?php endforeach; ?>
        </ul>

        <p>Total study time: <?= $totalWeeks ?> weeks</p>

        <section class="resources" id="resources">
            <h2>Study Resources</h2>
            <article>
                <h3>HTML Tutorials</h3>
                <p>Learn the basics of HTML.</p>
                <a href="https://www.w3schools.com/html/">Learn HTML</a>
            </article>
            <article>
                <h3>CSS Tutorials</h3>
                <p>Learn how to design websites.</p>
                <a href="https://www.w3schools.com/css/">Learn CSS</a>
            </article>
        </section>

        <section class="gallery">
            <h2>Our Learning Environment</h2>
            <figure>
                <img src="https://i.pinimg.com/236x/47/73/b9/4773b92dafb4982dccc2539ec9778539.jpg" alt="Students studying in a classroom">
                <figcaption>Students learning together</figcaption>
            </figure>
            <figure>
                <img src="https://i.pinimg.com/736x/c2/a1/64/c2a164c4cbb2c17debb58096dcb08757.jpg" alt="Books in a library">
                <figcaption>Our study library</figcaption>
            </figure>
        </section>

        <section class="media" id="media">
            <h2>Learning Multimedia</h2>
            <article>
                <h3>Educational Video</h3>
                <video controls width="300">
                    <source src="https://v1.pinimg.com/videos/mc/expMp4/9b/f3/e7/9bf3e7e39420e709a1455e0332499943_t3.mp4" type="video/mp4">
                </video>
            </article>
            <article>
                <h3>Educational Audio</h3>
                <audio controls>
                    <source src="https://upload.wikimedia.org/wikipedia/commons/transcoded/7/74/Houston_We_Have_a_Podcast_01-345_-_The_Lost_Universe.mp3/Houston_We_Have_a_Podcast_01-345_-_The_Lost_Universe.mp3.ogg" type="audio/mpeg">
                </audio>
            </article>
        </section>

        <section class="about" id="about">
            <h2>About Us</h2>
            <p>Sikai Chautari is a student learning platform that provides useful educational materials and resources. Our goal is to make learning simple and easy for every student.</p>
        </section>
    </main>

    <aside>
        <h2>Study Tips</h2>
        <ul>
            <li>Study every day.</li>
            <li>Practice regularly.</li>
            <li>Revise your notes.</li>
            <li>Take short breaks.</li>
        </ul>
        <h3>Announcements</h3>
        <p>New learning resources are available. Explore them today!</p>
    </aside>

    <footer>
        <p>© 2026 Sikai Chautari. All Rights Reserved.</p>
        <p>Learning Today, Leading Tomorrow</p>
    </footer>
</body>
</html>
