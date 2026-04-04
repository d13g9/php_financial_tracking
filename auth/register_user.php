<?php
require __DIR__ . '/bootstrap.php';

$email = "dlbtar@gmail.com";
$password = "StrongPassword123!";

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
$stmt->execute([$email, $hash]);

echo "User created!";
?>