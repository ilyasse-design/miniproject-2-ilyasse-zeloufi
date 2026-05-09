<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$email = trim($_POST['email_input'] ?? '');
$password_input = $_POST['password_input'] ?? '';

if ($email === '' || $password_input === '') {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

$account = $stmt->fetch();

if (!$account) {
    die("No account found with this mail");
}

if (!password_verify($password_input, $account['password'])) {
    die("Password Incorrect");
}

if (!in_array($account['role'], ['agent', 'etudiant'], true)) {
    die("Role inconnu.");
}

$_SESSION['user'] = [
    "id" => $account['id'],
    "username" => $account['username'],
    "email" => $account['email'],
    "role" => $account['role']
];

if ($account['role'] === 'agent') {
    header("Location: dashboard.php");
    exit;
}

if ($account['role'] === 'etudiant') {
    header("Location: profile.php");
    exit;
}
