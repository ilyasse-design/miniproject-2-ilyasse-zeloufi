<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

$stmt = $pdo->query("
    SELECT id, firstname, lastname, code_student
    FROM students
    ORDER BY id DESC
");

$students = $stmt->fetchAll();

$pageTitle = "Créer une attestation";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Créer une attestation</h1>

<p><a href="index.php">Retour à la liste</a></p>

<?php if (isset($_GET['error']) && $_GET['error'] === 'no_student'): ?>
    <p class="danger">Veuillez choisir un étudiant.</p>
<?php endif; ?>

<?php if (empty($students)): ?>
    <p class="danger">
        Aucun étudiant trouvé. Vous devez d'abord ajouter un profil étudiant.
    </p>

    <a href="../students/create.php">Ajouter un profil étudiant</a>

<?php else: ?>

    <form action="store.php" method="POST">
        <label>Étudiant</label><br>

        <select name="student_id" required>
            <option value="">-- Choisir un étudiant --</option>

            <?php foreach ($students as $student): ?>
                <option value="<?= $student['id']; ?>">
                    <?= $student['firstname'] . " " . $student['lastname'] . " - " . $student['code_student']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <button type="submit">Créer</button>
    </form>

<?php endif; ?>

<?php require_once "../partials/footer.php"; ?>
