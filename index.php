<?php
$pageTitle = "Connexion";
$cssPath = "style.css";
require_once "partials/header.php";
?>

<h1>Connexion</h1>

<form action="login.php" method="POST">
    <input type="email" name="email_input" placeholder="Entrez votre email" required>
    <br><br>
    <input type="password" name="password_input" id="ps1" placeholder="Entrez votre mot de passe" required>
    <br><br>

    <button type="submit">Se connecter</button>
</form>

<?php require_once "partials/footer.php"; ?>
