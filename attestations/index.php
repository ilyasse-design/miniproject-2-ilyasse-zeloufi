<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

$stmt = $pdo->query("
    SELECT 
        attestations.id,
        attestations.created_at,
        attestations.validated_at,
        students.firstname,
        students.lastname,
        students.code_student,
        users.username AS agent_username
    FROM attestations
    LEFT JOIN students ON attestations.student_id = students.id
    LEFT JOIN users ON attestations.agent_id = users.id
    ORDER BY attestations.id DESC
");

$attestations = $stmt->fetchAll();

$pageTitle = "Gestion des attestations";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Gestion des attestations</h1>

<p><a href="create.php">Créer une attestation</a></p>

<?php if (isset($_GET['success']) && $_GET['success'] === 'created'): ?>
    <p class="success">Attestation créée avec succès.</p>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
    <p class="danger">Attestation supprimée avec succès.</p>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Étudiant</th>
        <th>Code étudiant</th>
        <th>Agent</th>
        <th>Date création</th>
        <th>Date validation</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($attestations as $attestation): ?>
        <tr>
            <td><?= $attestation['id']; ?></td>
            <td><?= $attestation['firstname'] . " " . $attestation['lastname']; ?></td>
            <td><?= $attestation['code_student']; ?></td>
            <td><?= $attestation['agent_username']; ?></td>
            <td><?= $attestation['created_at']; ?></td>
            <td><?= $attestation['validated_at'] ?? "Non validée"; ?></td>
            <td>
                <?php if ($attestation['validated_at']): ?>
                    Validée
                <?php else: ?>
                    En attente
                <?php endif; ?>
            </td>
            <td>
                <a href="show.php?id=<?= $attestation['id']; ?>" class="action-link">Voir</a>
                <a href="delete.php?id=<?= $attestation['id']; ?>" class="action-link" onclick="return confirm('Voulez-vous vraiment supprimer cette attestation ?');">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once "../partials/footer.php"; ?>
