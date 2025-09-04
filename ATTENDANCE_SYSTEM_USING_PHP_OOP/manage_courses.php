<?php
session_start();
require_once 'Admin.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$admin = new Admin($conn, $_SESSION['user_id']);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_course']) && isset($_POST['course_name'])) {
        $course_name = trim($_POST['course_name']);
        if (!empty($course_name)) {
            if ($admin->addCourse($course_name)) {
                $message = "<div class='message success'>Course added successfully</div>";
            } else {
                $message = "<div class='message error'>Failed to add course</div>";
            }
        } else {
            $message = "<div class='message error'>Course name cannot be empty</div>";
        }
    } elseif (isset($_POST['edit_course']) && isset($_POST['course_id']) && isset($_POST['new_name'])) {
        $course_id = $_POST['course_id'];
        $new_name = trim($_POST['new_name']);
        if (!empty($new_name)) {
            if ($admin->editCourse($course_id, $new_name)) {
                $message = "<div class='message success'>Course updated successfully</div>";
            } else {
                $message = "<div class='message error'>Failed to update course</div>";
            }
        } else {
            $message = "<div class='message error'>Course name cannot be empty</div>";
        }
    } elseif (isset($_POST['delete_course']) && isset($_POST['course_id'])) {
        $course_id = $_POST['course_id'];
        if ($admin->deleteCourse($course_id)) {
            $message = "<div class='message success'>Course deleted successfully</div>";
        } else {
            $message = "<div class='message error'>Failed to delete course</div>";
        }
    }
}

$courses = $admin->getCourses();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Courses</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="page-container">
    <header class="header">
      <h1>Attendance System</h1>
      <p>Manage your courses here</p>
    </header>

    <div class="dashboard-container">
      <h2>Manage Courses</h2>
      <?php echo $message; ?>

      <div class="form-container">
        <h3>Add New Course</h3>
        <form method="POST" action="">
          <div class="form-group">
            <label for="course_name">Course Name:</label>
            <input id="course_name" type="text" name="course_name" required />
          </div>
          <input type="submit" name="add_course" value="Add Course" class="btn-secondary" />
        </form>
      </div>

      <div class="table-container">
        <h3>Edit Existing Courses</h3>
        <table>
          <thead>
            <tr>
              <th>Course Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($courses as $course): ?>
            <tr>
              <td><?php echo htmlspecialchars($course['name']); ?></td>
              <td>
                <form method="POST" action="" style="display: inline;">
                  <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>" />
                  <input type="text" name="new_name" placeholder="New name" required />
                  <input type="submit" name="edit_course" value="Update" class="btn-secondary" />
                </form>
                <form method="POST" action="" style="display: inline; margin-left: 8px;">
                  <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>" />
                  <input type="submit" name="delete_course" value="Delete" class="btn-danger" 
                         onclick="return confirm('Are you sure you want to delete this course?');" />
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <nav class="nav">
        <a href="dashboard.php" class="btn-secondary">Back to Dashboard</a>
      </nav>
    </div>
  </div>
</body>
</html>
