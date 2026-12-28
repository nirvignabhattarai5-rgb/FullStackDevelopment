<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$course = [
    'title' => '', 'description' => '', 'course_link' => '',
    'level' => 'Beginner', 'length_weeks' => '1'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = validCourseInput($_POST, $errors);
    $imageFile = saveUploadedImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, course_link, level, length_weeks, image)
                 VALUES (:title, :description, :course_link, :level, :length_weeks, :image)'
            );
            $stmt->execute([
                'title' => $course['title'],
                'description' => $course['description'],
                'course_link' => $course['course_link'] !== '' ? $course['course_link'] : null,
                'level' => $course['level'],
                'length_weeks' => $course['length_weeks'],
                'image' => $imageFile,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeUploadedImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    } elseif ($imageFile !== null) {
        removeUploadedImage($imageFile);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course | Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar"><h2>Learning Hub</h2><div class="links"><a href="index.php">Home</a></div></nav>
<main class="form-container">
    <h1>Add a Course</h1>
    <?php if ($errors): ?>
        <ul class="errors"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="course-form">
        <label for="title">Course title</label>
        <input id="title" name="title" maxlength="150" required value="<?= e($course['title']) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?= e($course['description']) ?></textarea>

        <label for="course_link">Course URL (optional)</label>
        <input id="course_link" name="course_link" type="url" value="<?= e($course['course_link']) ?>">

        <label for="level">Level</label>
        <select id="level" name="level" required>
            <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
                <option value="<?= e($level) ?>" <?= $course['level'] === $level ? 'selected' : '' ?>><?= e($level) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="length_weeks">Length (weeks)</label>
        <input id="length_weeks" name="length_weeks" type="number" min="1" max="52" required value="<?= e($course['length_weeks']) ?>">

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="hidden" name="MAX_FILE_SIZE" value="2097152">
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

        <button type="submit">Add Course</button>
        <a class="cancel-link" href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
