<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'teacher') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$teacher_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM courses WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->execute([$teacher_id]);
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes cours</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <h2>Enseignant</h2>
        <a href="courses.php">Mes cours</a>
        <a href="add_course.php">+ Nouveau cours</a>
        <a href="../logout.php">Déconnexion</a>
    </div>
    <div class="main-content">
        <h1>Mes cours</h1>
        <div class="card-grid">
            <?php foreach ($courses as $course): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($course['title']) ?></h3>
                    <p><?= htmlspecialchars($course['description']) ?></p>
                    <a href="manage_lessons.php?course_id=<?= $course['id'] ?>" class="btn">Gérer les leçons</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>