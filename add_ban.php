<?php
require 'auth.php';
require_staff_or_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("INSERT INTO bans (player_name, discord_id, ip_address, reason, ban_date)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST["player_name"],
        $_POST["discord_id"],
        $_POST["ip_address"],
        $_POST["reason"],
        $_POST["ban_date"]
    ]);
    header("Location: dashboard.php");
    exit;
}
?>
<form method="POST">
    <input type="text" name="player_name" placeholder="Nom du joueur" required>
    <input type="text" name="discord_id" placeholder="ID Discord">
    <input type="text" name="ip_address" placeholder="IP">
    <textarea name="reason" placeholder="Raison du signalement" required></textarea>
    <input type="date" name="ban_date" required>
    <button type="submit">Ajouter</button>
</form>
