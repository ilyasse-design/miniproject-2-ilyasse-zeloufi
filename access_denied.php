<?php
require_once "config.php";

$pageTitle = "Accès refusé";
$cssPath = "style.css";
$basePath = "";
require_once "partials/header.php";
require_once "partials/nav.php";
?>

<h1>Accès refusé</h1>
<p>Vous n'êtes pas autorisé à visiter cette page.</p>

<p><a href="index.php">Retour à la connexion</a></p>

<?php require_once "partials/footer.php"; ?>
