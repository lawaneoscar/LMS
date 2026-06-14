<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'teacher') exit;
require_once '../includes/db.php';

$id = $_GET['id'];
$course_id = $_GET['course_id'];
$stmt = $pdo->prepare("DELETE FROM lessons WHERE id = ?");
$stmt->execute([$id]);
header("Location: manage_lessons.php?course_id=$course_id");