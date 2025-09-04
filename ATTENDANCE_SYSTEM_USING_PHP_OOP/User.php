<?php
require_once 'config.php';

abstract class User {
    protected $conn;
    protected $id;
    protected $username;
    protected $role;

    public function __construct($conn, $id = null) {
        $this->conn = $conn;
        if ($id) {
            $this->id = $id;
            $this->loadUser ();
        }
    }

    public function getId() {
        return $this->id;
    }

    public function getUsername() {
        return $this->username;
    }

    abstract public function register($username, $password, $extra = []);

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $this->id = $user['id'];
            $this->username = $user['username'];
            $this->role = $user['role'];
            return true;
        }
        return false;
    }

    protected function loadUser () {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $this->id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $this->username = $user['username'];
            $this->role = $user['role'];
        }
    }
}
?>