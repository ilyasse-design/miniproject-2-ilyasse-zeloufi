<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

$stmt = $pdo->query("SELECT id,username,email, role FROM users ORDER BY id DESC");
$users = $stmt->fetchall();

$pageTitle = "Gestion des utilisateurs";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Gestion des utilisateurs</h1>

<p><a href="create.php">Ajouter un utilisateur</a></p>

<?php if (isset($_GET['success']) && $_GET['success'] === 'created'): ?>
    <p class="success">Utilisateur ajouté avec succès.</p>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
    <p class="success">Utilisateur modifié avec succès.</p>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
    <p class="danger">Utilisateur supprimé avec succès.</p>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id']; ?></td>
            <td><?= $user['username']; ?></td>
            <td><?= $user['email']; ?></td>
            <td><?= $user['role']; ?></td>
            <td>
                <a href="show.php?id=<?= $user['id']; ?>" class="action-link">Voir</a>
                <a href="edit.php?id=<?= $user['id']; ?>" class="action-link">Modifier</a>
                <a href="delete.php?id=<?= $user['id']; ?>" class="action-link" onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once "../partials/footer.php"; ?>
