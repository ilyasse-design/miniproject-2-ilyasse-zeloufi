<?php
require_once "config.php";
require_once "helpers.php";

requireLogin();
requireAgent();

$stmtUsers = $pdo->query("SELECT COUNT(*) AS total_users FROM users");
$totalUsers = $stmtUsers->fetch();

$stmtStudents = $pdo->query("SELECT COUNT(*) AS total_students FROM students");
$totalStudents = $stmtStudents->fetch();

$stmtAttestations = $pdo->query("SELECT COUNT(*) AS total_attestations FROM attestations");
$totalAttestations = $stmtAttestations->fetch();

$pageTitle = "Dashboard agent";
$cssPath = "style.css";
$basePath = "";
require_once "partials/header.php";
require_once "partials/nav.php";
?>

<h1>Dashboard agent</h1>

<p>Bienvenue <?= $_SESSION['user']['username']; ?></p>

<hr>

<h2>Statistiques</h2>

<ul>
    <li>Total users : <?= $totalUsers['total_users'] ?? 0; ?></li>
    <li>Total students : <?= $totalStudents['total_students'] ?? 0; ?></li>
    <li>Total attestations : <?= $totalAttestations['total_attestations'] ?? 0; ?></li>
</ul>

<hr>

<h2>Actions rapides</h2>

<ul>
    <li>
        <a href="users/create.php">Ajouter un compte agent / étudiant</a>
    </li>
    <li>
        <a href="students/create.php">Ajouter un profil étudiant</a>
    </li>
    <li>
        <a href="attestations/create.php">Créer une attestation</a>
    </li>
</ul>

<?php require_once "partials/footer.php"; ?>
