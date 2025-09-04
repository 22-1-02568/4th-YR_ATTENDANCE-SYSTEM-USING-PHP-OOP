<?php
require_once 'User.php';

class Admin extends User {

    public function register($username, $password, $extra = []) {
        // Admin registration does not require course or year level
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, 'admin')");
        return $stmt->execute(['username' => $username, 'password' => $hashed_password]);
    }

    public function addCourse($course_name) {
        $stmt = $this->conn->prepare("INSERT INTO courses (name) VALUES (:name)");
        return $stmt->execute(['name' => $course_name]);
    }

    public function editCourse($course_id, $new_name) {
        $stmt = $this->conn->prepare("UPDATE courses SET name = :name WHERE id = :id");
        return $stmt->execute(['name' => $new_name, 'id' => $course_id]);
    }

     public function deleteCourse($course_id) {
        $stmt = $this->conn->prepare("DELETE FROM courses WHERE id = :id");
        return $stmt->execute(['id' => $course_id]);
    }


    public function getCourses() {
        $stmt = $this->conn->query("SELECT * FROM courses");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAttendanceByCourseAndYear($course_id, $year_level) {
        $stmt = $this->conn->prepare("
            SELECT a.*, u.username, u.year_level, c.name as course_name
            FROM attendance a
            JOIN users u ON a.user_id = u.id
            JOIN courses c ON u.course_id = c.id
            WHERE u.course_id = :course_id AND u.year_level = :year_level
            ORDER BY a.date DESC, a.time DESC
        ");
        $stmt->execute(['course_id' => $course_id, 'year_level' => $year_level]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function initializeDefaultCourses() {
        $defaultCourses = ['Computer Science', 'Information Technology', 'Business Administration', 'Engineering'];
        foreach ($defaultCourses as $course) {
            $stmt = $this->conn->prepare("INSERT IGNORE INTO courses (name) VALUES (:name)");
            $stmt->execute(['name' => $course]);
        }
    }
}
?>