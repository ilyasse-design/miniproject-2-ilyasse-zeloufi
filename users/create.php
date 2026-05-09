<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

$pageTitle = "Ajouter un utilisateur";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Ajouter un utilisateur</h1>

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

<form action="store.php" method="post">
    <label>Username</label><br>
    <input type="text" name="username" required>
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Role</label><br>
    <select name="role" required>
        <option value="">-- Choisir un rôle --</option>
        <option value="agent">Agent</option>
        <option value="etudiant">Etudiant</option>
    </select>
    <br><br>

    <button type="submit">Enregistrer</button>
</form>

<?php require_once "../partials/footer.php"; ?>
