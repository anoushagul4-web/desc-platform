<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

$dataroot = getenv('MOODLE_DATAROOT') ?: '/var/www/moodledata';
$error = null;
$courses = [];

try {
    $pdo = lms_db();
    ensure_lms_schema($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['code']) && !empty($_POST['title'])) {
        $stmt = $pdo->prepare(
            'INSERT INTO mdl_courses (code, title, instructor, enrolled_count, status)
             VALUES (:code, :title, :instructor, :enrolled, :status)'
        );
        $stmt->execute([
            ':code'       => strtoupper(trim($_POST['code'])),
            ':title'      => trim($_POST['title']),
            ':instructor' => trim($_POST['instructor'] ?? 'Lab Instructor'),
            ':enrolled'   => (int)($_POST['enrolled_count'] ?? 0),
            ':status'     => $_POST['status'] ?? 'Open',
        ]);
        header('Location: /');
        exit;
    }

    $courses = $pdo->query('SELECT code, title, instructor, enrolled_count, status FROM mdl_courses ORDER BY code ASC')->fetchAll();
} catch (Throwable $e) {
    error_log('[desc-moodle] Error: ' . $e->getMessage());
    $error = 'Unable to connect to LMS database.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DESC Shankar, Mardan — Learning Management System</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="topbar">
    <div class="topbar-inner">
      <div>
        <h1>DESC Learning Management System (Moodle Portal)</h1>
        <small>Digital Economy &amp; Skill Center, Shankar, Mardan</small>
      </div>
      <div class="nav">
        <a href="/">Course Catalog</a>
        <a href="/health.php">System Health</a>
      </div>
    </div>
  </div>

  <div class="container">
    <?php if ($error !== null): ?>
      <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <h2>Active Courses (<?= count($courses) ?>)</h2>
    <table>
      <thead>
        <tr><th>Code</th><th>Course Title</th><th>Instructor</th><th>Enrolled</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['code'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['instructor'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int)$c['enrolled_count'] ?></td>
            <td><?= htmlspecialchars($c['status'], ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h2>Add Course</h2>
    <form method="POST" class="form-row">
      <input name="code" placeholder="CND-501" required>
      <input name="title" placeholder="Course Title" required style="flex:1;">
      <input name="instructor" placeholder="Instructor Name" required>
      <input name="enrolled_count" type="number" value="40" min="0" style="width:80px;">
      <select name="status">
        <option>Open</option>
        <option>In Progress</option>
        <option>Archived</option>
      </select>
      <button class="btn" type="submit">Add Course</button>
    </form>
  </div>

  <footer>
    <span>Data Volume: <?= htmlspecialchars($dataroot, ENT_QUOTES, 'UTF-8') ?> (<?= is_writable($dataroot) ? 'writable' : 'read-only' ?>)</span>
    <span>Host: <?= htmlspecialchars(gethostname() ?: 'unknown', ENT_QUOTES, 'UTF-8') ?></span>
  </footer>
</body>
</html>
