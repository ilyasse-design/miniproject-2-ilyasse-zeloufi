<?php
require_once "../config.php";
require_once "../helpers.php";

requireLogin();
requireAgent();

$stmt = $pdo->query("SELECT id, username, email FROM users WHERE role = 'etudiant' ORDER BY id DESC");
$studentAccounts = $stmt->fetchAll();

$pageTitle = "Ajouter étudiant";
$cssPath = "../style.css";
$basePath = "../";
require_once "../partials/header.php";
require_once "../partials/nav.php";
?>

<h1>Ajouter étudiant</h1>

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

<form action="store.php" method="POST">
    <label>Prénom</label><br>
    <input type="text" name="firstname" required>
    <br><br>

    <label>Nom</label><br>
    <input type="text" name="lastname" required>
    <br><br>

    <label>Date de naissance</label><br>
    <input type="date" name="date_of_birth" required>
    <br><br>

    <label>Code étudiant</label><br>
    <input type="text" name="code_student" required>
    <br><br>

    <label>CIN</label><br>
    <input type="text" name="cin" required>
    <br><br>

    <label>Filière</label><br>
    <input type="text" name="filiere" required>
    <br><br>

    <label>Compte utilisateur étudiant</label><br>
    <select name="user_id" required>
        <option value="">-- Choisir un compte étudiant --</option>

        <?php foreach ($studentAccounts as $account): ?>
            <option value="<?= $account['id']; ?>">
                <?= $account['username'] . " - " . $account['email']; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Enregistrer</button>
</form>

<?php require_once "../partials/footer.php"; ?>
