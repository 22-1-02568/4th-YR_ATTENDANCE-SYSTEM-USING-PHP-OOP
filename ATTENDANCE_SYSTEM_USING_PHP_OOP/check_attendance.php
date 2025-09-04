<?php
session_start();
require_once 'Admin.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['course_id']) || !isset($_GET['year_level'])) {
    header("Location: dashboard.php");
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$admin = new Admin($conn, $_SESSION['user_id']);

$course_id = intval($_GET['course_id']);
$year_level = intval($_GET['year_level']);

$records = $admin->getAttendanceByCourseAndYear($course_id, $year_level);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Attendance Records</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="page-container">
    <header class="header">
      <h1>Attendance System</h1>
      <p>View attendance records</p>
    </header>

    <div class="table-container">
      <h2>Attendance for Course ID <?php echo htmlspecialchars($course_id); ?>, Year Level <?php echo htmlspecialchars($year_level); ?></h2>
      <table>
        <thead>
          <tr>
            <th>Student Username</th>
            <th>Date</th>
            <th>Time</th>
            <th>Late?</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($records as $record): ?>
            <tr>
              <td><?php echo htmlspecialchars($record['username']); ?></td>
              <td><?php echo htmlspecialchars($record['date']); ?></td>
              <td><?php echo date('h:i A', strtotime($record['time'])); ?></td>
              <td><?php echo $record['is_late'] ? "Yes" : "No"; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <nav class="nav">
      <a href="dashboard.php" class="btn-secondary">Back to Dashboard</a>
    </nav>
  </div>
</body>
</html>
