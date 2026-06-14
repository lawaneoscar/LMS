<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'promoter') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$stmt = $pdo->query("SELECT * FROM modules ORDER BY created_at DESC");
$modules = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des modules</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <h2>Promoteur</h2>
        <a href="modules.php">Modules</a>
        <a href="assign_courses.php">Assigner cours</a>
        <a href="certificates.php">Certificats</a>
        <a href="../logout.php">Déconnexion</a>
    </div>
    <div class="main-content">
        <h1>Modules</h1>
        <a href="add_module.php" class="btn">+ Nouveau module</a>
        <table>
            <tr><th>Titre</th><th>Description</th><th>Actions</th></tr>
            <?php foreach ($modules as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['title']) ?></td>
                <td><?= htmlspecialchars($m['description']) ?></td>
                <td>
                    <a href="edit_module.php?id=<?= $m['id'] ?>">Modifier</a>
                    <a href="delete_module.php?id=<?= $m['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>