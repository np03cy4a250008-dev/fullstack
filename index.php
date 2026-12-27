<?php

require 'session_config.php';
require_once 'functions.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Courses c
             INNER JOIN Categories cat
             ON c.CategoryID = cat.CategoryID
             INNER JOIN Levels l
             ON c.LevelID = l.LevelID';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            c.CourseID,
            c.CourseTitle AS title,
            c.Description AS description,
            c.Image AS image,
            c.AltText AS alt,
            c.DurationWeeks AS Length,
            cat.CategoryName AS category,
            l.LevelName AS level'
        . $fromSql . $whereSql
        . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

$beginnerCourses = getCoursesByLevel($resources, "Beginner");

$courseSummaries = getCourseSummaries($resources);

$totalWeeks = getTotalWeeks($resources);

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

            <?php if (isset($_SESSION['user_id'])): ?>

                <li>
                    Hello, <?= htmlspecialchars($_SESSION['username'] ?? '') ?>
                </li>

                <li>
                    <a href="logout.php">Logout</a>
                </li>

            <?php else: ?>

                <li><a href="register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>

            <?php endif; ?>

        </ul>
    </nav>

</header>

<main id="home">

    <div class="content-layout">

        <div class="main-content">

            <!-- Courses and Welcome -->
            <div class="top-content">

                <!-- Learning Resources -->
                <section id="resources">

                    <h1>Available Course</h1>

                    <form method="get" action="index.php">

                        <input
                            type="search"
                            name="q"
                            placeholder="Search courses..."
                            value="<?= htmlspecialchars($search) ?>"
                        >

                        <select name="filter">

                            <option value="">All Levels</option>

                            <option value="1" <?= $filter === '1' ? 'selected' : '' ?>>
                                Beginner
                            </option>

                            <option value="2" <?= $filter === '2' ? 'selected' : '' ?>>
                                Intermediate
                            </option>

                            <option value="3" <?= $filter === '3' ? 'selected' : '' ?>>
                                Difficult
                            </option>

                        </select>

                        <button type="submit">Search</button>

                        <a href="index.php">Reset</a>

                    </form>

                    <div class="courses-container">

                        <?php foreach ($resources as $resource): ?>

                            <article class="card">

                                <h2><?= htmlspecialchars($resource["title"]) ?></h2>

                                <img
                                    src="uploads/<?= rawurlencode($resource["image"]) ?>"
                                    alt="<?= htmlspecialchars($resource["alt"]) ?>"
                                >

                                <p><?= htmlspecialchars($resource["description"]) ?></p>

                                <span><?= htmlspecialchars($resource["category"]) ?></span>

                                <span><?= htmlspecialchars($resource["level"]) ?></span>

                                <a href="edit.php?id=<?= (int) $resource['CourseID'] ?>">Edit</a>

                                <a href="delete.php?id=<?= (int) $resource['CourseID'] ?>">Delete</a>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <!-- Pagination -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                        <?php

                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?' . http_build_query($linkParams);

                        ?>

                        <a href="<?= htmlspecialchars($url) ?>">
                            <?= $i ?>
                        </a>

                    <?php endfor; ?>

                </section>

                <!-- Welcome Section -->
                <section class="welcome">

                    <h2>Learn. Explore. Grow.!</h2>

                    <p>
                        Learn. Explore. Grow!

                        Welcome to LEARNOVA, your gateway to knowledge, creativity, and endless learning opportunities! Our platform is designed to make education easier, more engaging, and accessible to everyone. We believe that learning should be an enjoyable experience where students can explore their interests, develop new skills, and expand their knowledge.

                        At LEARNOVA, you can explore a variety of courses, access useful educational resources, discover helpful study materials, and watch informative videos covering different subjects. From programming and web development to cybersecurity and graphic design, our platform provides opportunities to learn about different fields and discover new interests.

                        Whether you are a student looking to improve your academic knowledge, a beginner interested in learning something new, or someone eager to develop practical skills, LEARNOVA provides a supportive space to learn at your own pace.
                    </p>

                </section>

            </div>
            <!-- End of top-content -->

            <!-- Features Section -->
            <section id="Features">

                <div class="media">

                    <h2>Visual Information</h2>

                    <video controls width="600px" height="300px">
                        <source src="video.mp4" type="video/mp4">
                    </video>

                    <h2>Audio Information</h2>

                    <audio controls>
                        <source src="audio.mp3" type="audio/mpeg">
                    </audio>

                </div>

                <div class="audio">

                    <section id="list">

                        <h2>Course at a glance</h2>

                        <ul class="list-container">

                            <?php foreach ($courseSummaries as $course): ?>

                                <li class="summaries">
                                    <?= $course ?>
                                </li>

                            <?php endforeach; ?>

                            <li class="totallength">
                                <?= "<p>Total Duration:" . $totalWeeks . "weeks</p>" ?>
                            </li>

                        </ul>

                    </section>

                </div>

            </section>

            <!-- Beginner Courses -->
            <section id="beginner-course">

                <h2>Beginner Courses</h2>

                <div class="courses-container">

                    <?php foreach ($beginnerCourses as $resource): ?>

                        <article class="card">

                            <h2><?= htmlspecialchars($resource["title"]) ?></h2>

                            <img
                                src="uploads/<?= rawurlencode($resource["image"]) ?>"
                                alt="<?= htmlspecialchars($resource["alt"]) ?>"
                            >

                            <p><?= htmlspecialchars($resource["description"]) ?></p>

                            <span><?= htmlspecialchars($resource["category"]) ?></span>

                            <span><?= htmlspecialchars($resource["level"]) ?></span>

                            <span>
                                <?= htmlspecialchars((string) $resource["Length"]) ?> weeks
                            </span>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

        </div>

    </div>

</main>

<footer id="contact">

    <p>Contact For More Information</p>

    <p class="footer-mail">
        <a href="#">learnova@gmail.com</a>
    </p>

    <p>ph+5785786986</p>

</footer>

</body>
</html>
```