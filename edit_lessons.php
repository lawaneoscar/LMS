<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'teacher') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $order = $_POST['order'];
    $stmt = $pdo->prepare("UPDATE lessons SET title = ?, `order` = ? WHERE id = ?");
    $stmt->execute([$title, $order, $id]);
    header("Location: manage_lessons.php?course_id=" . $_GET['course_id']);
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->execute([$id]);
$lesson = $stmt->fetch();
if (!$lesson) die("Leçon introuvable");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la leçon</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1>Modifier la leçon</h1>
        <form method="post">
            <input type="text" name="title" value="<?= htmlspecialchars($lesson['title']) ?>" required>
            <input type="number" name="order" value="<?= $lesson['order'] ?>">
            <button type="submit">Enregistrer</button>
        </form>
    </div>
</body>
</html>