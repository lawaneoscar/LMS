<?php
require_once '../includes/session.php';
if ($_SESSION['role'] != 'teacher') { header('Location: ../dashboard.php'); exit; }
require_once '../includes/db.php';

$course_id = $_GET['course_id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $type = $_POST['content_type'];
    $order = $_POST['order'] ?? 0;
    $url = '';
    if ($type == 'pdf' && isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
        $target_dir = "../assets/uploads/lessons/";
        $filename = time() . '_' . basename($_FILES['pdf_file']['name']);
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], $target_dir . $filename);
        $url = 'assets/uploads/lessons/' . $filename;
    } elseif ($type == 'video') {
        $url = $_POST['video_url'];
    }
    $stmt = $pdo->prepare("INSERT INTO lessons (course_id, title, content_type, content_url, `order`) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$course_id, $title, $type, $url, $order]);
    header("Location: manage_lessons.php?course_id=$course_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une leçon</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script>
        function toggleContentType() {
            let type = document.getElementById('content_type').value;
            document.getElementById('pdf_div').style.display = type === 'pdf' ? 'block' : 'none';
            document.getElementById('video_div').style.display = type === 'video' ? 'block' : 'none';
        }
    </script>
</head>
<body>
    <div class="sidebar">...</div>
    <div class="main-content">
        <h1>Ajouter une leçon</h1>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Titre de la leçon" required>
            <select name="content_type" id="content_type" onchange="toggleContentType()">
                <option value="pdf">PDF</option>
                <option value="video">Vidéo (URL)</option>
            </select>
            <div id="pdf_div">
                <input type="file" name="pdf_file" accept="application/pdf">
            </div>
            <div id="video_div" style="display:none">
                <input type="url" name="video_url" placeholder="https://...">
            </div>
            <input type="number" name="order" placeholder="Ordre (0,1,2...)" value="0">
            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>
</html>