<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rollNo   = strtoupper(trim($_POST['roll_no'] ?? ''));
    $fullName = trim($_POST['full_name'] ?? '');
    $track    = trim($_POST['track'] ?? '');
    $batch    = trim($_POST['batch'] ?? 'Fall-2026');

    if ($rollNo === '' || $fullName === '' || $track === '') {
        $error = 'Roll number, full name, and track are required.';
    } else {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare(
                'INSERT INTO trainees (roll_no, full_name, track, batch) VALUES (:roll_no, :full_name, :track, :batch)'
            );
            $stmt->execute([
                ':roll_no'   => $rollNo,
                ':full_name' => $fullName,
                ':track'     => $track,
                ':batch'     => $batch,
            ]);
            header('Location: /?enrolled=1');
            exit;
        } catch (PDOException $e) {
            error_log('[desc-sis] Insert failed: ' . $e->getMessage());
            $error = $e->getCode() === '23000'
                ? 'A trainee with that roll number already exists.'
                : 'Database error while saving record.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>New Enrollment — DESC SIS</title>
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
      </div>
    </div>
  </div>

  <div class="container">
    <div class="toolbar">
      <h2>Enroll New Trainee</h2>
    </div>

    <?php if ($error !== null): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="/enroll.php">
      <div class="form-group">
        <label for="roll_no">Roll Number</label>
        <input id="roll_no" name="roll_no" placeholder="DESC-26-005" required>
      </div>
      <div class="form-group">
        <label for="full_name">Full Name</label>
        <input id="full_name" name="full_name" placeholder="Sample Trainee 05" required>
      </div>
      <div class="form-group">
        <label for="track">Training Track</label>
        <select id="track" name="track" required>
          <option value="Cloud Native & DevOps">Cloud Native &amp; DevOps</option>
          <option value="Network Administration">Network Administration</option>
          <option value="Web Engineering">Web Engineering</option>
        </select>
      </div>
      <div class="form-group">
        <label for="batch">Batch</label>
        <input id="batch" name="batch" value="Fall-2026" required>
      </div>
      <button class="btn" type="submit">Save Record</button>
      <a class="btn btn-secondary" href="/">Cancel</a>
    </form>
  </div>
</body>
</html>
