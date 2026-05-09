<?php

require_once "config.php";
require_once "helpers.php";


requireLogin();

$user = currentUser();
$stmt = $pdo->prepare("SELECT * FROM students WHERE user_id = ? ");
$stmt->execute([$user['id']]);

$student = $stmt->fetch();

if(!$student){
    $pageTitle = "Profil étudiant";
    $cssPath = "style.css";
    $basePath = "";
    require_once "partials/header.php";
    require_once "partials/nav.php";
    ?>

    <h1>Profil étudiant</h1>
    <p class="danger">Aucun profil étudiant n’est lié à ce compte. Veuillez contacter l’administration.</p>

    <?php
    require_once "partials/footer.php";
    exit;
}

$stmtAttestations = $pdo->prepare("
    SELECT id, created_at, validated_at
    FROM attestations
    WHERE student_id = ?
    ORDER BY id DESC
");
$stmtAttestations->execute([$student['id']]);
$attestations = $stmtAttestations->fetchAll();

$pageTitle = "Profil étudiant";
$cssPath = "style.css";
$basePath = "";
require_once "partials/header.php";
require_once "partials/nav.php";
?>

<h1>Profil étudiant</h1>

<p><strong>Nom complet :</strong> <?= $student['firstname']." ". $student['lastname']; ?></p>
<p><strong>Code étudiant :</strong> <?= $student['code_student']; ?></p>
<p><strong>CIN :</strong> <?= $student['cin']; ?></p>
<p><strong>Filière :</strong> <?= $student['filiere']; ?></p>
<p><strong>Date de naissance :</strong> <?= $student['date_of_birth']; ?></p>

<h2>Mes attestations</h2>

<?php if (empty($attestations)): ?>
    <p>Aucune attestation trouvée.</p>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Date création</th>
            <th>Date validation</th>
            <th>Statut</th>
        </tr>

        <?php foreach ($attestations as $attestation): ?>
            <tr>
                <td><?= $attestation['id']; ?></td>
                <td><?= $attestation['created_at']; ?></td>
                <td><?= $attestation['validated_at'] ?? "Non validée"; ?></td>
                <td>
                    <?php if ($attestation['validated_at']): ?>
                        Validée
                    <?php else: ?>
                        En attente
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require_once "partials/footer.php"; ?>
