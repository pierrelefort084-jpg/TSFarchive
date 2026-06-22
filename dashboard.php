<?php
require 'auth.php';
require_staff_or_admin();

$bans = $pdo->query("SELECT * FROM bans ORDER BY ban_date DESC")->fetchAll();
?>
<h1>Panneau des signalements</h1>

<p>Connecté en tant que <?= htmlspecialchars($_SESSION["username"]) ?> (<?= htmlspecialchars($_SESSION["role"]) ?>)</p>

<a href="add_ban.php">Ajouter un signalement</a>

<?php if ($_SESSION["role"] === "admin"): ?>
 | <a href="manage_users.php">Gérer les comptes</a>
<?php endif; ?>

 | <a href="logout.php">Déconnexion</a>

<table border="1">
<tr>
    <th>Nom</th>
    <th>Discord</th>
    <th>IP</th>
    <th>Raison</th>
    <th>Date</th>
    <?php if ($_SESSION["role"] === "admin"): ?>
    <th>Actions</th>
    <?php endif; ?>
</tr>

<?php foreach ($bans as $b): ?>
<tr>
    <td><?= htmlspecialchars($b["player_name"]) ?></td>
    <td><?= htmlspecialchars($b["discord_id"]) ?></td>
    <td><?= htmlspecialchars($b["ip_address"]) ?></td>
    <td><?= htmlspecialchars($b["reason"]) ?></td>
    <td><?= htmlspecialchars($b["ban_date"]) ?></td>

    <?php if ($_SESSION["role"] === "admin"): ?>
    <td><a href="delete_ban.php?id=<?= $b["id"] ?>">Supprimer</a></td>
    <?php endif; ?>
</tr>
<?php endforeach; ?>
</table>
