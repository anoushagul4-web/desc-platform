<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

$env = getenv('APP_ENV') ?: 'development';
$trackFilter = trim($_GET['track'] ?? '');
$error = null;
$trainees = [];

try {
    $pdo = get_db_connection();
    if ($trackFilter !== '') {
        $stmt = $pdo->prepare(
            'SELECT roll_no, full_name, track, batch, status, enrolled_on
             FROM trainees WHERE track = :track ORDER BY roll_no ASC'
        );
        $stmt->execute([':track' => $trackFilter]);
        $trainees = $stmt->fetchAll();
    } else {
        $trainees = $pdo->query(
            'SELECT roll_no, full_name, track, batch, status, enrolled_on
             FROM trainees ORDER BY roll_no ASC'
        )->fetchAll();
    }
} catch (Throwable $e) {
    error_log('[desc-sis] DB query error: ' . $e->getMessage());
    $error = 'Unable to retrieve trainee records. Check database connectivity.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DESC Shankar, Mardan — Student Information System</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="topbar">
    <div class="topbar-inner">
      <div>
        <h1>Student Information System</h1>
        <small>Digital Economy &amp; Skill Center (DESC), Shankar, Mardan</small>
      </div>
      <div class="nav">
        <a href="/">Trainee Directory</a>
        <a href="/enroll.php">New Enrollment</a>
        <a href="/health.php">System Health</a>
      </div>
    </div>
  </div>

  <div class="container">
    <?php if (isset($_GET['enrolled'])): ?>
      <div class="alert alert-success">Trainee record saved successfully.</div>
    <?php endif; ?>

    <?php if ($error !== null): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div class="toolbar">
      <h2>Enrolled Trainees (<?= count($trainees) ?>)</h2>
      <form class="filter-form" method="GET" action="/">
        <select name="track">
          <option value="">All Tracks</option>
          <?php foreach (['Cloud Native & DevOps', 'Network Administration', 'Web Engineering'] as $t): ?>
            <option value="<?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?>" <?= $trackFilter === $t ? 'selected' : '' ?>>
              <?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Filter</button>
      </form>
    </div>

    <table>
      <thead>
        <tr>
          <th>Roll No</th>
          <th>Full Name</th>
          <th>Training Track</th>
          <th>Batch</th>
          <th>Status</th>
          <th>Enrolled On</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($trainees)): ?>
          <tr><td colspan="6">No records found.</td></tr>
        <?php else: ?>
          <?php foreach ($trainees as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['roll_no'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['track'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['batch'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($row['enrolled_on'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <footer>
    <span>DESC Shankar, Mardan — Internal Academic Portal</span>
    <span>Environment: <?= htmlspecialchars($env, ENT_QUOTES, 'UTF-8') ?> | Host: <?= htmlspecialchars(gethostname() ?: 'unknown', ENT_QUOTES, 'UTF-8') ?></span>
  </footer>
</body>
</html>
