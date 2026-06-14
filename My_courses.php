<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'student') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';
require_once '../includes/functions.php';

$student_id = $_SESSION['user_id'];
$stmt = $pdo->query("SELECT m.*, c.id as course_id, c.title as course_title, c.description as course_desc FROM modules m LEFT JOIN courses c ON m.id = c.module_id ORDER BY m.id, c.id");
$modules = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $modules[$row['id']]['info'] = ['title' => $row['title'], 'desc' => $row['description']];
    if ($row['course_id']) {
        $modules[$row['id']]['courses'][] = ['id' => $row['course_id'], 'title' => $row['course_title'], 'desc' => $row['course_desc']];
    }
}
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
        <h2>Étudiant</h2>
        <a href="my_courses.php">Mes cours</a>
        <a href="progress.php">Ma progression</a>
        <a href="../logout.php">Déconnexion</a>
    </div>
    <div class="main-content">
        <h1>Modules disponibles</h1>
        <?php foreach ($modules as $mid => $data): ?>
            <div class="module">
                <h2><?= htmlspecialchars($data['info']['title']) ?></h2>
                <p><?= htmlspecialchars($data['info']['desc']) ?></p>
                <div class="course-list">
                    <?php foreach ($data['courses'] as $course): ?>
                        <div class="course-card">
                            <h3><?= htmlspecialchars($course['title']) ?></h3>
                            <p><?= htmlspecialchars($course['desc']) ?></p>
                            <a href="view_lesson.php?course_id=<?= $course['id'] ?>">Voir les leçons</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>