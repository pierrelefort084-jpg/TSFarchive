<?php
require 'auth.php';
require_admin();

if (!isset($_GET["id"])) {
    die("ID manquant.");
}

$stmt = $pdo->prepare("DELETE FROM bans WHERE id = ?");
$stmt->execute([$_GET["id"]]);

header("Location: dashboard.php");
exit;
