<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'teacher') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $teacher_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("INSERT INTO courses (title, description, teacher_id) VALUES (?, ?, ?)");
    $stmt->execute([$title, $desc, $teacher_id]);
    header('Location: courses.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un cours</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1>Nouveau cours</h1>
        <form method="post">
            <input type="text" name="title" placeholder="Titre du cours" required>
            <textarea name="description" placeholder="Description"></textarea>
            <button type="submit">Créer</button>
        </form>
    </div>
</body>
</html>