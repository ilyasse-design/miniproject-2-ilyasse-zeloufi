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
    UPDATE attestations
    SET validated_at = NOW()
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: show.php?id=" . $id . "&success=validated");
exit;