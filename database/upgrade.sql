-- ==========================================================
-- SLB TechVerse - UPGRADE SCRIPT
-- Run this ONLY if you already imported the old slb_techverse.sql
-- and don't want to lose existing data.
-- If this is a fresh install, just import slb_techverse.sql instead
-- (it already contains everything below).
-- ==========================================================
USE slb_techverse;

CREATE TABLE IF NOT EXISTS lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT,
    concept TEXT,
    syntax TEXT,
    coding_task TEXT,
    starter_code TEXT,
    expected_output VARCHAR(255) DEFAULT NULL,
    video_url VARCHAR(255) DEFAULT NULL,
    resource_link VARCHAR(255) DEFAULT NULL,
    duration_minutes INT DEFAULT 10,
    order_no INT DEFAULT 0,
    exercise_difficulty ENUM('easy','medium','hard','advanced') DEFAULT 'easy',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

ALTER TABLE lessons
    ADD COLUMN IF NOT EXISTS concept TEXT,
    ADD COLUMN IF NOT EXISTS syntax TEXT,
    ADD COLUMN IF NOT EXISTS coding_task TEXT,
    ADD COLUMN IF NOT EXISTS starter_code TEXT,
    ADD COLUMN IF NOT EXISTS expected_output VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS video_url VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS resource_link VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS duration_minutes INT DEFAULT 10,
    ADD COLUMN IF NOT EXISTS order_no INT DEFAULT 0,
    ADD COLUMN IF NOT EXISTS exercise_difficulty ENUM('easy','medium','hard','advanced') DEFAULT 'easy',
    ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

CREATE TABLE IF NOT EXISTS lesson_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed TINYINT(1) DEFAULT 1,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (student_id, lesson_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lesson_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    student_id INT NOT NULL,
    submitted_code TEXT NOT NULL,
    status ENUM('pending','reviewed','approved','rejected') DEFAULT 'pending',
    faculty_feedback TEXT DEFAULT NULL,
    score INT DEFAULT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    language VARCHAR(50) DEFAULT NULL,
    description TEXT NOT NULL,
    criteria TEXT NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    badge_id INT NOT NULL,
    student_id INT NOT NULL,
    awarded_by INT DEFAULT NULL,
    awarded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT DEFAULT NULL,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (awarded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample syllabus for course id 1, 2, 3 (skip/edit if your course IDs differ)
INSERT INTO lessons (course_id, title, description, concept, syntax, coding_task, starter_code, expected_output, video_url, resource_link, duration_minutes, order_no, exercise_difficulty) VALUES
(1, 'Introduction to Python & Setup', 'What is Python, installing Python, writing your first program.', 'Python is a high-level interpreted language that uses indentation to define code blocks.', 'print("Hello, World!")', 'Write a Python script that prints \"Hello, World!\".', 'print("")', 'Hello, World!', 'https://www.youtube.com/embed/rfscVS0vtbw', NULL, 15, 1, 'easy'),
(1, 'Variables & Data Types', 'Understanding variables, strings, integers, floats and booleans.', 'Python variables do not require explicit type declarations. Common types are int, float, str, bool, list, dict.', 'name = "Alice"\nage = 25\npi = 3.14\nflag = True', 'Create variables and print each value on a separate line.', 'name = "Alice"\nage = 25\npi = 3.14\nflag = True\nprint(name)\nprint(age)\nprint(pi)\nprint(flag)', 'Alice\n25\n3.14\nTrue', 'https://www.youtube.com/embed/khKv-8q7YmY', NULL, 20, 2, 'easy'),
(1, 'Conditional Statements', 'if, elif, else and real-life decision-making problems.', 'Use if, elif, else to branch logic when conditions vary.', 'score = 70\nif score >= 90:\n    print("A")\nelif score >= 75:\n    print("B")\nelse:\n    print("C")', 'Write a script that prints A, B, or C based on a score value.', 'score = 68\nif score >= 90:\n    print("A")\nelif score >= 75:\n    print("B")\nelse:\n    print("C")', 'C', NULL, NULL, 18, 3, 'easy');

CREATE TABLE IF NOT EXISTS tutorials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    module VARCHAR(50) NOT NULL,
    title VARCHAR(180) NOT NULL,
    content TEXT NOT NULL,
    video_url VARCHAR(255) DEFAULT NULL,
    resource_link VARCHAR(255) DEFAULT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT,
    difficulty ENUM('easy','medium','hard','company') DEFAULT 'easy',
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_option ENUM('a','b','c','d') NOT NULL,
    explanation TEXT,
    order_no INT DEFAULT 0,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT DEFAULT 0,
    total_questions INT DEFAULT 0,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ai_conversations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    title VARCHAR(180) NOT NULL DEFAULT 'New coding conversation',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_ai_conversations_student_updated (student_id, updated_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ai_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    conversation_id INT NOT NULL,
    role ENUM('user','assistant') NOT NULL,
    content LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES ai_conversations(id) ON DELETE CASCADE,
    INDEX idx_ai_messages_conversation_created (conversation_id, created_at)
) ENGINE=InnoDB;
