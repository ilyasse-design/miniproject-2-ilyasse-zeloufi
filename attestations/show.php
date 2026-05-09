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
    SELECT 
        attestations.id,
        attestations.created_at,
        attestations.validated_at,
        students.firstname,
        students.lastname,
        students.code_student,
        students.cin,
        students.filiere,
        users.username AS agent_username
    FROM attestations
    LEFT JOIN students ON attestations.student_id = students.id
    LEFT JOIN users ON attestations.agent_id = users.id
    WHERE attestations.id = ?
");

$stmt->execute([$id]);
$attestation = $stmt->fetch();

if (!$attestation) {
    die("Attestation introuvable.");
}

$pageTitle = "Détail attestation";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Détail attestation</h1>

<p><a href="index.php">Retour à la liste</a></p>

<?php if (isset($_GET['success']) && $_GET['success'] === 'validated'): ?>
    <p class="success">Attestation validée avec succès.</p>
<?php endif; ?>

<p><strong>ID :</strong> <?= $attestation['id']; ?></p>
<p><strong>Étudiant :</strong> <?= $attestation['firstname'] . " " . $attestation['lastname']; ?></p>
<p><strong>Code étudiant :</strong> <?= $attestation['code_student']; ?></p>
<p><strong>CIN :</strong> <?= $attestation['cin']; ?></p>
<p><strong>Filière :</strong> <?= $attestation['filiere']; ?></p>
<p><strong>Agent :</strong> <?= $attestation['agent_username']; ?></p>
<p><strong>Date création :</strong> <?= $attestation['created_at']; ?></p>
<p><strong>Date validation :</strong> <?= $attestation['validated_at'] ?? "Non validée"; ?></p>

<?php if (!$attestation['validated_at']): ?>
    <p>
        <a href="validate.php?id=<?= $attestation['id']; ?>" onclick="return confirm('Valider cette attestation ?');">Valider</a>
    </p>
<?php else: ?>
    <p class="success">Cette attestation est déjà validée.</p>
<?php endif; ?>

<?php require_once "../partials/footer.php"; ?>
