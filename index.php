
<?php

//external php functions yesle external php file lai current file le leko cha ki chaina check garcha !
require_once 'functions.php';

//courseinfo
$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, JavaScript, and create modern websites",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Learn programming languages such as Python, Java, and C++",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Graphic Design",
        "description" => "Develop creative design skills using modern graphic design tools",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];

// featured course
$featuredCourses = $courses;

// array functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Learner's World</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Learner's World</h1>
        <p>Your Journey to Knowledge Starts Here</p>
    </header>


    <!-- NavigationBar -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Learning Media</a>
    </nav>

    <section id="home">

        <h2>Welcome to Learner's World</h2>

        <p>
            Welcome to Learner's World, your online learning platform.
            Explore different courses and develop new skills.
        </p>

    </section>


    <!-- Coursessection -->
    <section id="courses">

        <h2>Available Courses</h2>

        <?php foreach ($featuredCourses as $course): ?>

            <article>
                <h3><?php echo $course["title"]; ?></h3>

                <p><?php echo $course["description"]; ?></p>

                <p>
                    Level:
                    <?php echo $course["category"]["Level"]; ?>
                </p>

                <p>
                    Duration:
                    <?php
                    echo formatDuration(
                        (int) $course["category"]["Length"]
                    );
                    ?>
                </p>
            </article>

        <?php endforeach; ?>


        <!-- BeginnerCourses -->
        <h2>Beginner Courses</h2>

        <?php foreach ($beginnerCourses as $course): ?>

            <article>
                <h3><?php echo $course["title"]; ?></h3>

                <p><?php echo $course["description"]; ?></p>

            </article>

        <?php endforeach; ?>


        <!-- Course at Glance -->
        <h2>Course at a Glance</h2>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li><?php echo $summary; ?></li>

            <?php endforeach; ?>

        </ul>


        <!-- Total Study Time -->
        <h2>Total Study Time</h2>

        <p>
            Total study time:
            <?php echo formatDuration($totalWeeks); ?>
        </p>

    </section>


    <!-- Resource Section -->
    <section id="resources">

        <h2>Learning Resources</h2>

        <p>
            Explore useful resources to improve your knowledge
            and learning experience.
        </p>

        <ul>
            <li>Online Tutorials</li>
            <li>Programming Guides</li>
            <li>Learning Materials</li>
        </ul>

    </section>


    <!-- Sidebar for Quick Information -->
    <aside>

        <h2>Quick Information</h2>

        <p>
            Total Courses:
            <?php echo count($featuredCourses); ?>
        </p>

        <p>
            Beginner Courses:
            <?php echo count($beginnerCourses); ?>
        </p>

        <p>
            Total Study Time:
            <?php echo formatDuration($totalWeeks); ?>
        </p>

    </aside>


    <!-- Learning Media Section -->
    <section id="media">

        <h2>Learning Media</h2>

        <h3>Learning Video</h3>

        <video width="400" controls>
            <source src="video.mp4" type="video/mp4">
            Your browser does not support video.
        </video>


        <h3>Learning Audio</h3>

        <audio controls>
            <source src="audio.mp3" type="audio/mpeg">
            Your browser does not support audio.
        </audio>

    </section>

    <footer>

        <p>
            &copy; 2026 Learner's World. All rights reserved.
        </p>

    </footer>

</body>
</html>
