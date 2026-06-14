<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'promoter') exit;
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE courses SET module_id = ? WHERE id = ?");
    $stmt->execute([$_POST['module_id'], $_POST['course_id']]);
    $success = "Cours assigné.";
}
$courses = $pdo->query("SELECT * FROM courses")->fetchAll();
$modules = $pdo->query("SELECT * FROM modules")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Assigner un cours</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar">...</div><div class="main-content">
<h1>Assigner un cours à un module</h1>
<form method="post">
    <select name="course_id"><?php foreach($courses as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option><?php endforeach; ?></select>
    <select name="module_id"><?php foreach($modules as $m): ?><option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['title']) ?></option><?php endforeach; ?></select>
    <button type="submit">Assigner</button>
</form>
<?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
</div></body></html>