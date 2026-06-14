<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'promoter') exit;
require_once '../includes/db.php';
$stmt = $pdo->query("SELECT c.*, u.fullname as student_name, m.title as module_title 
    FROM certificates c 
    JOIN users u ON c.student_id = u.id 
    JOIN modules m ON c.module_id = m.id 
    ORDER BY c.issued_at DESC");
$certs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Certificats</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="sidebar">...</div><div class="main-content">
<h1>Certificats délivrés</h1>
<table><tr><th>Étudiant</th><th>Module</th><th>Date</th><th>Code</th></tr>
<?php foreach ($certs as $cert): ?>
<tr><td><?= htmlspecialchars($cert['student_name']) ?></td><td><?= htmlspecialchars($cert['module_title']) ?></td><td><?= $cert['issued_at'] ?></td><td><?= $cert['certificate_code'] ?></td></tr>
<?php endforeach; ?>
</table>
</div></body></html>