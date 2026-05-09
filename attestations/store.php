<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: create.php");
    exit;
}

$student_id = trim($_POST['student_id'] ?? '');

if ($student_id === '') {
    header("Location: create.php?error=no_student");
    exit;
}

$stmtStudent = $pdo->prepare("SELECT COUNT(*) FROM students WHERE id = ?");
$stmtStudent->execute([$student_id]);

if ($stmtStudent->fetchColumn() == 0) {
    header("Location: create.php?error=no_student");
    exit;
}

$agent_id = currentUser()['id'];

$stmt = $pdo->prepare("
    INSERT INTO attestations (student_id, agent_id, created_at, validated_at)
    VALUES (?, ?, NOW(), NULL)
");

$stmt->execute([$student_id, $agent_id]);

header("Location: index.php?success=created");
exit;
