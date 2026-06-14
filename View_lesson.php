<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'student') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$course_id = $_GET['course_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY `order` LIMIT 1");
$stmt->execute([$course_id]);
$lesson = $stmt->fetch();
if (!$lesson) { die("Aucune leçon dans ce cours."); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Leçon : <?= htmlspecialchars($lesson['title']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1><?= htmlspecialchars($lesson['title']) ?></h1>
        <?php if ($lesson['content_type'] == 'pdf'): ?>
            <embed src="../<?= $lesson['content_url'] ?>" width="100%" height="600px" type="application/pdf">
        <?php else: ?>
            <video width="100%" controls src="<?= $lesson['content_url'] ?>"></video>
        <?php endif; ?>
        <div class="eval-link">
            <a href="take_evaluation.php?lesson_id=<?= $lesson['id'] ?>" class="btn">Passer l'évaluation</a>
        </div>
    </div>
</body>
</html>