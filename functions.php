<?php
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatDuration($weeks): string
{
    $weeks = (int)$weeks;
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

function getCourseSummaries(array $courses): array
{
    return array_map(
        fn($course) => $course['title'] . ' (' . formatDuration($course['length_weeks']) . ')',
        $courses
    );
}

function getTotalWeeks(array $courses): int
{
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int)$course['length_weeks'],
        0
    );
}

function validCourseInput(array $input, array &$errors): array
{
    $course = [
        'title' => trim($input['title'] ?? ''),
        'description' => trim($input['description'] ?? ''),
        'course_link' => trim($input['course_link'] ?? ''),
        'level' => trim($input['level'] ?? ''),
        'length_weeks' => trim((string)($input['length_weeks'] ?? '')),
    ];

    if ($course['title'] === '' || mb_strlen($course['title']) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if ($course['description'] === '') {
        $errors[] = 'Description is required.';
    }

    if ($course['course_link'] !== '' &&
        !filter_var($course['course_link'], FILTER_VALIDATE_URL)) {
        $errors[] = 'Enter a valid course URL, or leave the link blank.';
    }

    if (!in_array($course['level'], ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Choose a valid course level.';
    }

    $weeks = filter_var($course['length_weeks'], FILTER_VALIDATE_INT);
    if ($weeks === false || $weeks < 1 || $weeks > 52) {
        $errors[] = 'Course length must be a whole number from 1 to 52.';
    } else {
        $course['length_weeks'] = $weeks;
    }

    return $course;
}

/**
 * Validate and store an optional image upload.
 * Returns the generated filename, or null when no file was selected.
 * Adds validation errors to $errors.
 */
function saveUploadedImage(array &$errors): ?string
{
    $file = $_FILES['file'] ?? null;

    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    $maxSize = 2 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'The uploaded file is not valid.';
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }

    $uploadDirectory = __DIR__ . '/uploads/';
    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        $errors[] = 'The uploads folder is not available or writable.';
        return null;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $destination = $uploadDirectory . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $filename;
}

function removeUploadedImage(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }

    $safeFilename = basename($filename);
    $path = __DIR__ . '/uploads/' . $safeFilename;

    if (is_file($path)) {
        unlink($path);
    }
}
