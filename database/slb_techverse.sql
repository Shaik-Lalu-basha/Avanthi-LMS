-- ==========================================================
-- SLB TechVerse - Database Schema
-- Learn Beyond Code. Build the Future.
-- Developed by: Shaik Lalu Basha
-- Contact: 7993417685 | founder.escorttechhub@gmail.com
-- ==========================================================

CREATE DATABASE IF NOT EXISTS slb_techverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE slb_techverse;

-- ----------------------------------------------------------
-- Table: users  (Admin / Faculty / Student - all in one, role based)
-- ----------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','faculty','student') NOT NULL DEFAULT 'student',
    phone VARCHAR(20) DEFAULT NULL,
    profile_image VARCHAR(255) DEFAULT 'assets/images/default-avatar.png',
    xp_points INT DEFAULT 0,
    status ENUM('active','blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: courses (PythonVerse, WebVerse, AIVerse, CloudVerse, DataVerse, AppVerse)
-- ----------------------------------------------------------
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    module VARCHAR(50) NOT NULL,          -- PythonVerse / WebVerse / AIVerse etc.
    description TEXT,
    stage VARCHAR(80) DEFAULT 'Stage 1 - Foundation',
    faculty_id INT DEFAULT NULL,
    thumbnail VARCHAR(255) DEFAULT 'assets/images/course-default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: enrollments (student <-> course progress)
-- ----------------------------------------------------------
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    progress INT DEFAULT 0,               -- 0 to 100 %
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: assignments (created by faculty)
-- ----------------------------------------------------------
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    faculty_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    due_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: submissions (student submits assignment)
-- ----------------------------------------------------------
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    student_id INT NOT NULL,
    file_path VARCHAR(255) DEFAULT NULL,
    remarks TEXT,
    grade VARCHAR(10) DEFAULT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: lessons (the actual syllabus content inside a course)
-- ----------------------------------------------------------
CREATE TABLE lessons (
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

-- ----------------------------------------------------------
-- Table: lesson_progress (tracks which lessons a student finished)
-- ----------------------------------------------------------
CREATE TABLE lesson_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed TINYINT(1) DEFAULT 1,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (student_id, lesson_id)
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: lesson_submissions (student code submissions for lessons)
-- ----------------------------------------------------------
CREATE TABLE lesson_submissions (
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

-- ----------------------------------------------------------
-- Table: badges (badges that can be awarded)
-- ----------------------------------------------------------
CREATE TABLE badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    language VARCHAR(50) DEFAULT NULL,
    description TEXT NOT NULL,
    criteria TEXT NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: user_badges (student badges awarded by admin/faculty)
-- ----------------------------------------------------------
CREATE TABLE user_badges (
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

-- ----------------------------------------------------------
-- Table: tutorials (standalone knowledge-base articles per module)
-- ----------------------------------------------------------
CREATE TABLE tutorials (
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

-- ----------------------------------------------------------
-- Table: quizzes (practice / interview question sets per course)
-- ----------------------------------------------------------
CREATE TABLE quizzes (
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

-- ----------------------------------------------------------
-- Table: quiz_questions (MCQ questions belonging to a quiz)
-- ----------------------------------------------------------
CREATE TABLE quiz_questions (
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

-- ----------------------------------------------------------
-- Table: quiz_attempts (student results per quiz attempt)
-- ----------------------------------------------------------
CREATE TABLE quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT DEFAULT 0,
    total_questions INT DEFAULT 0,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: attendance
-- ----------------------------------------------------------
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    faculty_id INT NOT NULL,
    course_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present','absent') DEFAULT 'present',
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, course_id, attendance_date)
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: projects (mini/major projects submitted by students)
-- ----------------------------------------------------------
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT DEFAULT NULL,
    project_title VARCHAR(150) NOT NULL,
    project_link VARCHAR(255) DEFAULT NULL,
    description TEXT,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: activity_log (for admin analytics)
-- ----------------------------------------------------------
CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------------------------------------
-- Table: notifications (user alerts and messages)
-- ----------------------------------------------------------
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- DEFAULT SEED DATA
-- ==========================================================

-- Default Admin  (email: admin@slbtechverse.com | password: Admin@123)
INSERT INTO users (full_name, email, password, role, phone) VALUES
('Shaik Lalu Basha', 'admin@slbtechverse.com', '$2b$10$Ybx6OYvN.8NBuckiYkxN2eaIDAuVdm6dQy4yCW4WtNQIwbbxTQcpK', 'admin', '7993417685');

-- Default Faculty (email: faculty@slbtechverse.com | password: Faculty@123)
INSERT INTO users (full_name, email, password, role, phone) VALUES
('Demo Faculty', 'faculty@slbtechverse.com', '$2b$10$wN8Zsh1One6KNrJ0Go8yXue1xIa9TEsKA8u2JRfHwEuNFJ4t.f6sy', 'faculty', '9999999999');

-- Default Student (email: student@slbtechverse.com | password: Student@123)
INSERT INTO users (full_name, email, password, role, phone) VALUES
('Demo Student', 'student@slbtechverse.com', '$2b$10$yBc2zTxw5aqoimwpWwCJ1OfuyPUDzTSQhbcHPyI2RaqDXmFtZmVYO', 'student', '8888888888');

-- Sample Courses (aligned with platform modules)
INSERT INTO courses (title, module, description, stage, faculty_id) VALUES
('Python for Beginners', 'PythonVerse', 'Learn Python from scratch with real-world mini projects.', 'Stage 2 - Programming', 2),
('Web Development Bootcamp', 'WebVerse', 'HTML, CSS, JavaScript, React and Node.js full stack journey.', 'Stage 3 - Software Development', 2),
('Machine Learning Fundamentals', 'AIVerse', 'Introduction to ML, Deep Learning and Generative AI.', 'Stage 4 - Advanced Technologies', 2),
('Cloud Computing with AWS', 'CloudVerse', 'AWS, Docker, Kubernetes and DevOps basics.', 'Stage 4 - Advanced Technologies', 2),
('Data Analytics with SQL & Power BI', 'DataVerse', 'SQL queries, Power BI dashboards, Excel analytics.', 'Stage 4 - Advanced Technologies', 2);

-- Sample Lessons / Syllabus for Course 1: Python for Beginners
INSERT INTO lessons (course_id, title, description, concept, syntax, coding_task, starter_code, expected_output, video_url, resource_link, duration_minutes, order_no, exercise_difficulty) VALUES
(1, 'Introduction to Python & Setup', 'What Python is and how the interpreter works.', 'Python is a high-level interpreted language that uses indentation instead of braces and supports procedural, object-oriented, and functional styles.', 'print("Hello, World!")', 'Write a Python script that prints \"Hello, World!\" exactly as shown.', 'print("")', 'Hello, World!', 'https://www.youtube.com/embed/rfscVS0vtbw', NULL, 15, 1, 'easy'),
(1, 'Variables & Data Types', 'Learn how Python stores and uses data.', 'Python variables do not require explicit type declarations. Common data types include int, float, str, bool, list, tuple, dict, and set.', 'name = "Alice"\nage = 25\npi = 3.14\nis_active = True', 'Create variables for a name, age, pi value, and a boolean flag, then print each variable on a separate line.', 'name = "Alice"\nage = 25\npi = 3.14\nis_active = True\nprint(name)\nprint(age)\nprint(pi)\nprint(is_active)', 'Alice\n25\n3.14\nTrue', 'https://www.youtube.com/embed/khKv-8q7YmY', NULL, 20, 2, 'easy'),
(1, 'Conditional Statements', 'Use if, elif, and else to make decisions.', 'Python uses if, elif, and else to branch execution. Comparisons include ==, !=, <, >, <=, and >=.', 'score = 72\nif score >= 90:\n    grade = "A"\nelif score >= 75:\n    grade = "B"\nelse:\n    grade = "C"\nprint(grade)', 'Build a script that checks a numeric score and prints A, B, C, or F following these rules: 90+ => A, 75+ => B, 60+ => C, otherwise F.', 'score = 68\nif score >= 90:\n    grade = "A"\nelif score >= 75:\n    grade = "B"\nelif score >= 60:\n    grade = "C"\nelse:\n    grade = "F"\nprint(grade)', 'C', NULL, NULL, 18, 3, 'easy'),
(1, 'Loops in Python', 'Repeat actions using for and while loops.', 'for loops iterate over sequences, while loops repeat while a condition is true. break stops the loop, continue skips the current iteration.', 'for i in range(5):\n    print(i)\ncount = 0\nwhile count < 3:\n    print(count)\n    count += 1', 'Write a loop that prints numbers 1 through 5, then a second loop that prints odd numbers from 1 to 9.', 'for i in range(1, 6):\n    print(i)\nfor j in range(1, 10, 2):\n    print(j)', '1\n2\n3\n4\n5\n1\n3\n5\n7\n9', NULL, NULL, 20, 4, 'medium'),
(1, 'Functions, Lists & Dictionaries', 'Create reusable functions and organize data in lists and dictionaries.', 'Functions are defined with def. Lists are ordered collections, dictionaries store key/value pairs.', 'def greet(name):\n    return f"Hello, {name}!"\nfruits = ["apple", "banana", "cherry"]\nstudent = {"name": "John", "score": 88}', 'Define a function that accepts a name and returns a greeting, then create a list and a dictionary and print their values.', 'def greet(name):\n    return f"Hello, {name}!"\nprint(greet("Jenny"))\nfruits = ["apple", "banana", "cherry"]\nstudent = {"name": "John", "score": 88}\nprint(fruits[1])\nprint(student["score"])', 'Hello, Jenny!\nbanana\n88', NULL, NULL, 25, 5, 'medium'),
(1, 'Python Modules & File I/O', 'Import modules and read/write files.', 'Use import to bring in modules like math and os. Open files with open(), then read/write and close them using with statements.', 'import math\nwith open("sample.txt", "w") as f:\n    f.write("Hello\n")\nwith open("sample.txt", "r") as f:\n    print(f.read())', 'Write a script that imports math and prints the square root of 25.', 'import math\nprint(math.sqrt(25))', '5.0', NULL, NULL, 25, 6, 'medium'),
(1, 'Object-Oriented Python', 'Classes, objects, methods, and properties.', 'Define classes with class keyword, use __init__ for constructors, and call methods on objects.', 'class Student:\n    def __init__(self, name, score):\n        self.name = name\n        self.score = score\n    def greeting(self):\n        return f"{self.name} scored {self.score}"

student = Student("Asha", 92)\nprint(student.greeting())', 'Create a Student class with name and score, then instantiate it and print the greeting.', 'class Student:\n    def __init__(self, name, score):\n        self.name = name\n        self.score = score\n    def greeting(self):\n        return f"{self.name} scored {self.score}"

student = Student("Asha", 92)\nprint(student.greeting())', 'Asha scored 92', NULL, NULL, 30, 7, 'hard'),
(1, 'Error Handling & Debugging', 'Catch exceptions and debug code gracefully.', 'Use try, except, else, and finally to handle runtime errors. Print helpful errors and avoid crashes.', 'try:\n    value = int("abc")\nexcept ValueError as e:\n    print("Invalid integer", e)', 'Write a script that attempts to convert text to int and prints \"Invalid input\" if conversion fails.', 'try:\n    value = int("abc")\nexcept ValueError:\n    print("Invalid input")', 'Invalid input', NULL, NULL, 25, 8, 'hard'),
(1, 'Data Structures & Comprehensions', 'Create lists, sets, dicts, and comprehensions.', 'List and dictionary comprehensions create collections concisely. Example: squares = [x*x for x in range(5)]', 'squares = [x*x for x in range(5)]\nfirst_three = squares[:3]\nprint(squares)\nprint(first_three)', 'Generate a list of squares from 0 to 4 and print the first three values.', 'squares = [x*x for x in range(5)]\nprint(squares[:3])', '[0, 1, 4]', NULL, NULL, 25, 9, 'hard'),
(1, 'Advanced Python: Generators & Decorators', 'Use generators and decorators to write more powerful Python.', 'Generators use yield to produce values lazily. Decorators wrap functions to modify behavior.', '@uppercase\ndef greet(name):\n    return f"Hello, {name}"', 'Write a decorator that converts function output to uppercase and apply it to a greeting function.', 'def uppercase(func):\n    def wrapper(*args, **kwargs):\n        return func(*args, **kwargs).upper()\n    return wrapper\n\n@uppercase\ndef greet(name):\n    return f"Hello, {name}"
\nprint(greet("Sara"))', 'HELLO, SARA', NULL, NULL, 30, 10, 'advanced');

-- Sample Lessons for Course 2: Web Development Bootcamp
INSERT INTO lessons (course_id, title, description, concept, syntax, coding_task, starter_code, expected_output, video_url, resource_link, duration_minutes, order_no, exercise_difficulty) VALUES
(2, 'HTML Fundamentals', 'Tags, document structure, attributes, and semantic HTML.', 'HTML documents use tags like <html>, <head>, <body>, <h1>, <p>, and <a>. Use semantic tags like <article>, <section>, and <nav>.', '<!DOCTYPE html>\n<html>\n  <head>\n    <title>Page</title>\n  </head>\n  <body>\n    <h1>Hello</h1>\n  </body>\n</html>', 'Build a simple HTML page with a heading, paragraph, and an external link.', NULL, NULL, 'https://www.youtube.com/embed/UB1O30fR-EE', NULL, 20, 1, 'easy'),
(2, 'CSS Styling & Flexbox', 'Style HTML with CSS and build responsive layouts with Flexbox.', 'Use selectors, box model properties, display:flex, justify-content, align-items, padding, margin and gap.', 'body { font-family: Arial, sans-serif; }\n.container { display: flex; justify-content: center; gap: 10px; }', 'Create CSS rules for a container that centers children horizontally and vertically.', NULL, NULL, NULL, NULL, 25, 2, 'medium'),
(2, 'JavaScript Basics', 'Variables, functions, and DOM access.', 'JavaScript variables can be declared with let, const, and var. Functions are defined with function keyword or arrow syntax.', 'const message = "Hello";\nfunction greet() {\n  console.log(message);\n}', 'Write a script that logs a greeting to the console and changes the text of an element with id page-title.', NULL, NULL, NULL, NULL, 25, 3, 'medium'),
(2, 'Mini Project: Landing Page', 'Combine HTML, CSS and JavaScript into a responsive landing page.', 'A responsive page uses mobile-first CSS, Flexbox or Grid, and progressive enhancement for interaction.', NULL, NULL, NULL, NULL, NULL, 35, 4, 'hard');

-- Sample Lessons for Course 3: Machine Learning Fundamentals
INSERT INTO lessons (course_id, title, description, concept, syntax, coding_task, starter_code, expected_output, video_url, resource_link, duration_minutes, order_no, exercise_difficulty) VALUES
(3, 'What is Machine Learning?', 'Supervised vs unsupervised learning, real-world use cases.', 'Machine learning teaches systems to learn from data rather than being explicitly programmed. Common types are supervised, unsupervised, and reinforcement learning.', 'from sklearn.linear_model import LinearRegression\nmodel = LinearRegression()', 'Explain in comments the difference between supervised and unsupervised learning within a Python script.', '# Super Supervised learning uses labeled data\n# Unsupervised learning uses unlabeled data\nprint("Supervised vs Unsupervised")', 'Supervised vs Unsupervised', NULL, NULL, 15, 1, 'easy'),
(3, 'Data Preprocessing', 'Cleaning data, handling missing values, feature scaling.', 'Use pandas for data frames, fillna() for missing values, and StandardScaler to normalize numeric features.', 'import pandas as pd\ndf = pd.DataFrame({"x": [1,2,None], "y": [5, None, 7]})\ndf = df.fillna(0)', 'Write Python code to replace missing values with 0 and print the updated data frame.', 'import pandas as pd\ndf = pd.DataFrame({"x": [1,2,None], "y": [5, None, 7]})\ndf = df.fillna(0)\nprint(df)', 'x    y\n0  1.0  5.0\n1  2.0  0.0\n2  0.0  7.0', NULL, NULL, 20, 2, 'medium'),
(3, 'Your First ML Model', 'Training a simple regression model with scikit-learn.', 'Create training data arrays, fit a linear regression model, and make a prediction.', 'from sklearn.linear_model import LinearRegression\nX = [[1],[2],[3]]\ny = [2,4,6]\nmodel = LinearRegression()\nmodel.fit(X, y)', 'Build a simple linear regression model and predict the output for X = [[4]].', 'from sklearn.linear_model import LinearRegression\nX = [[1],[2],[3]]\ny = [2,4,6]\nmodel = LinearRegression()\nmodel.fit(X, y)\nprint(model.predict([[4]]))', '[8.]', NULL, NULL, 30, 3, 'hard');

-- Sample Tutorials (knowledge-base library)
INSERT INTO tutorials (module, title, content, video_url, created_by) VALUES
('PythonVerse', 'Python Cheat Sheet for Beginners', 'Python is an interpreted, high-level language known for readability. Key building blocks: variables (no declared type needed), data types (int, float, str, bool, list, dict, tuple, set), control flow (if/elif/else, for, while), and functions defined with the def keyword. Use print() for output and input() to read user input. Indentation defines code blocks instead of curly braces, so consistent spacing is mandatory.', 'https://www.youtube.com/embed/rfscVS0vtbw', 2),
('WebVerse', 'Understanding the Box Model in CSS', 'Every HTML element is a rectangular box made up of four layers, from inside out: content, padding, border, and margin. The box-sizing: border-box property is commonly used so width/height calculations include padding and border, avoiding layout surprises. Flexbox and CSS Grid build on top of this model to arrange multiple boxes in a page.', NULL, 2),
('AIVerse', 'Supervised vs Unsupervised Learning', 'Supervised learning trains a model on labeled data (input plus the correct output), such as predicting house prices from features. Unsupervised learning finds patterns in unlabeled data, such as clustering customers by purchase behavior. Reinforcement learning, a third category, learns through trial-and-error rewards, common in robotics and game-playing AI.', NULL, 2);

-- Sample Quiz for Course 1: Python for Beginners
INSERT INTO quizzes (course_id, title, description, difficulty, created_by) VALUES
(1, 'Python Basics Quiz', 'Test your understanding of Python fundamentals covered in this course.', 'easy', 2);

INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no) VALUES
(1, 'Which keyword is used to define a function in Python?', 'function', 'def', 'func', 'lambda', 'b', 'def is the keyword used to define a function in Python.', 1),
(1, 'What will print(type(5.0)) output?', 'class int', 'class float', 'class str', 'class double', 'b', '5.0 has a decimal point, so Python treats it as a float.', 2),
(1, 'Which data structure uses key-value pairs?', 'list', 'tuple', 'dictionary', 'set', 'c', 'A dictionary stores data as key-value pairs.', 3),
(1, 'What does the len() function return for a string?', 'The first character', 'The number of characters', 'The last character', 'Nothing', 'b', 'len() returns the total count of characters in a string.', 4);

-- Sample Interview-Level Quiz for Course 2: Web Development Bootcamp
INSERT INTO quizzes (course_id, title, description, difficulty, created_by) VALUES
(2, 'HTML & CSS Interview Questions', 'Common interview questions asked for frontend developer roles.', 'company', 2);

INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no) VALUES
(2, 'Which CSS property is used to create space between the border and content?', 'margin', 'padding', 'spacing', 'gap', 'b', 'Padding creates space inside the border, between the border and the content.', 1),
(2, 'Which HTML tag is used to link an external CSS file?', 'style tag', 'script tag', 'link tag', 'css tag', 'c', 'The link tag inside head is used to reference external stylesheets.', 2),
(2, 'What does responsive design mean?', 'A site that loads fast', 'A site that adapts layout to different screen sizes', 'A site with animations', 'A site using only JavaScript', 'b', 'Responsive design ensures a website adapts its layout across devices and screen sizes.', 3);

-- Sample Badges
INSERT INTO badges (title, language, description, criteria, image_url) VALUES
('Python Novice', 'Python', 'Completed the first Python module and submitted the first live coding task.', 'Complete at least 3 Python lessons with approved code submissions.', NULL),
('JavaScript Coder', 'JavaScript', 'Solved 5 JavaScript live coding exercises with correct code output.', 'Submit 5 approved JavaScript lesson code tasks.', NULL),
('PHP Developer', 'PHP', 'Demonstrated strong problem-solving in PHP challenges.', 'Get 3 medium or hard PHP exercises approved by faculty.', NULL);

-- Login credentials after import:
--   Admin   -> admin@slbtechverse.com   / Admin@123
--   Faculty -> faculty@slbtechverse.com / Faculty@123
--   Student -> student@slbtechverse.com / Student@123
-- (Please change these passwords after first login in a production setup.)
