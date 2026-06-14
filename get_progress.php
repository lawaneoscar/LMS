<?php
session_start();
if (!isset($_SESSION['user_id'])) exit;
require_once '../includes/db.php';
require_once '../includes/functions.php';
$student_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'] ?? 0;
$progress = getCourseProgress($student_id, $course_id);
echo json_encode(['progress' => $progress]);