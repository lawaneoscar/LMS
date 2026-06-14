<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'teacher') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$course_id = $_GET['course_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY `order`");
$stmt->execute([$course_id]);
$lessons = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des leçons</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1>Leçons du cours</h1>
        <a href="add_lesson.php?course_id=<?= $course_id ?>" class="btn">+ Ajouter une leçon</a>
        <ul>
            <?php foreach ($lessons as $lesson): ?>
                <li>
                    <strong><?= htmlspecialchars($lesson['title']) ?></strong> (<?= $lesson['content_type'] ?>)
                    <a href="edit_lesson.php?id=<?= $lesson['id'] ?>">Modifier</a>
                    <a href="add_evaluation.php?lesson_id=<?= $lesson['id'] ?>&course_id=<?= $course_id ?>">Ajouter évaluation</a>
                    <a href="delete_lesson.php?id=<?= $lesson['id'] ?>&course_id=<?= $course_id ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>