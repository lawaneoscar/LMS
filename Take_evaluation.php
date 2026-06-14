<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'student') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$lesson_id = $_GET['lesson_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM evaluations WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Évaluation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/ajax.js" defer></script>
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1>Évaluation de la leçon</h1>
        <form id="evalForm" data-lesson-id="<?= $lesson_id ?>">
            <?php foreach ($questions as $q): ?>
                <div class="question">
                    <p><?= htmlspecialchars($q['question']) ?> (<?= $q['points'] ?> pt)</p>
                    <label><input type="radio" name="q<?= $q['id'] ?>" value="a"> <?= htmlspecialchars($q['option_a']) ?></label><br>
                    <label><input type="radio" name="q<?= $q['id'] ?>" value="b"> <?= htmlspecialchars($q['option_b']) ?></label><br>
                    <label><input type="radio" name="q<?= $q['id'] ?>" value="c"> <?= htmlspecialchars($q['option_c']) ?></label><br>
                    <label><input type="radio" name="q<?= $q['id'] ?>" value="d"> <?= htmlspecialchars($q['option_d']) ?></label><br>
                </div>
            <?php endforeach; ?>
            <button type="submit">Soumettre</button>
        </form>
        <div id="result"></div>
    </div>
</body>
</html>