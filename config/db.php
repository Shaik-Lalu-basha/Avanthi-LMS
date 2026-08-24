<?php
/**
 * AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY - Database Configuration
 * Developed by: Shik Lalu Basha | 7993417685 | founder.escorttechhub@gmail.com
 */

// ---- Update these credentials as per your local / server MySQL setup ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'slb_techverse');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'AVANTHI INSTITUTE OF ENGINEERING & TECHNOLOGY');
define('SITE_URL', 'http://localhost/slb-techverse'); // change on live server

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS year VARCHAR(20) DEFAULT NULL");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS branch VARCHAR(100) DEFAULT NULL");

    $pdo->exec("CREATE TABLE IF NOT EXISTS coding_battles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(180) NOT NULL,
        description TEXT,
        difficulty ENUM('easy','medium','hard','company') DEFAULT 'medium',
        duration_minutes INT DEFAULT 30,
        start_time DATETIME NULL,
        end_time DATETIME NULL,
        status ENUM('draft','active','closed') DEFAULT 'draft',
        created_by INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS battle_participants (
        id INT AUTO_INCREMENT PRIMARY KEY,
        battle_id INT NOT NULL,
        student_id INT NOT NULL,
        submission_text TEXT,
        language VARCHAR(40) DEFAULT 'python',
        score INT DEFAULT NULL,
        status ENUM('joined','submitted','reviewed') DEFAULT 'joined',
        submitted_at TIMESTAMP NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (battle_id) REFERENCES coding_battles(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_participant (battle_id, student_id)
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS battle_results (
        id INT AUTO_INCREMENT PRIMARY KEY,
        battle_id INT NOT NULL,
        student_id INT NOT NULL,
        score INT DEFAULT 0,
        rank_position INT DEFAULT 0,
        reviewed_by INT DEFAULT NULL,
        reviewed_at TIMESTAMP NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (battle_id) REFERENCES coding_battles(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
        UNIQUE KEY unique_result (battle_id, student_id)
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS coding_problems (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(180) NOT NULL,
        statement TEXT NOT NULL,
        difficulty ENUM('easy','medium','hard','company') DEFAULT 'easy',
        starter_code TEXT DEFAULT NULL,
        input_format TEXT DEFAULT NULL,
        output_format TEXT DEFAULT NULL,
        constraints TEXT DEFAULT NULL,
        sample_input TEXT DEFAULT NULL,
        sample_output TEXT DEFAULT NULL,
        created_by INT DEFAULT NULL,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS coding_problem_test_cases (
        id INT AUTO_INCREMENT PRIMARY KEY,
        problem_id INT NOT NULL,
        input_data TEXT NOT NULL,
        expected_output TEXT NOT NULL,
        is_sample TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (problem_id) REFERENCES coding_problems(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS coding_problem_submissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        problem_id INT NOT NULL,
        student_id INT NOT NULL,
        language VARCHAR(40) DEFAULT 'python',
        source_code LONGTEXT NOT NULL,
        status ENUM('pending','accepted','wrong_answer','runtime_error','compilation_error','pending_review','reviewed') DEFAULT 'pending',
        score INT DEFAULT 0,
        executed_output TEXT DEFAULT NULL,
        error_message TEXT DEFAULT NULL,
        review_status ENUM('draft','pending_review','reviewed') DEFAULT 'draft',
        review_notes TEXT DEFAULT NULL,
        reviewed_by INT DEFAULT NULL,
        reviewed_at TIMESTAMP NULL DEFAULT NULL,
        submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (problem_id) REFERENCES coding_problems(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB");

    $pdo->exec("ALTER TABLE coding_problem_submissions ADD COLUMN IF NOT EXISTS review_status ENUM('draft','pending_review','reviewed') DEFAULT 'draft'");
    $pdo->exec("ALTER TABLE coding_problem_submissions ADD COLUMN IF NOT EXISTS review_notes TEXT DEFAULT NULL");
    $pdo->exec("ALTER TABLE coding_problem_submissions ADD COLUMN IF NOT EXISTS reviewed_by INT DEFAULT NULL");
    $pdo->exec("ALTER TABLE coding_problem_submissions ADD COLUMN IF NOT EXISTS reviewed_at TIMESTAMP NULL DEFAULT NULL");
    $pdo->exec("ALTER TABLE coding_problem_submissions MODIFY status ENUM('pending','accepted','wrong_answer','runtime_error','compilation_error','pending_review','reviewed') DEFAULT 'pending'");

    $pdo->exec("CREATE TABLE IF NOT EXISTS ai_conversations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        title VARCHAR(180) NOT NULL DEFAULT 'New coding conversation',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_ai_conversations_student_updated (student_id, updated_at)
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS ai_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        conversation_id INT NOT NULL,
        role ENUM('user','assistant') NOT NULL,
        content LONGTEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (conversation_id) REFERENCES ai_conversations(id) ON DELETE CASCADE,
        INDEX idx_ai_messages_conversation_created (conversation_id, created_at)
    ) ENGINE=InnoDB");
} catch (PDOException $e) {
    die("Database connection failed. Please check config/db.php settings. (" . htmlspecialchars($e->getMessage()) . ")");
}
