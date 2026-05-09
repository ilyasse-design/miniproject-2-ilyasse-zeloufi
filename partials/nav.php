<?php
$basePath = $basePath ?? "";
$currentRole = $_SESSION['user']['role'] ?? null;
?>
<div class="nav">
    <?php if ($currentRole === 'agent'): ?>
        <a href="<?= $basePath; ?>dashboard.php">Dashboard</a>
        <a href="<?= $basePath; ?>users/index.php">Utilisateurs</a>
        <a href="<?= $basePath; ?>students/index.php">Étudiants</a>
        <a href="<?= $basePath; ?>attestations/index.php">Attestations</a>
        <a href="<?= $basePath; ?>logout.php">Déconnexion</a>
    <?php elseif ($currentRole === 'etudiant'): ?>
        <a href="<?= $basePath; ?>profile.php">Profil</a>
        <a href="<?= $basePath; ?>logout.php">Déconnexion</a>
    <?php else: ?>
        <a href="<?= $basePath; ?>index.php">Connexion</a>
    <?php endif; ?>
</div>
