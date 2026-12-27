<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];

$title = '';
$description = '';
$image = '';
$alt = '';
$duration = '';
$category = '';
$level = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $level = trim($_POST['level'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be under 150 characters.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Courses
            (CourseTitle, Description, Image, AltText,
             DurationWeeks, CategoryID, LevelID)
            VALUES
            (:title, :description, :image, :alt,
             :duration, :category, :level)'
        );

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'image' => $image,
            'alt' => $alt,
            'duration' => $duration,
            'category' => $category,
            'level' => $level
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Course</title>
    <p><a href="logout.php">Logout</a></p>
</head>
<body>

    <h1>Add a New Course</h1>

    <form method="POST" enctype="multipart/form-data">

        <label>Course Title:</label>
        <input type="text" name="title" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <br><br>

        <label>Image Name:</label>
        <input type="text" name="image" required>

        <br><br>

       <label for="file">Upload Image:</label>
       <input type="file" id="file" name="file"
       accept="image/jpeg,image/png,image/webp">

        <br><br>

        <label>Duration (weeks):</label>
        <input type="number" name="duration" required>

        <br><br>

        <label>Category ID:</label>
        <input type="number" name="category" required>

        <br><br>

        <label>Level ID:</label>
        <input type="number" name="level" required>

        <br><br>

        <button type="submit">Add Course</button>

    </form>

</body>
</html>

