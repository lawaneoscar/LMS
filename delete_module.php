<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'promoter') exit;
require_once '../includes/db.php';
$id = $_GET['id'];
$pdo->prepare("DELETE FROM modules WHERE id=?")->execute([$id]);
header('Location: modules.php');