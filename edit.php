<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Course not found.');
}

$course = $record;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = validCourseInput($_POST, $errors);
    $imageFile = saveUploadedImage($errors);

    if (!$errors) {
        try {
            $update = $pdo->prepare(
                'UPDATE courses
                 SET title = :title, description = :description, course_link = :course_link,
                     level = :level, length_weeks = :length_weeks,
                     image = COALESCE(:image, image)
                 WHERE course_id = :id'
            );
            $update->execute([
                'title' => $course['title'],
                'description' => $course['description'],
                'course_link' => $course['course_link'] !== '' ? $course['course_link'] : null,
                'level' => $course['level'],
                'length_weeks' => $course['length_weeks'],
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['image'])) {
                removeUploadedImage($record['image']);
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeUploadedImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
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
    <title>Edit Course | Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar"><h2>Learning Hub</h2><div class="links"><a href="index.php">Home</a></div></nav>
<main class="form-container">
    <h1>Edit Course</h1>
    <?php if ($errors): ?>
        <ul class="errors"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <?php if (!empty($record['image'])): ?>
        <p>Current image:</p>
        <img class="current-image" src="uploads/<?= rawurlencode(basename($record['image'])) ?>" alt="Current course image">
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

        <label for="file">Replace image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
        <small>Leave this empty to keep the current image.</small>

        <button type="submit">Save Changes</button>
        <a class="cancel-link" href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
