<?php
require_once 'functions.php';
  $resources = [
    [
      "title" => "Web Development Course",
      "description" => "Available web Development Course!!!!!!!.",
      "image" => "webdev.jpg",
      "alt" => "web development image",
      "category" => "Documentation",
      "level" => "Beginner Course",
      "Length"=> 8 
    ],
    [
      "title" => "Python Course",
      "description" => "Available python course!!!!.",
      "image" => "python.jpg",
      "alt" => "python image",
       "category" => "Guide",
        "level" => "Intermediate course",
        "Length"=> 2
    ],
    [
      "title" => "Graphic Designing Course",
      "description" => "Available graphoic designing course!!!!!.",
      "image" => "graphic designing.jpg",
      "alt" => "graphic designing image",
       "category" => "Practise",
        "level" => "Diffcult course",
        "Length"=> 6 
    ],
    [
      "title" => "Networking Course",
      "description" => "Available web Networking Course!!!!!!!.",
      "image" => "networking.jpg",
      "alt" => "web development image",
      "category" => "Documentation",
      "level" => "Beginner Course",
      "Length"=> 3 
    ],
    [
      "title" => "SQL Course",
      "description" => "Available SQL course!!!!.",
      "image" => "sql.jpg",
      "alt" => "python image",
       "category" => "Guide",
        "level" => "Intermediate course",
        "Length"=> 8
    ],
    [
      "title" => "Digital Forensic Course",
      "description" => "Available Digital Forensic course!!!!!.",
      "image" => "digital forensic.jpg",
      "alt" => "graphic designing image",
       "category" => "Practise",
        "level" => "Diffcult course",
        "Length"=> 9
    ]
  ];
  $beginnerCourses = getCoursesByLevel($resources, "Beginner Course");
   $courseSummaries = getCourseSummaries($resources);
  $totalWeeks = getTotalWeeks($resources);
//   $beginnerCourses = array_filter(
//   $resources,
//   fn($course) => $course ["level"] === "Beginner course"
// );

//   $courseSummaries = array_map(
//   fn($course) => $course["title"] . " (" . $course["Length"] . ")",
//   $resources
// );

//   $totalWeeks = array_reduce(
//   $resources,
//   fn($total, $course) => $total + (int) $course["Length"],
//   0
// );
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <img src="logo.png">

    <div class="top">
        <h1>Learnova</h1>
        <p>Your Learning Journey Starts Here</p>
    </div>

    <nav>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#resources">Courses</a></li>
            <li><a href="#Features">Features</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<main id="home">

    <div class="content-layout">

        <div class="main-content">

            <!-- Learning Resources -->
            <section id="resources">
                <h1>Available Course</h1>
                <div class="courses-container">
                    <?php foreach ($resources as $resource): ?>
                      <article class="card">
                        <h2><?= $resource["title"] ?></h2>
                        <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
                        <p><?= $resource["description"] ?></p>
                        <span><?= $resource["category"] ?></span>
                        <span><?= $resource["level"] ?></span>
                      </article>
                    <?php endforeach; ?> 

            </div>

            </section>


            <section class="welcome">
                <h2>Learn. Explore. Grow.!</h2>
                <p>
                     Learn. Explore. Grow!

                    Welcome to LEARNOVA, your gateway to knowledge, creativity, and endless learning opportunities! Our platform is designed to make education easier, more engaging, and accessible to everyone. We believe that learning should be an enjoyable experience where students can explore their interests, develop new skills, and expand their knowledge.

                    At LEARNOVA, you can explore a variety of courses, access useful educational resources, discover helpful study materials, and watch informative videos covering different subjects. From programming and web development to cybersecurity and graphic design, our platform provides opportunities to learn about different fields and discover new interests.

                    Whether you are a student looking to improve your academic knowledge, a beginner interested in learning something new, or someone eager to develop practical skills, LEARNOVA provides a supportive space to learn at your own pace. 

                </p>
                 </div>
            </section>

            <section id="Features">
                <div class="media">
                <h2>Visual Information</h2>
                <video controls width="600px" height="300px"> 
                    <source src="video.mp4" type="video/mp4">
                </video>
                <h2> Audio Information</h2>
                <audio controls>
                    <source src="audio.mp3" type="audio/mpeg">
                </audio>
                </div>
                <div class="audio">
                    <section id="list">
                        <h2>Course at a glance</h2>
                        <ul class="list-container">
                            <?php foreach ($courseSummaries as $course): ?>
                                <li class=summaries> <?= $course ?></li>
                            <?php endforeach;?>
                            <li class="totallength"> <?= "<P>Total Duration:" . $totalWeeks . "weeks</P>" ?></li>
                    </ul>
                    </section>
               
                </div>
            </section>

            <section id="beginner-course">
                <h2 >Beginner Courses</h2>


                <div class="courses-container">

                <?php foreach ($beginnerCourses as $resource): ?>
                  <article class="card">
                    <h2><?= $resource["title"] ?></h2>
                    <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
                    <p><?= $resource["description"] ?></p>
                    <span><?= $resource["category"] ?></span>
                    <span><?= $resource["level"] ?></span>
                    <span><?= $resource["Length"] ?></span>
                  </article>
                <?php endforeach; ?>
                </div>
            </section>

        

    </div>

</main>

<footer id="contact">
    <p>Contact For More Information</p>
    <p class="footer-mail"><a href="#">learnova@gmail.com</a></p>
    <p>ph+5785786986</p>
</footer>

</body>
</html>
