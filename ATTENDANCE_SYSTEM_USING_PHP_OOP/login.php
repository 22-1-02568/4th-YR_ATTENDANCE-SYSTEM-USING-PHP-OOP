<?php
session_start();
require_once 'Admin.php';
require_once 'Student.php';

$db = new Database();
$conn = $db->getConnection();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check user role first
    $stmt = $conn->prepare("SELECT role FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $userRole = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($userRole) {
        if ($userRole['role'] === 'admin') {
            $user = new Admin($conn);
            if ($user->login($username, $password)) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['role'] = 'admin';
                header("Location: dashboard.php");
                exit;
            }
        } else {
            $user = new Student($conn);
            if ($user->login($username, $password)) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['role'] = 'student';
                header("Location: dashboard.php");
                exit;
            }
        }
    }

    $message = "Invalid login credentials.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="page-container">
    <header class="header">
      <h1>Attendance System</h1>
      <p>Please login to continue</p>
    </header>

    <div class="form-container">
      <h2>Login</h2>
      <?php if ($message): ?>
        <div class="message error"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>
      <form method="POST" action="">
        <div class="form-group">
          <label for="username">Username:</label>
          <input id="username" type="text" name="username" required />
        </div>

        <div class="form-group">
          <label for="password">Password:</label>
          <input id="password" type="password" name="password" required />
        </div>

        <input type="submit" value="Login" />
      </form>
      <p>
        Not registered yet?
        <a href="register.php"><button type="button" class="btn-secondary">Register here</button></a>
      </p>
    </div>
  </div>
</body>
</html>
