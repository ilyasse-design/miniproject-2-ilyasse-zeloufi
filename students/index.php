<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

$stmt = $pdo->query("
    SELECT students.id, students.firstname, students.lastname, students.code_student,
           students.cin, students.filiere, users.email
    FROM students
    LEFT JOIN users ON students.user_id = users.id
    ORDER BY students.id DESC
");

$students = $stmt->fetchAll();

$pageTitle = "Gestion des étudiants";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Gestion des étudiants</h1>

<p><a href="create.php">Ajouter étudiant</a></p>

<?php if (isset($_GET['success']) && $_GET['success'] === 'created'): ?>
    <p class="success">Étudiant ajouté avec succès.</p>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
    <p class="success">Étudiant modifié avec succès.</p>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
    <p class="danger">Étudiant supprimé avec succès.</p>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Nom complet</th>
        <th>Code étudiant</th>
        <th>CIN</th>
        <th>Filière</th>
        <th>Email compte</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $student): ?>
        <tr>
            <td><?= $student['id']; ?></td>
            <td><?= $student['firstname'] . " " . $student['lastname']; ?></td>
            <td><?= $student['code_student']; ?></td>
            <td><?= $student['cin']; ?></td>
            <td><?= $student['filiere']; ?></td>
            <td><?= $student['email']; ?></td>
            <td>
                <a href="show.php?id=<?= $student['id']; ?>" class="action-link">Voir</a>
                <a href="edit.php?id=<?= $student['id']; ?>" class="action-link">Modifier</a>
                <a href="delete.php?id=<?= $student['id']; ?>" class="action-link" onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once "../partials/footer.php"; ?>
