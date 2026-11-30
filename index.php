<?php
require_once __DIR__ . '/db.php';
session_start();
if (!empty($_SESSION['role'])) {
    header('Location: ' . ($_SESSION['role'] === 'staff' ? 'staff_dashboard.php' : 'student_dashboard.php'));
    exit;
}
$error = trim($_GET['error'] ?? '');
$status = trim($_GET['status'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smart Attendance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body class="landing-page">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Smart Attendance</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#login-section">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="#register-section">Register</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-5" >
    <div class="row gx-5 align-items-center">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm hero-card">
                <div class="card-body" align="center">
                    <h1 class="display-6">One portal for staff and students</h1>
                    <p class="lead">Login, register, and manage attendance using a single modern landing page. Staff can add students, mark daily attendance, and review reports. Students can view their personal attendance history.</p>
                    <ul class="list-group list-group-flush mt-4">
                        <li class="list-group-item">Role-based dashboards</li>
                        <li class="list-group-item">Secure PHP / SQLite backend</li>
                        <li class="list-group-item">Attendance history and summaries</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($status): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($status); ?></div>
            <?php endif; ?>
            <div class="card shadow-sm mb-4" id="login-section">
                <div class="card-body">
                    <h2 class="card-title">Login</h2>
                    <form action="login.php" method="post" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="student">Student</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
            <div class="card shadow-sm" id="register-section">
                <div class="card-body">
                    <h2 class="card-title">Register</h2>
                    <form action="register.php" method="post" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="register">
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" id="register-role" class="form-select" onchange="toggleStudentFields()">
                                <option value="student">Student</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>
                        </div>
                        <div class="student-only mt-3">
                            <div class="mb-3">
                                <label class="form-label">Student ID</label>
                                <input type="text" class="form-control" name="rollno">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone / Number</label>
                                <input type="text" class="form-control" name="number">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <input type="text" class="form-control" name="Department">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Create Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
function toggleStudentFields() {
    const role = document.getElementById('register-role').value;
    document.querySelectorAll('.student-only').forEach(el => {
        el.style.display = role === 'student' ? 'block' : 'none';
    });
}
toggleStudentFields();
(function () {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
</body>
</html>
