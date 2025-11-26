<?php
header('Content-Type: text/html; charset=UTF-8');

echo "<h1>🚀 Three-Tier Complaint System Database Setup</h1>";
echo "<p>Setting up database for Student → Teacher → Admin complaint management system.</p>";

try {
    // Connect to MySQL
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>✅ MySQL Connection Successful!</h2>";
    
    // Create database
    $conn->exec("CREATE DATABASE IF NOT EXISTS complaint_system");
    echo "<p>✅ Database 'complaint_system' created/verified</p>";
    
    // Switch to the new database
    $conn->exec("USE complaint_system");
    
    // Drop existing tables if they exist (clean slate)
    $conn->exec("DROP TABLE IF EXISTS complaint_updates");
    $conn->exec("DROP TABLE IF EXISTS complaints");
    $conn->exec("DROP TABLE IF EXISTS departments");
    $conn->exec("DROP TABLE IF EXISTS users");
    echo "<p>✅ Existing tables removed</p>";
    
    // Create users table with three roles
    $sql = "CREATE TABLE users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('student', 'teacher', 'admin') NOT NULL DEFAULT 'student',
        department VARCHAR(50),
        phone VARCHAR(20),
        employee_id VARCHAR(50) NULL,
        student_id VARCHAR(50) NULL,
        is_active BOOLEAN DEFAULT true,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "<p>✅ Users table created (3 roles: student, teacher, admin)</p>";
    
    // Create departments table
    $sql = "CREATE TABLE departments (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        head_teacher_id INT NULL,
        contact_email VARCHAR(100),
        is_active BOOLEAN DEFAULT true,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (head_teacher_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    $conn->exec($sql);
    echo "<p>✅ Departments table created</p>";
    
    // Create complaints table with teacher assignment
    $sql = "CREATE TABLE complaints (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(200) NOT NULL,
        description TEXT NOT NULL,
        category VARCHAR(50) NOT NULL,
        priority ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
        status ENUM('Pending', 'Assigned', 'In Progress', 'Under Review', 'Resolved', 'Closed', 'Rejected') DEFAULT 'Pending',
        student_id INT NOT NULL,
        assigned_teacher_id INT NULL,
        department_id INT NOT NULL,
        admin_notes TEXT,
        teacher_notes TEXT,
        resolution TEXT,
        expected_completion DATE,
        completed_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (assigned_teacher_id) REFERENCES users(id) ON DELETE SET NULL,
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
    )";
    $conn->exec($sql);
    echo "<p>✅ Complaints table created with teacher assignment</p>";
    
    // Create complaint updates table for detailed tracking
    $sql = "CREATE TABLE complaint_updates (
        id INT PRIMARY KEY AUTO_INCREMENT,
        complaint_id INT NOT NULL,
        status ENUM('Pending', 'Assigned', 'In Progress', 'Under Review', 'Resolved', 'Closed', 'Rejected') NOT NULL,
        comment TEXT,
        updated_by INT NOT NULL,
        update_type ENUM('status_change', 'assignment', 'comment', 'resolution') DEFAULT 'status_change',
        is_visible_to_student BOOLEAN DEFAULT true,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
        FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE CASCADE
    )";
    $conn->exec($sql);
    echo "<p>✅ Complaint updates table created</p>";
    
    // Insert departments with realistic academic departments
    $sql = "INSERT INTO departments (name, description, contact_email) VALUES
        ('Computer Science', 'Information Technology, Programming, and Computer Systems', 'cs@hexagonsquad.com'),
        ('Mathematics', 'Mathematics and Statistical Sciences', 'math@hexagonsquad.com'),
        ('Physics', 'Physics and Applied Sciences', 'physics@hexagonsquad.com'),
        ('Chemistry', 'Chemistry and Laboratory Sciences', 'chemistry@hexagonsquad.com'),
        ('English Literature', 'English Language and Literature', 'english@hexagonsquad.com'),
        ('History', 'History and Social Sciences', 'history@hexagonsquad.com'),
        ('Biology', 'Biological Sciences and Life Sciences', 'biology@hexagonsquad.com'),
        ('Mechanical Engineering', 'Mechanical and Industrial Engineering', 'mech@hexagonsquad.com'),
        ('Electrical Engineering', 'Electrical and Electronics Engineering', 'electrical@hexagonsquad.com'),
        ('Business Administration', 'Business Studies and Management', 'business@hexagonsquad.com'),
        ('General Facilities', 'Campus Maintenance and General Services', 'facilities@hexagonsquad.com'),
        ('Library Services', 'Library and Information Resources', 'library@hexagonsquad.com'),
        ('Student Affairs', 'Student Support and Campus Life', 'studentaffairs@hexagonsquad.com'),
        ('Food Services', 'Cafeteria and Dining Services', 'dining@hexagonsquad.com'),
        ('Security', 'Campus Safety and Security', 'security@hexagonsquad.com')";
    $conn->exec($sql);
    echo "<p>✅ Academic departments inserted (15 departments)</p>";
    
    // Insert Admin user (Principal)
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password, role, department, employee_id) VALUES 
        ('Dr. Principal Smith', 'principal@hexagonsquad.com', ?, 'admin', 'Administration', 'EMP001')";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$adminPassword]);
    $adminId = $conn->lastInsertId();
    echo "<p>✅ Admin/Principal created: principal@hexagonsquad.com / admin123</p>";
    
    // Insert Teacher users
    $teacherPassword = password_hash('teacher123', PASSWORD_DEFAULT);
    $teachers = [
        ['Dr. John CS Teacher', 'cs.teacher@hexagonsquad.com', 'Computer Science', 'EMP101'],
        ['Prof. Math Teacher', 'math.teacher@hexagonsquad.com', 'Mathematics', 'EMP102'],
        ['Dr. Physics Prof', 'physics.teacher@hexagonsquad.com', 'Physics', 'EMP103'],
        ['Ms. Chemistry Head', 'chemistry.teacher@hexagonsquad.com', 'Chemistry', 'EMP104'],
        ['Mr. English Dept', 'english.teacher@hexagonsquad.com', 'English Literature', 'EMP105']
    ];
    
    foreach ($teachers as $teacher) {
        $sql = "INSERT INTO users (name, email, password, role, department, employee_id) VALUES (?, ?, ?, 'teacher', ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$teacher[0], $teacher[1], $teacherPassword, $teacher[2], $teacher[3]]);
    }
    echo "<p>✅ Teachers created (5 teachers) - Password: teacher123</p>";
    
    // Insert Student users
    $studentPassword = password_hash('student123', PASSWORD_DEFAULT);
    $students = [
        ['Alice Johnson', 'alice.student@hexagonsquad.com', 'Computer Science', 'STU2024001'],
        ['Bob Wilson', 'bob.student@hexagonsquad.com', 'Mathematics', 'STU2024002'],
        ['Carol Davis', 'carol.student@hexagonsquad.com', 'Physics', 'STU2024003'],
        ['David Brown', 'david.student@hexagonsquad.com', 'Chemistry', 'STU2024004'],
        ['Emma Taylor', 'emma.student@hexagonsquad.com', 'English Literature', 'STU2024005']
    ];
    
    foreach ($students as $student) {
        $sql = "INSERT INTO users (name, email, password, role, department, student_id) VALUES (?, ?, ?, 'student', ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$student[0], $student[1], $studentPassword, $student[2], $student[3]]);
    }
    echo "<p>✅ Students created (5 students) - Password: student123</p>";
    
    // Update department heads
    $conn->exec("UPDATE departments SET head_teacher_id = 2 WHERE name = 'Computer Science'");
    $conn->exec("UPDATE departments SET head_teacher_id = 3 WHERE name = 'Mathematics'");
    $conn->exec("UPDATE departments SET head_teacher_id = 4 WHERE name = 'Physics'");
    $conn->exec("UPDATE departments SET head_teacher_id = 5 WHERE name = 'Chemistry'");
    $conn->exec("UPDATE departments SET head_teacher_id = 6 WHERE name = 'English Literature'");
    
    // Insert sample complaints
    $sql = "INSERT INTO complaints (title, description, category, priority, status, student_id, department_id, assigned_teacher_id) VALUES
        ('Lab Computer Not Working', 'Computer #15 in CS lab is not starting up. Shows blue screen error.', 'Technical Issue', 'High', 'Assigned', 7, 1, 2),
        ('Projector Issues in Math Class', 'The projector in room 205 keeps flickering during math lectures.', 'Equipment', 'Medium', 'In Progress', 8, 2, 3),
        ('Library Book Shortage', 'Not enough copies of required physics textbooks in library.', 'Academic Resource', 'Medium', 'Under Review', 9, 12, NULL),
        ('Cafeteria Food Quality', 'Food served yesterday seemed stale and poorly cooked.', 'Food Services', 'High', 'Resolved', 10, 14, NULL),
        ('Classroom Temperature', 'Chemistry lab is too hot, affecting concentration during experiments.', 'Facilities', 'Low', 'Pending', 11, 11, NULL)";
    $conn->exec($sql);
    echo "<p>✅ Sample complaints added with different statuses</p>";
    
    // Insert complaint updates
    $updates = [
        [1, 'Pending', 'Complaint submitted by student', 7, 'status_change'],
        [1, 'Assigned', 'Assigned to CS department teacher', 1, 'assignment'],
        [1, 'In Progress', 'Teacher is investigating the issue', 2, 'status_change'],
        [2, 'Pending', 'Complaint submitted', 8, 'status_change'],
        [2, 'Assigned', 'Assigned to Math department', 1, 'assignment'],
        [2, 'In Progress', 'Replacement projector ordered', 3, 'status_change'],
        [4, 'Resolved', 'Spoke with kitchen staff, improved food quality protocols', 1, 'status_change']
    ];
    
    foreach ($updates as $update) {
        $sql = "INSERT INTO complaint_updates (complaint_id, status, comment, updated_by, update_type) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute($update);
    }
    echo "<p>✅ Complaint history added</p>";
    
    // Create indexes
    $conn->exec("CREATE INDEX idx_complaints_student ON complaints(student_id)");
    $conn->exec("CREATE INDEX idx_complaints_teacher ON complaints(assigned_teacher_id)");
    $conn->exec("CREATE INDEX idx_complaints_status ON complaints(status)");
    $conn->exec("CREATE INDEX idx_complaints_department ON complaints(department_id)");
    $conn->exec("CREATE INDEX idx_users_email ON users(email)");
    $conn->exec("CREATE INDEX idx_users_role ON users(role)");
    echo "<p>✅ Database indexes created</p>";
    
    echo "<h2>🎉 Three-Tier Database Setup Complete!</h2>";
    echo "<div style='background: #d4edda; padding: 20px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>✅ System Overview:</h3>";
    echo "<ul>";
    echo "<li><strong>Database:</strong> complaint_system ✅</li>";
    echo "<li><strong>Users:</strong> 1 Admin, 5 Teachers, 5 Students ✅</li>";
    echo "<li><strong>Departments:</strong> 15 Academic & Service departments ✅</li>";
    echo "<li><strong>Sample Complaints:</strong> 5 complaints in various stages ✅</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div style='background: #e7f3ff; padding: 20px; border: 1px solid #bee5eb; border-radius: 5px; margin: 20px 0;'>";
    echo "<h3>🔑 Login Credentials:</h3>";
    echo "<div style='display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;'>";
    
    echo "<div>";
    echo "<h4>👑 Admin/Principal:</h4>";
    echo "<strong>Email:</strong> principal@hexagonsquad.com<br>";
    echo "<strong>Password:</strong> admin123";
    echo "</div>";
    
    echo "<div>";
    echo "<h4>👨‍🏫 Teachers:</h4>";
    echo "<strong>CS:</strong> cs.teacher@hexagonsquad.com<br>";
    echo "<strong>Math:</strong> math.teacher@hexagonsquad.com<br>";
    echo "<strong>Physics:</strong> physics.teacher@hexagonsquad.com<br>";
    echo "<strong>Password:</strong> teacher123";
    echo "</div>";
    
    echo "<div>";
    echo "<h4>🎓 Students:</h4>";
    echo "<strong>Alice:</strong> alice.student@hexagonsquad.com<br>";
    echo "<strong>Bob:</strong> bob.student@hexagonsquad.com<br>";
    echo "<strong>Carol:</strong> carol.student@hexagonsquad.com<br>";
    echo "<strong>Password:</strong> student123";
    echo "</div>";
    
    echo "</div>";
    echo "</div>";
    
    echo "<h3>🚀 Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Your database is ready! Now setting up the React frontend...</li>";
    echo "<li>The system will have animated logo homepage</li>";
    echo "<li>Three separate dashboards for each role</li>";
    echo "</ol>";
    
} catch(PDOException $e) {
    echo "<h2>❌ Database Setup Failed!</h2>";
    echo "<div style='background: #f8d7da; padding: 20px; border: 1px solid #f5c6cb; border-radius: 5px;'>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>
