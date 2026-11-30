<?php
require_once __DIR__ . '/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$role = $_POST['role'] ?? 'student';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
$name = trim($_POST['name'] ?? '');
$number = trim($_POST['number'] ?? '');
$Department = trim($_POST['Department'] ?? '');
$rollno = trim($_POST['rollno'] ?? '');
if ($username === '' || $password === '' || $confirm === '' || $name === '') {
    header('Location: index.php?error=' . urlencode('All required fields must be filled.'));
    exit;
}
if ($password !== $confirm) {
    header('Location: index.php?error=' . urlencode('Passwords do not match.'));
    exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
try {
    if ($role === 'staff') {
        $stmt = $pdo->prepare('INSERT INTO staff (username, password, name) VALUES (:u, :p, :n)');
        $stmt->execute([':u' => $username, ':p' => $hash, ':n' => $name]);
        $userId = $pdo->lastInsertId();
        $_SESSION['user_id'] = $userId;
        $_SESSION['role'] = 'staff';
    } else {
        $stmt = $pdo->prepare('INSERT INTO students (username, password, name, number, Department, rollno) VALUES (:u, :p, :n, :num, :c, :r)');
        $stmt->execute([':u' => $username, ':p' => $hash, ':n' => $name, ':num' => $number, ':c' => $Department, ':r' => $rollno]);
        $userId = $pdo->lastInsertId();
        $_SESSION['user_id'] = $userId;
        $_SESSION['role'] = 'student';
    }
    $_SESSION['username'] = $username;
    $_SESSION['name'] = $name;
    header('Location: ' . ($_SESSION['role'] === 'staff' ? 'staff_dashboard.php' : 'student_dashboard.php'));
    exit;
} catch (PDOException $e) {
    $message = 'Registration failed: ' . htmlspecialchars($e->getMessage());
    header('Location: index.php?error=' . urlencode($message));
    exit;
}
