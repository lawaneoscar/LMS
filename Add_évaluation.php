<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'teacher') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$lesson_id = $_GET['lesson_id'] ?? 0;
$course_id = $_GET['course_id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = $_POST['question'];
    $opts = [$_POST['opt_a'], $_POST['opt_b'], $_POST['opt_c'], $_POST['opt_d']];
    $correct = $_POST['correct'];
    $points = $_POST['points'];
    $stmt = $pdo->prepare("INSERT INTO evaluations (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, points) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$lesson_id, $question, $opts[0], $opts[1], $opts[2], $opts[3], $correct, $points]);
    header("Location: manage_lessons.php?course_id=$course_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une évaluation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1>Ajouter une question pour cette leçon</h1>
        <form method="post">
            <textarea name="question" placeholder="Question" required></textarea>
            <input type="text" name="opt_a" placeholder="Option A" required>
            <input type="text" name="opt_b" placeholder="Option B" required>
            <input type="text" name="opt_c" placeholder="Option C" required>
            <input type="text" name="opt_d" placeholder="Option D" required>
            <select name="correct">
                <option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option>
            </select>
            <input type="number" name="points" value="1" step="1">
            <button type="submit">Ajouter la question</button>
        </form>
    </div>
</body>
</html>