<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$role = $_SESSION['role'] ?? null;
$user_id = $_SESSION['user_id'];
?>