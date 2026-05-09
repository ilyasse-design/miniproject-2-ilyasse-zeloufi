<?php

require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

if($_SERVER['REQUEST_METHOD'] !== "POST"){
    header("Location: index.php");
    exit;
}

$id = $_POST['id'] ?? '';
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = $_POST['role'] ?? '';

if ($id === '') {
    header("Location: index.php");
    exit;
}

if ($username === '' || $email === '' || $role === '') {
    header("Location: edit.php?id=" . $id . "&error=missing_fields");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: edit.php?id=" . $id . "&error=invalid_email");
    exit;
}

if (!in_array($role, ['agent', 'etudiant'], true)) {
    header("Location: edit.php?id=" . $id . "&error=invalid_role");
    exit;
}

$stmt = $pdo->prepare("UPDATE users SET username=?, email=?, role=? WHERE id =?");
$stmt->execute([$username,$email,$role,$id]);

header("Location: index.php?success=updated");
exit;
