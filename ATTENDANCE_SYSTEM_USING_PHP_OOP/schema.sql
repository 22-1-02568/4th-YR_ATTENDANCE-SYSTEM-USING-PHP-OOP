
-- Create courses table first since it's referenced by users
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Create users table after courses
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL,
    course_id INT DEFAULT NULL,
    year_level INT DEFAULT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- Create attendance table last
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    is_late BOOLEAN NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);