<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: create.php");
    exit;
}

$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$date_of_birth = trim($_POST['date_of_birth'] ?? '');
$code_student = trim($_POST['code_student'] ?? '');
$cin = trim($_POST['cin'] ?? '');
$filiere = trim($_POST['filiere'] ?? '');
$user_id = $_POST['user_id'] ?? '';

if ($firstname === '' || $lastname === '' || $date_of_birth === '' || $code_student === '' || $cin === '' || $filiere === '') {
    header("Location: create.php?error=missing_fields");
    exit;
}

if ($user_id === '') {
    header("Location: create.php?error=missing_account");
    exit;
}

$stmtAccount = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id = ? AND role = 'etudiant'");
$stmtAccount->execute([$user_id]);

if ($stmtAccount->fetchColumn() == 0) {
    header("Location: create.php?error=missing_account");
    exit;
}

$stmtLinkedAccount = $pdo->prepare("SELECT COUNT(*) FROM students WHERE user_id = ?");
$stmtLinkedAccount->execute([$user_id]);

if ($stmtLinkedAccount->fetchColumn() > 0) {
    header("Location: create.php?error=account_used");
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO students (
        firstname,
        lastname,
        date_of_birth,
        code_student,
        cin,
        filiere,
        user_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $firstname,
    $lastname,
    $date_of_birth,
    $code_student,
    $cin,
    $filiere,
    $user_id
]);

header("Location: index.php?success=created");
exit;
