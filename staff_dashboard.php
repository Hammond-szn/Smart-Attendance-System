<?php
require_once __DIR__ . '/db.php';
session_start();
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header('Location: index.php');
    exit;
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'add_student') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $number = trim($_POST['number'] ?? '');
        $Department = trim($_POST['Department'] ?? '');
        $rollno = trim($_POST['rollno'] ?? '');
        if ($username === '' || $password === '' || $confirm === '' || $name === '') {
            $message = 'Student username, password, name, and confirmation are required.';
        } elseif ($password !== $confirm) {
            $message = 'Passwords do not match.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO students (username, password, name, number, Department, rollno) VALUES (:u,:p,:n,:num,:c,:r)');
            try {
                $stmt->execute([
                    ':u' => $username,
                    ':p' => $hash,
                    ':n' => $name,
                    ':num' => $number,
                    ':c' => $Department,
                    ':r' => $rollno,
                ]);
                $message = 'Student added successfully.';
            } catch (PDOException $e) {
                $message = 'Unable to add student: ' . htmlspecialchars($e->getMessage());
            }
        }
    } elseif (($_POST['action'] ?? '') === 'mark_attendance') {
        $attendanceDate = trim($_POST['attendance_date'] ?? '');
        $attendance = $_POST['attendance'] ?? [];
        if ($attendanceDate === '') {
            $message = 'Attendance date is required.';
        } else {
            foreach ($attendance as $studentId => $status) {
                if (!in_array($status, ['present', 'absent'], true)) {
                    continue;
                }
                $stmt = $pdo->prepare('INSERT INTO attendance_records (student_id, date, status, marked_by_staff_id) VALUES (:sid, :date, :status, :staff)
                    ON CONFLICT(student_id, date) DO UPDATE SET status = excluded.status, marked_by_staff_id = excluded.marked_by_staff_id, marked_at = CURRENT_TIMESTAMP');
                $stmt->execute([
                    ':sid' => $studentId,
                    ':date' => $attendanceDate,
                    ':status' => $status,
                    ':staff' => $_SESSION['user_id'],
                ]);
            }
            $message = 'Attendance saved for ' . htmlspecialchars($attendanceDate) . '.';
        }
    }
}
$studentCount = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$staffCount = $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn();
$presentCount = $pdo->query("SELECT COUNT(*) FROM attendance_records WHERE status = 'present'")->fetchColumn();
$absentCount = $pdo->query("SELECT COUNT(*) FROM attendance_records WHERE status = 'absent'")->fetchColumn();
$students = $pdo->query('SELECT * FROM students ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
$recentRecords = $pdo->query('SELECT ar.date, ar.status, s.name AS student_name FROM attendance_records ar JOIN students s ON ar.student_id = s.id ORDER BY ar.date DESC, s.name ASC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Attendance System</a>
    <div class="d-flex">
      <span class="navbar-text me-3">Staff: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <a class="btn btn-light" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<main class="container py-4">
  <div class="row mb-4">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="card-title">Staff Dashboard</h2>
          <p class="text-muted">Use the sections below to manage student registration and attendance.</p>
          <?php if ($message): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
          <?php endif; ?>
          <div class="row">
            <div class="col-sm-4">
              <div class="stat-card p-3 mb-3">
                <h5>Students</h5>
                <strong><?php echo $studentCount; ?></strong>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-card p-3 mb-3">
                <h5>Staffs</h5>
                <strong><?php echo $staffCount; ?></strong>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-card p-3 mb-3">
                <h5>Attendance Records</h5>
                <strong><?php echo $presentCount + $absentCount; ?></strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Quick Attendance</h5>
          <p class="mb-1"><strong>Present</strong>: <?php echo $presentCount; ?></p>
          <p class="mb-1"><strong>Absent</strong>: <?php echo $absentCount; ?></p>
        </div>
      </div>
    </div>
  </div>
  <div class="row gy-4">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3>Mark Attendance</h3>
          <form method="post">
            <input type="hidden" name="action" value="mark_attendance">
            <div class="mb-3">
              <label class="form-label">Attendance date</label>
              <input class="form-control" type="date" name="attendance_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="table-responsive">
              <table class="table table-sm align-middle">
                <thead>
                  <tr><th>Student</th><th class="text-center">Present</th><th class="text-center">Absent</th></tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($student['name']); ?> <small class="text-muted"><?php echo htmlspecialchars($student['rollno']); ?></small></td>
                    <td class="text-center"><input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="present" checked></td>
                    <td class="text-center"><input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="absent"></td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <button class="btn btn-success" type="submit">Save Attendance</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3>Add New Student</h3>
          <form method="post">
            <input type="hidden" name="action" value="add_student">
            <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
            <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
            <div class="mb-3"><label class="form-label">Confirm Password</label><input class="form-control" type="password" name="confirm_password" required></div>
            <div class="mb-3"><label class="form-label">Phone / Number</label><input class="form-control" name="number"></div>
            <div class="mb-3"><label class="form-label">Department</label><input class="form-control" name="Department"></div>
            <div class="mb-3"><label class="form-label">Student ID</label><input class="form-control" name="rollno"></div>
            <button class="btn btn-primary" type="submit">Add Student</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="row mt-4">
    <div class="col">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3>Recent Attendance Records</h3>
          <?php if ($recentRecords): ?>
            <div class="table-responsive">
              <table class="table table-sm">
                <thead><tr><th>Date</th><th>Student</th><th>Status</th></tr></thead>
                <tbody>
                  <?php foreach ($recentRecords as $record): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($record['date']); ?></td>
                      <td><?php echo htmlspecialchars($record['student_name']); ?></td>
                      <td><?php echo ucfirst(htmlspecialchars($record['status'])); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted">No attendance records yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</main>
</body>
</html>
