<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT students.*, users.username, users.email
    FROM students
    LEFT JOIN users ON students.user_id = users.id
    WHERE students.id = ?
");

$stmt->execute([$id]);

$student = $stmt->fetch();

if (!$student) {
    die("Étudiant introuvable.");
}

$pageTitle = "Détail étudiant";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Détail étudiant</h1>

<p><a href="index.php">Retour à la liste</a></p>

<p><strong>ID :</strong> <?= $student['id']; ?></p>
<p><strong>Nom complet :</strong> <?= $student['firstname'] . " " . $student['lastname']; ?></p>
<p><strong>Date de naissance :</strong> <?= $student['date_of_birth']; ?></p>
<p><strong>Code étudiant :</strong> <?= $student['code_student']; ?></p>
<p><strong>CIN :</strong> <?= $student['cin']; ?></p>
<p><strong>Filière :</strong> <?= $student['filiere']; ?></p>

<hr>

<h2>Compte lié</h2>

<?php if ($student['user_id']): ?>
    <p><strong>Username :</strong> <?= $student['username']; ?></p>
    <p><strong>Email :</strong> <?= $student['email']; ?></p>
<?php else: ?>
    <p>Aucun compte utilisateur lié.</p>
<?php endif; ?>

<?php require_once "../partials/footer.php"; ?>
