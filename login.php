<?php
require_once __DIR__ . '/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'student';
if ($username === '' || $password === '') {
    header('Location: index.php?error=' . urlencode('Username and password are required.'));
    exit;
}
if ($role === 'staff') {
    $stmt = $pdo->prepare('SELECT * FROM staff WHERE username = :u LIMIT 1');
} else {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE username = :u LIMIT 1');
}
$stmt->execute([':u' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $role;
    $_SESSION['username'] = $user['username'];
    $_SESSION['name'] = $user['name'];
    header('Location: ' . ($role === 'staff' ? 'staff_dashboard.php' : 'student_dashboard.php'));
    exit;
}
header('Location: index.php?error=' . urlencode('Invalid credentials. Please try again.'));
exit;
