<?php
require_once __DIR__ . '/db.php';

function getLessonProgress($student_id, $lesson_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT percentage FROM student_progress WHERE student_id = ? AND lesson_id = ?");
    $stmt->execute([$student_id, $lesson_id]);
    $row = $stmt->fetch();
    return $row ? $row['percentage'] : 0;
}

function getCourseProgress($student_id, $course_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT l.id FROM lessons l WHERE l.course_id = ?");
    $stmt->execute([$course_id]);
    $lessons = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (count($lessons) == 0) return 0;
    $total = 0;
    foreach ($lessons as $lid) {
        $total += getLessonProgress($student_id, $lid);
    }
    return round($total / count($lessons), 2);
}

function isModuleCompleted($student_id, $module_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.id FROM courses c WHERE c.module_id = ?");
    $stmt->execute([$module_id]);
    $course_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (empty($course_ids)) return false;
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $stmt2 = $pdo->prepare("SELECT l.id FROM lessons l WHERE l.course_id IN ($placeholders)");
    $stmt2->execute($course_ids);
    $lesson_ids = $stmt2->fetchAll(PDO::FETCH_COLUMN);
    if (empty($lesson_ids)) return false;
    foreach ($lesson_ids as $lid) {
        if (getLessonProgress($student_id, $lid) < 50) {
            return false;
        }
    }
    return true;
}

function ensureCertificate($student_id, $module_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM certificates WHERE student_id = ? AND module_id = ?");
    $stmt->execute([$student_id, $module_id]);
    if ($stmt->fetch()) return true;
    $code = uniqid('CERT-') . '-' . bin2hex(random_bytes(4));
    $stmt2 = $pdo->prepare("INSERT INTO certificates (student_id, module_id, certificate_code) VALUES (?, ?, ?)");
    return $stmt2->execute([$student_id, $module_id, $code]);
}

function getUserName($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT fullname FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    return $row ? $row['fullname'] : 'Inconnu';
}
?>