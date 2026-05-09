<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = $_POST['id'] ?? '';
$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$date_of_birth = trim($_POST['date_of_birth'] ?? '');
$code_student = trim($_POST['code_student'] ?? '');
$cin = trim($_POST['cin'] ?? '');
$filiere = trim($_POST['filiere'] ?? '');
$user_id = $_POST['user_id'] ?? '';

if ($id === '') {
    header("Location: index.php");
    exit;
}

if ($firstname === '' || $lastname === '' || $date_of_birth === '' || $code_student === '' || $cin === '' || $filiere === '') {
    header("Location: edit.php?id=" . $id . "&error=missing_fields");
    exit;
}

if ($user_id === '') {
    header("Location: edit.php?id=" . $id . "&error=missing_account");
    exit;
}

$stmtAccount = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id = ? AND role = 'etudiant'");
$stmtAccount->execute([$user_id]);

if ($stmtAccount->fetchColumn() == 0) {
    header("Location: edit.php?id=" . $id . "&error=missing_account");
    exit;
}

$stmtLinkedAccount = $pdo->prepare("SELECT COUNT(*) FROM students WHERE user_id = ? AND id <> ?");
$stmtLinkedAccount->execute([$user_id, $id]);

if ($stmtLinkedAccount->fetchColumn() > 0) {
    header("Location: edit.php?id=" . $id . "&error=account_used");
    exit;
}

$stmt = $pdo->prepare("
    UPDATE students
    SET firstname = ?, lastname = ?, date_of_birth = ?, code_student = ?, cin = ?, filiere = ?, user_id = ?
    WHERE id = ?
");

$stmt->execute([
    $firstname,
    $lastname,
    $date_of_birth,
    $code_student,
    $cin,
    $filiere,
    $user_id,
    $id
]);

header("Location: index.php?success=updated");
exit;
