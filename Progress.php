<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'student') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';
require_once '../includes/functions.php';

$student_id = $_SESSION['user_id'];
$stmt = $pdo->query("SELECT m.id, m.title, COUNT(l.id) as total_lessons, 
    SUM(CASE WHEN sp.percentage >= 50 THEN 1 ELSE 0 END) as completed_lessons
    FROM modules m
    LEFT JOIN courses c ON m.id = c.module_id
    LEFT JOIN lessons l ON c.id = l.course_id
    LEFT JOIN student_progress sp ON l.id = sp.lesson_id AND sp.student_id = $student_id
    GROUP BY m.id");
$modules = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma progression</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1>Progression globale</h1>
        <?php foreach ($modules as $mod): ?>
            <?php $percent = ($mod['total_lessons'] > 0) ? ($mod['completed_lessons'] / $mod['total_lessons']) * 100 : 0; ?>
            <div class="progress-module">
                <h3><?= htmlspecialchars($mod['title']) ?></h3>
                <div class="progress-bar"><div style="width: <?= $percent ?>%"><?= round($percent) ?>%</div></div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>