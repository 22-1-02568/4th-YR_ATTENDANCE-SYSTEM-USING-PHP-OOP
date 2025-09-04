<?php
require_once 'User.php';


class Student extends User {
    private $course_id;
    private $year_level;

    public function register($username, $password, $extra = []) {
        // $extra should contain 'course_id' and 'year_level'
        if (!isset($extra['course_id']) || !isset($extra['year_level'])) {
            return false;
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, password, role, course_id, year_level) VALUES (:username, :password, 'student', :course_id, :year_level)");
        return $stmt->execute([
            'username' => $username,
            'password' => $hashed_password,
            'course_id' => $extra['course_id'],
            'year_level' => $extra['year_level']
        ]);
    }

    public function fileAttendance() {
        // Assume attendance filing time is now
        $now = new DateTime();
        $date = $now->format('Y-m-d');
        $time = $now->format('H:i:s');

        // Define late threshold, e.g., 08:00:00
        $late_threshold = new DateTime('08:00:00');
        $is_late = $now > $late_threshold ? 1 : 0;

        $stmt = $this->conn->prepare("INSERT INTO attendance (user_id, date, time, is_late) VALUES (:user_id, :date, :time, :is_late)");
        return $stmt->execute([
            'user_id' => $this->id,
            'date' => $date,
            'time' => $time,
            'is_late' => $is_late
        ]);
    }

    public function getAttendanceHistory() {
        $stmt = $this->conn->prepare("SELECT * FROM attendance WHERE user_id = :user_id ORDER BY date DESC, time DESC");
        $stmt->execute(['user_id' => $this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>