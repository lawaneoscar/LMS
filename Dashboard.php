<?php
require_once 'includes/session.php';
switch ($_SESSION['role']) {
    case 'teacher': header('Location: teacher/courses.php'); break;
    case 'student': header('Location: student/my_courses.php'); break;
    case 'promoter': header('Location: promoter/modules.php'); break;
    default: header('Location: login.php');
}
exit;