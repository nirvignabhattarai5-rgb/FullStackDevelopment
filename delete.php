<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image FROM courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Course not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $delete->execute(['id' => $id]);

        if ($delete->rowCount() > 0) {
            removeUploadedImage($record['image']);
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar"><h2>Learning Hub</h2><div class="links"><a href="index.php">Home</a></div></nav>
<main class="form-container">
    <h1>Delete Course</h1>
    <?php if ($error): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
    <p>Are you sure you want to delete <strong><?= e($record['title']) ?></strong>?</p>
    <form method="post" class="delete-form">
        <button class="delete-button" type="submit">Yes, Delete</button>
        <a class="cancel-link" href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
