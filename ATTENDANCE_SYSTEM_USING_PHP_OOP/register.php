<?php
require_once 'Admin.php';
require_once 'Student.php';

$db = new Database();
$conn = $db->getConnection();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($role === 'admin') {
        // Check if username already exists before registering
        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            $message = "Username already exists. Please choose a different username.";
        } else {
            $admin = new Admin($conn);
            if ($admin->register($username, $password)) {
                header("Location: login.php");
                exit;
            } else {
                $message = "Failed to register admin.";
            }
        }
    } elseif ($role === 'student') {
        if (!isset($_POST['course_id']) || !isset($_POST['year_level'])) {
            $message = "Please select a course and year level.";
        } else {
            $course_id = $_POST['course_id'];
            $year_level = $_POST['year_level'];
            $student = new Student($conn);
            // Check if username already exists before registering
            $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $count = $stmt->fetchColumn();
            if ($count > 0) {
                $message = "Username already exists. Please choose a different username.";
            } else {
                if ($student->register($username, $password, ['course_id' => $course_id, 'year_level' => $year_level])) {
                    header("Location: login.php");
                    exit;
                } else {
                    $message = "Failed to register student.";
                }
            }
        }
    }
}

// Fetch courses for student registration dropdown
$admin = new Admin($conn);
$courses = $admin->getCourses();
$noCourses = empty($courses);

// Add default courses if none exist
if ($noCourses) {
    $admin->initializeDefaultCourses();
    $courses = $admin->getCourses();
    $noCourses = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="page-container">
    <header class="header">
      <h1>Attendance System</h1>
      <p>Create your account to get started</p>
    </header>

    <div class="form-container">
      <h2>Register</h2>
      <?php if ($message): ?>
        <div class="message error"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>
      <form method="POST" action="">
        <div class="form-group">
          <label for="role">User Role:</label>
          <select id="role" name="role" onchange="toggleStudentFields()">
            <option value="student">Student</option>
            <option value="admin">Admin</option>
          </select>
        </div>

        <div class="form-group">
          <label for="username">Username:</label>
          <input id="username" type="text" name="username" required />
        </div>

        <div class="form-group">
          <label for="password">Password:</label>
          <input id="password" type="password" name="password" required />
        </div>

        <div id="studentFields">
          <?php if ($noCourses): ?>
            <div class="message error">No courses available. Please contact an admin to add courses first.</div>
          <?php else: ?>
            <div class="form-group">
              <label for="course_id">Course/Program:</label>
              <select id="course_id" name="course_id">
                <?php foreach ($courses as $course): ?>
                  <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="year_level">Year Level:</label>
              <input id="year_level" type="number" name="year_level" min="1" max="5" value="1" />
            </div>
          <?php endif; ?>
        </div>

        <input type="submit" value="Register" />
      </form>
      <p>
        Already have an account?
        <a href="login.php"><button type="button" class="btn-secondary">Login here</button></a>
      </p>
    </div>
  </div>

  <script>
    function toggleStudentFields() {
      var role = document.getElementById('role').value;
      document.getElementById('studentFields').style.display = role === 'student' ? 'block' : 'none';
    }
    window.onload = toggleStudentFields;
  </script>
</body>
</html>
