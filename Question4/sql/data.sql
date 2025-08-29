-- Database Name (attendance_db)

-- Create students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    date_created DATETIME NOT NULL,
    last_updated DATETIME DEFAULT NULL
);

-- Create attendance table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent', 'Late') NOT NULL,
    time_recorded DATETIME NOT NULL,
    last_updated DATETIME DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_date (student_id, date)
);

-- Insert sample students
INSERT INTO students (name, email, course, date_created) VALUES
('Carlos Mendoza', 'carlos.mendoza@email.com', 'Information Technology', NOW()),
('Sofia Reyes', 'sofia.reyes@email.com', 'Computer Science', NOW()),
('Luis Fernandez', 'luis.fernandez@email.com', 'Information Systems', NOW()),
('Ella Cruz', 'ella.cruz@email.com', 'Computer Engineering', NOW()),
('Daniel Aquino', 'daniel.aquino@email.com', 'Software Engineering', NOW());

-- Insert sample attendance records
INSERT INTO attendance (student_id, date, status, time_recorded) VALUES
(1, '2025-02-10', 'Present', NOW()),
(1, '2025-02-11', 'Absent', NOW()),
(1, '2025-02-12', 'Late', NOW()),

(2, '2025-02-10', 'Present', NOW()),
(2, '2025-02-11', 'Present', NOW()),
(2, '2025-02-12', 'Present', NOW()),

(3, '2025-02-10', 'Late', NOW()),
(3, '2025-02-11', 'Present', NOW()),
(3, '2025-02-12', 'Absent', NOW()),

(4, '2025-02-10', 'Absent', NOW()),
(4, '2025-02-11', 'Present', NOW()),
(4, '2025-02-12', 'Present', NOW()),

(5, '2025-02-10', 'Present', NOW()),
(5, '2025-02-11', 'Late', NOW()),
(5, '2025-02-12', 'Present', NOW());
