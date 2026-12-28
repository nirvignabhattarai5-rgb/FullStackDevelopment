<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

if (!in_array($filter, $allowedLevels, true)) {
    $filter = '';
}

$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page = ($page === false || $page < 1) ? 1 : $page;
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(m.title LIKE :searchTitle OR m.description LIKE :searchDescription)';
    $params['searchTitle'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int)$count->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.course_id, m.title, m.description, m.course_link,
               m.level, m.length_weeks, m.image'
     . $fromSql . $whereSql
     . ' ORDER BY m.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$allCoursesStmt = $pdo->query('SELECT title, level, length_weeks FROM courses');
$allCourses = $allCoursesStmt->fetchAll();
$beginnerCourses = array_filter($allCourses, fn($course) => $course['level'] === 'Beginner');
$summaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);

function pageUrl(int $page, string $search, string $filter): string
{
    $params = ['page' => $page];
    if ($search !== '') {
        $params['q'] = $search;
    }
    if ($filter !== '') {
        $params['filter'] = $filter;
    }
    return 'index.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <h2>Learning Hub</h2>
    <div class="links">
        <a href="index.php">Home</a>
        <a href="#about">About</a>
        <a href="#resources">Resources</a>
        <a href="#contact">Contact</a>
        <a class="nav-button" href="add.php">Add Course</a>
    </div>
</nav>

<div class="page-layout">
    <aside class="sidebar">
        <h3>All Courses</h3>
        <?php if (!$allCourses): ?>
            <p>No records found.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($allCourses as $course): ?>
                    <li><?= e($course['title']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>

    <main class="main-content">
        <section class="hero" id="about">
            <h1>Welcome to Learning Hub</h1>
            <p>Explore useful learning resources and develop your skills at your own pace.</p>
            <a class="primary-button" href="add.php">Add a New Course</a>
        </section>

        <section id="resources">
            <div class="section-heading">
                <h2>Featured Courses</h2>
                <p>Search and filter the courses in your learning library.</p>
            </div>

            <form class="search-form" method="get" action="index.php">
                <input type="search" name="q" placeholder="Search course title or description"
                       value="<?= e($search) ?>">
                <select name="filter" aria-label="Filter by course level">
                    <option value="">All levels</option>
                    <?php foreach ($allowedLevels as $level): ?>
                        <option value="<?= e($level) ?>" <?= $filter === $level ? 'selected' : '' ?>>
                            <?= e($level) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Search</button>
                <a class="reset-link" href="index.php">Reset</a>
            </form>

            <p class="results-count">
                Showing <?= count($courses) ?> of <?= $totalRecords ?> matching course(s).
            </p>

            <?php if (!$courses): ?>
                <p class="notice">No records found. Try another search or filter, or add a course.</p>
            <?php else: ?>
                <div class="course-grid">
                    <?php foreach ($courses as $course): ?>
                        <article class="course-card" id="course-<?= (int)$course['course_id'] ?>">
                            <?php if (!empty($course['image'])): ?>
                                <img class="course-image"
                                     src="uploads/<?= rawurlencode(basename($course['image'])) ?>"
                                     alt="<?= e($course['title']) ?>">
                            <?php endif; ?>
                            <span class="level"><?= e($course['level']) ?></span>
                            <h3><?= e($course['title']) ?></h3>
                            <p><?= e($course['description']) ?></p>
                            <p class="duration"><?= e(formatDuration($course['length_weeks'])) ?></p>
                            <?php if (!empty($course['course_link'])): ?>
                                <a class="course-link" href="<?= e($course['course_link']) ?>"
                                   target="_blank" rel="noopener noreferrer">Open course</a>
                            <?php endif; ?>
                            <div class="card-actions">
                                <a href="edit.php?id=<?= (int)$course['course_id'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int)$course['course_id'] ?>">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Course pages">
                    <?php if ($page > 1): ?>
                        <a href="<?= e(pageUrl($page - 1, $search, $filter)) ?>">Previous</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a class="<?= $i === $page ? 'current' : '' ?>"
                           href="<?= e(pageUrl($i, $search, $filter)) ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="<?= e(pageUrl($page + 1, $search, $filter)) ?>">Next</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </section>

        <section class="info-section">
            <h2>Beginner Courses</h2>
            <?php if (!$beginnerCourses): ?>
                <p>No beginner courses found.</p>
            <?php else: ?>
                <ul class="summary-list">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <li><?= e($course['title']) ?> — <?= e(formatDuration($course['length_weeks'])) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="info-section">
            <h2>Course at a Glance</h2>
            <p><strong>Total courses:</strong> <?= count($allCourses) ?></p>
            <p><strong>Total course weeks:</strong> <?= $totalWeeks ?></p>
            <?php if ($summaries): ?>
                <ul class="summary-list">
                    <?php foreach ($summaries as $summary): ?>
                        <li><?= e($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="info-section">
            <h2>Audio Learning</h2>
            <p>Add your own sound.mp3 file to this folder to use the audio player.</p>
            <audio controls><source src="sound.mp3" type="audio/mpeg">Your browser does not support audio.</audio>
        </section>

        <section class="info-section">
            <h2>Video Learning</h2>
            <p>Add your own video.mp4 file to this folder to use the video player.</p>
            <video controls width="100%"><source src="video.mp4" type="video/mp4">Your browser does not support video.</video>
        </section>
    </main>
</div>

<footer id="contact"><p>&copy; <?= date('Y') ?> Learning Hub. Keep learning and growing.</p></footer>
</body>
</html>
