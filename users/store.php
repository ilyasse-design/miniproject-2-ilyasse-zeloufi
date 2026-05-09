<?php

require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

if($_SERVER['REQUEST_METHOD'] !== "POST"){
    header("Location: create.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password_input = trim($_POST['password'] ?? '');
$role = $_POST['role'] ?? '';

if ($username === '' || $email === '' || $password_input === '' || $role === '') {
    header("Location: create.php?error=missing_fields");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: create.php?error=invalid_email");
    exit;
}

if (!in_array($role, ['agent', 'etudiant'], true)) {
    header("Location: create.php?error=invalid_role");
    exit;
}

$password_hash = password_hash($password_input, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (username, email , password ,role ) VALUES (?,?,?,?)");
$stmt->execute([$username,$email,$password_hash,$role]);

header("Location: index.php?success=created");
exit;
