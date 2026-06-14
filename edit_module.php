<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'promoter') exit;
require_once '../includes/db.php';
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE modules SET title=?, description=? WHERE id=?");
    $stmt->execute([$_POST['title'], $_POST['description'], $id]);
    header('Location: modules.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM modules WHERE id=?");
$stmt->execute([$id]);
$module = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier module</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar">...</div><div class="main-content">
<h1>Modifier module</h1>
<form method="post"><input type="text" name="title" value="<?= htmlspecialchars($module['title']) ?>" required><textarea name="description"><?= htmlspecialchars($module['description']) ?></textarea><button type="submit">Enregistrer</button></form>
</div></body></html>