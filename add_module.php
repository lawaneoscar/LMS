<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'promoter') exit;
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO modules (title, description) VALUES (?, ?)");
    $stmt->execute([$_POST['title'], $_POST['description']]);
    header('Location: modules.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter module</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar">...</div><div class="main-content">
<h1>Nouveau module</h1>
<form method="post"><input type="text" name="title" required><textarea name="description"></textarea><button type="submit">Créer</button></form>
</div></body></html>