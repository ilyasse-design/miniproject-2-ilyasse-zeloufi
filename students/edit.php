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

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);

$student = $stmt->fetch();

if (!$student) {
    die("Étudiant introuvable.");
}

$stmtAccounts = $pdo->query("SELECT id, username, email FROM users WHERE role = 'etudiant' ORDER BY id DESC");
$studentAccounts = $stmtAccounts->fetchAll();

$pageTitle = "Modifier étudiant";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Modifier étudiant</h1>

<p><a href="index.php">Retour à la liste</a></p>

<?php if (isset($_GET['error']) && $_GET['error'] === 'missing_fields'): ?>
    <p class="danger">Veuillez remplir tous les champs obligatoires.</p>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'missing_account'): ?>
    <p class="danger">Veuillez choisir un compte étudiant lié.</p>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'account_used'): ?>
    <p class="danger">Ce compte etudiant est deja lie a un autre profil.</p>
<?php endif; ?>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $student['id']; ?>">

    <label>Prénom</label><br>
    <input type="text" name="firstname" value="<?= $student['firstname']; ?>" required>
    <br><br>

    <label>Nom</label><br>
    <input type="text" name="lastname" value="<?= $student['lastname']; ?>" required>
    <br><br>

    <label>Date de naissance</label><br>
    <input type="date" name="date_of_birth" value="<?= $student['date_of_birth']; ?>" required>
    <br><br>

    <label>Code étudiant</label><br>
    <input type="text" name="code_student" value="<?= $student['code_student']; ?>" required>
    <br><br>

    <label>CIN</label><br>
    <input type="text" name="cin" value="<?= $student['cin']; ?>" required>
    <br><br>

    <label>Filière</label><br>
    <input type="text" name="filiere" value="<?= $student['filiere']; ?>" required>
    <br><br>

    <label>Compte utilisateur étudiant</label><br>
    <select name="user_id" required>
        <option value="">-- Choisir un compte étudiant --</option>

        <?php foreach ($studentAccounts as $account): ?>
            <option value="<?= $account['id']; ?>" <?= $student['user_id'] == $account['id'] ? 'selected' : ''; ?>>
                <?= $account['username'] . " - " . $account['email']; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Modifier</button>
</form>

<?php require_once "../partials/footer.php"; ?>
