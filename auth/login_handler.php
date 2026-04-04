<?php
require __DIR__ . '/bootstrap.php';

// 1. Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request");
}

// 2. CSRF check
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    exit("Invalid CSRF token");
}

$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$stmt = $pdo->prepare("SELECT id, email, password_hash FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    exit("Invalid login");
}

// 3. Verify password
if (!password_verify($password, $user['password_hash'])) {
    exit("Invalid login");
}

// 4. Regenerate session for security
session_regenerate_id(true);

// 5. Store user session
$_SESSION['user_id'] = $user['id'];
$_SESSION['email']   = $user['email'];

header("Location: ../index.php");
exit;