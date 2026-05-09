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

$stmt = $pdo->prepare("SELECT id, username, email, role FROM users WHERE id = ?");
$stmt->execute([$id]);

$user = $stmt->fetch();

if (!$user) {
    die("User not found");
}

$pageTitle = "Modifier utilisateur";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Modifier utilisateur</h1>

<p><a href="index.php">Retour à la liste</a></p>

<?php if (isset($_GET['error']) && $_GET['error'] === 'missing_fields'): ?>
    <p class="danger">Veuillez remplir tous les champs obligatoires.</p>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_email'): ?>
    <p class="danger">Email invalide.</p>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_role'): ?>
    <p class="danger">Rôle invalide.</p>
<?php endif; ?>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $user['id']; ?>">

    <label>Username</label><br>
    <input type="text" name="username" value="<?= $user['username']; ?>" required>
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= $user['email']; ?>" required>
    <br><br>

    <label>Role</label><br>
    <select name="role" required>
        <option value="agent" <?= $user['role'] === 'agent' ? 'selected' : ''; ?>>Agent</option>
        <option value="etudiant" <?= $user['role'] === 'etudiant' ? 'selected' : ''; ?>>Etudiant</option>
    </select>
    <br><br>

    <button type="submit">Modifier</button>
</form>

<?php require_once "../partials/footer.php"; ?>
