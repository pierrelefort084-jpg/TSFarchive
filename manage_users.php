<?php
require 'auth.php';
require_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hash = password_hash($_POST["new_password"], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute([$_POST["new_username"], $hash, $_POST["role"]]);
}

$users = $pdo->query("SELECT id, username, role FROM users")->fetchAll();
?>
<h1>Gestion des comptes</h1>

<a href="dashboard.php">Retour</a>

<h2>Créer un compte</h2>
<form method="POST">
    <input type="text" name="new_username" placeholder="Nom d'utilisateur" required>
    <input type="password" name="new_password" placeholder="Mot de passe" required>
    <select name="role">
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
    </select>
    <button type="submit">Créer</button>
</form>

<h2>Liste des comptes</h2>
<table border="1">
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Rôle</th>
</tr>
<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u["id"] ?></td>
    <td><?= htmlspecialchars($u["username"]) ?></td>
    <td><?= htmlspecialchars($u["role"]) ?></td>
</tr>
<?php endforeach; ?>
</table>
