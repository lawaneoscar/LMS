<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    http_response_code(403);
    echo json_encode(['error' => 'Non autorisé']);
    exit;
}
require_once '../includes/db.php';

$student_id = $_SESSION['user_id'];
$lesson_id = $_POST['lesson_id'] ?? 0;
$answers_raw = $_POST['answers'] ?? '{}';
$answers = json_decode($answers_raw, true);

$total_points = 0;
$obtained = 0;
$stmt = $pdo->prepare("SELECT * FROM evaluations WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$questions = $stmt->fetchAll();
foreach ($questions as $q) {
    $total_points += $q['points'];
    $user_ans = $answers[$q['id']] ?? null;
    if ($user_ans && $user_ans == $q['correct_answer']) {
        $obtained += $q['points'];
    }
}
$percentage = ($total_points > 0) ? ($obtained / $total_points) * 100 : 0;

$stmt2 = $pdo->prepare("REPLACE INTO student_progress (student_id, lesson_id, score, percentage, completed) VALUES (?, ?, ?, ?, ?)");
$completed = ($percentage >= 50) ? 1 : 0;
$stmt2->execute([$student_id, $lesson_id, $obtained, $percentage, $completed]);

require_once '../includes/functions.php';
$stmt3 = $pdo->prepare("SELECT c.module_id FROM lessons l JOIN courses c ON l.course_id = c.id WHERE l.id = ?");
$stmt3->execute([$lesson_id]);
$module_id = $stmt3->fetchColumn();
if ($module_id && isModuleCompleted($student_id, $module_id)) {
    ensureCertificate($student_id, $module_id);
}

echo json_encode(['score' => $obtained, 'total' => $total_points, 'percentage' => round($percentage, 2)]);