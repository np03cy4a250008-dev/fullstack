<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Find the existing course
$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

// Store existing course details
$title = $record['CourseTitle'];
$description = $record['Description'];
$image = $record['Image'];
$alt = $record['AltText'];
$duration = $record['DurationWeeks'];
$category = $record['CategoryID'];
$level = $record['LevelID'];

$errors = [];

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

    if (!filter_var($duration, FILTER_VALIDATE_INT) || $duration < 1) {
        $errors[] = 'Enter a valid duration.';
    }

    if (!in_array($category, ['1', '2', '3'], true)) {
        $errors[] = 'Select a valid category.';
    }

    if (!in_array($level, ['1', '2', '3'], true)) {
        $errors[] = 'Select a valid level.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE Courses SET
                CourseTitle = :title,
                Description = :description,
                Image = :image,
                AltText = :alt,
                DurationWeeks = :duration,
                CategoryID = :category,
                LevelID = :level
            WHERE CourseID = :id'
        );

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'image' => $image,
            'alt' => $alt,
            'duration' => $duration,
            'category' => $category,
            'level' => $level,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>
    <p><a href="logout.php">Logout</a></p>

    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">

        <label>Course Title:</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($title) ?>" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($description) ?></textarea>

        <br><br>

        <label>Image Name:</label>
        <input type="text" name="image"
               value="<?= htmlspecialchars($image) ?>" required>

        <br><br>

        <label>Alt Text:</label>
        <input type="text" name="alt"
               value="<?= htmlspecialchars($alt) ?>" required>

        <br><br>

        <label>Duration (weeks):</label>
        <input type="number" name="duration"
               value="<?= htmlspecialchars((string)$duration) ?>" required>

        <br><br>

        <label>Category:</label>
        <select name="category">
            <option value="1" <?= $category == 1 ? 'selected' : '' ?>>Documentation</option>
            <option value="2" <?= $category == 2 ? 'selected' : '' ?>>Guide</option>
            <option value="3" <?= $category == 3 ? 'selected' : '' ?>>Practice</option>
        </select>

        <br><br>

        <label>Level:</label>
        <select name="level">
            <option value="1" <?= $level == 1 ? 'selected' : '' ?>>Beginner</option>
            <option value="2" <?= $level == 2 ? 'selected' : '' ?>>Intermediate</option>
            <option value="3" <?= $level == 3 ? 'selected' : '' ?>>Difficult</option>
        </select>

        <br><br>

        <button type="submit">Update Course</button>

    </form>

    <br>
    <a href="index.php">Back to Home</a>

</body>
</html>
