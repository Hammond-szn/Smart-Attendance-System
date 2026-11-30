<?php
require_once __DIR__ . '/db.php';
session_start();
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student) {
    session_destroy();
    header('Location: index.php?error=' . urlencode('Student profile not found.'));
    exit;
}
$presentCount = $pdo->prepare("SELECT COUNT(*) FROM attendance_records WHERE student_id = :id AND status = 'present'");
$presentCount->execute([':id' => $student['id']]);
$presentTotal = $presentCount->fetchColumn();
$absentCount = $pdo->prepare("SELECT COUNT(*) FROM attendance_records WHERE student_id = :id AND status = 'absent'");
$absentCount->execute([':id' => $student['id']]);
$absentTotal = $absentCount->fetchColumn();
$recentRecords = $pdo->prepare('SELECT date, status FROM attendance_records WHERE student_id = :id ORDER BY date DESC LIMIT 10');
$recentRecords->execute([':id' => $student['id']]);
$recent = $recentRecords->fetchAll(PDO::FETCH_ASSOC);
$totalDays = $presentTotal + $absentTotal;
$attendanceRate = $totalDays ? round($presentTotal / $totalDays * 100) : 0;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Attendance System</a>
    <div class="d-flex">
      <span class="navbar-text me-3">Student: <?php echo htmlspecialchars($student['name']); ?></span>
      <a class="btn btn-light" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<main class="container py-4">
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2>Your Profile</h2>
          <table class="table table-borderless">
            <tr><th>Username</th><td><?php echo htmlspecialchars($student['username']); ?></td></tr>
            <tr><th>Name</th><td><?php echo htmlspecialchars($student['name']); ?></td></tr>
            <tr><th>ID No.</th><td><?php echo htmlspecialchars($student['rollno']); ?></td></tr>
            <tr><th>Number</th><td><?php echo htmlspecialchars($student['number']); ?></td></tr>
            <tr><th>Department</th><td><?php echo htmlspecialchars($student['Department']); ?></td></tr>
            <tr><th>Joined</th><td><?php echo htmlspecialchars($student['created_at']); ?></td></tr>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2>Attendance Summary</h2>
          <p><strong>Present</strong>: <?php echo $presentTotal; ?></p>
          <p><strong>Absent</strong>: <?php echo $absentTotal; ?></p>
          <p><strong>Rate</strong>: <?php echo $attendanceRate; ?>%</p>
          <?php if ($recent): ?>
            <div class="table-responsive">
              <table class="table table-sm">
                <thead><tr><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                  <?php foreach ($recent as $record): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($record['date']); ?></td>
                      <td><?php echo ucfirst(htmlspecialchars($record['status'])); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted">No attendance records available yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</main>
</body>
</html>
