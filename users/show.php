<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT id, username, email, role FROM users WHERE id = ?");
$stmt->execute([$id]);

$user = $stmt->fetch();

if (!$user) {
    die("Utilisateur introuvable");
}

$pageTitle = "Détails utilisateur";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Détails utilisateur</h1>

<p><a href="index.php">Retour à la liste</a></p>

<p><strong>ID :</strong> <?= $user['id']; ?></p>
<p><strong>Username :</strong> <?= $user['username']; ?></p>
<p><strong>Email :</strong> <?= $user['email']; ?></p>
<p><strong>Role :</strong> <?= $user['role']; ?></p>

<?php require_once "../partials/footer.php"; ?>
