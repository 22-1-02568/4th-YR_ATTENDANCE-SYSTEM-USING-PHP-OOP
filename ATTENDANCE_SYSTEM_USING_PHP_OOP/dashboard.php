<?php
session_start();
require_once 'Admin.php';
require_once 'Student.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$db = new Database();
$conn = $db->getConnection();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'admin') {
    $user = new Admin($conn, $user_id);
} else {
    $user = new Student($conn, $user_id);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="page-container">
    <header class="header">
      <h1>Attendance System</h1>
      <p>Welcome back, <?php echo htmlspecialchars($user->getUsername()); ?> (<?php echo $role; ?>)</p>
    </header>

    <nav class="nav">
      <a href="logout.php" class="logout-link">Logout</a>
    </nav>

    <?php if ($role === 'admin'): ?>
      <div class="dashboard-container">
        <h2>Admin Dashboard</h2>

        <div class="form-container">
          <h3>Manage Courses</h3>
          <form method="POST" action="manage_courses.php">
            <input type="submit" name="add_course" value="Add Course" class="btn-secondary" />
          </form>
        </div>

        <div class="form-container">
          <h3>Check Attendance</h3>
          <form method="GET" action="check_attendance.php">
            <div class="form-group">
              <label for="course_id">Course:</label>
              <select id="course_id" name="course_id" required>
                <?php
                $courses = $user->getCourses();
                foreach ($courses as $course) {
                  echo "<option value='{$course['id']}'>" . htmlspecialchars($course['name']) . "</option>";
                }
                ?>
              </select>
            </div>
            <div class="form-group">
              <label for="year_level">Year Level:</label>
              <input id="year_level" type="number" name="year_level" min="1" max="5" required />
            </div>
            <input type="submit" value="View Attendance" />
          </form>
        </div>
      </div>

    <?php else: ?>
      <div class="dashboard-container">
        <h2>Student Dashboard</h2>

        <div class="form-container">
          <h3>File Attendance</h3>
          <form method="POST" action="file_attendance.php">
            <input type="submit" value="File Attendance Now" class="btn-secondary" />
          </form>
        </div>

        <div class="table-container">
          <h3>Attendance History</h3>
          <table>
            <thead>
              <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Late?</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $history = $user->getAttendanceHistory();
              foreach ($history as $record) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($record['date']) . "</td>";
                echo "<td>" . date('h:i A', strtotime($record['time'])) . "</td>";
                echo "<td>" . ($record['is_late'] ? "Yes" : "No") . "</td>";
                echo "</tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
