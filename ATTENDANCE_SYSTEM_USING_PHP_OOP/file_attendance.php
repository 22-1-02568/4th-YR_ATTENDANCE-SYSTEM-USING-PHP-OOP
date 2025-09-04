<?php
session_start();
require_once 'Student.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$student = new Student($conn, $_SESSION['user_id']);

if ($student->fileAttendance()) {
    $_SESSION['message'] = "Attendance filed successfully.";
} else {
    $_SESSION['message'] = "Failed to file attendance.";
}

header("Location: dashboard.php");
exit;
?>