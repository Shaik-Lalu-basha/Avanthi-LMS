-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 23, 2026 at 05:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `slb_techverse`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `activity` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `activity`, `created_at`) VALUES
(1, 1, 'Logged out', '2026-08-04 16:31:22'),
(2, 3, 'Logged in', '2026-08-04 16:34:21'),
(3, 3, 'Logged out', '2026-08-04 16:35:20'),
(4, 1, 'Logged in', '2026-08-04 16:35:38'),
(5, 1, 'Logged out', '2026-08-04 16:39:38'),
(6, 3, 'Logged in', '2026-08-04 16:39:53'),
(7, 3, 'Logged out', '2026-08-04 16:40:49'),
(8, 1, 'Logged in', '2026-08-04 16:41:09'),
(9, 1, 'Logged out', '2026-08-04 17:02:23'),
(10, 3, 'Logged in', '2026-08-04 17:02:40'),
(11, 1, 'Logged in', '2026-08-06 16:53:09'),
(12, 1, 'Logged out', '2026-08-06 17:01:35'),
(13, 2, 'Logged in', '2026-08-06 17:01:58'),
(14, 2, 'Logged out', '2026-08-06 17:02:26'),
(15, 3, 'Logged in', '2026-08-06 17:03:03'),
(16, 1, 'Logged in', '2026-08-07 06:56:12'),
(17, 1, 'Logged out', '2026-08-07 06:56:35'),
(18, 3, 'Logged in', '2026-08-07 06:56:47'),
(19, 3, 'Logged out', '2026-08-07 06:59:28'),
(20, 1, 'Logged in', '2026-08-07 06:59:39'),
(21, 1, 'Logged in', '2026-08-21 13:27:51'),
(22, 1, 'Logged out', '2026-08-21 14:58:22'),
(23, 3, 'Logged in', '2026-08-21 14:58:49'),
(24, 3, 'Logged out', '2026-08-21 15:03:59'),
(25, 3, 'Logged in', '2026-08-21 15:04:29'),
(26, 3, 'Logged out', '2026-08-21 15:05:18'),
(27, 4, 'Logged in', '2026-08-21 15:53:32'),
(28, 3, 'Logged in', '2026-08-22 08:46:03'),
(29, 3, 'Logged out', '2026-08-22 08:46:33'),
(30, 2, 'Logged in', '2026-08-22 08:46:55'),
(31, 2, 'Logged out', '2026-08-22 08:47:14'),
(32, 3, 'Logged in', '2026-08-22 08:47:29'),
(33, 3, 'Logged out', '2026-08-22 08:48:44'),
(34, 2, 'Logged in', '2026-08-22 08:49:08'),
(35, 1, 'Logged in', '2026-08-22 16:57:04'),
(36, 1, 'Logged out', '2026-08-22 17:09:02'),
(37, 3, 'Logged in', '2026-08-22 17:09:24'),
(38, 3, 'Logged out', '2026-08-22 17:21:03'),
(39, 1, 'Logged in', '2026-08-22 17:21:14'),
(40, 1, 'Logged out', '2026-08-22 17:22:08'),
(41, 2, 'Logged in', '2026-08-22 17:22:20'),
(42, 2, 'Logged out', '2026-08-22 17:25:33'),
(43, 3, 'Logged in', '2026-08-22 17:25:51'),
(44, 3, 'Logged out', '2026-08-22 17:26:36'),
(45, 2, 'Logged in', '2026-08-22 17:26:52'),
(46, 2, 'Logged out', '2026-08-22 17:33:09'),
(47, 3, 'Logged in', '2026-08-22 17:33:21'),
(48, 3, 'Logged in', '2026-08-23 03:52:22');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `course_id`, `faculty_id`, `title`, `description`, `due_date`, `created_at`) VALUES
(1, 1, 2, 'Python Basics Practice', 'Create a Python program that stores a student name, age, and course name in variables, then prints a clear summary. Include comments explaining each variable and submit your .py file or a PDF of your solution.', '2026-08-29', '2026-08-22 17:19:59'),
(2, 1, 2, 'Build a Grade Calculator', 'Write a Python program that reads marks for three subjects, calculates the total and average, and prints a grade using if/elif/else conditions. Handle the input clearly and include at least three test examples in your submission.', '2026-09-05', '2026-08-22 17:19:59'),
(3, 1, 2, 'Python Contact Book Project', 'Build a small menu-driven contact book using a Python dictionary. Support adding a contact, searching by name, listing contacts, and exiting the program. Submit your source code and a short document with sample runs.', '2026-09-12', '2026-08-22 17:19:59');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent') DEFAULT 'present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

CREATE TABLE `badges` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `language` varchar(50) DEFAULT NULL,
  `description` text NOT NULL,
  `criteria` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `battle_participants`
--

CREATE TABLE `battle_participants` (
  `id` int(11) NOT NULL,
  `battle_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `submission_text` text DEFAULT NULL,
  `language` varchar(40) DEFAULT 'python',
  `score` int(11) DEFAULT NULL,
  `status` enum('joined','submitted','reviewed') DEFAULT 'joined',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `battle_results`
--

CREATE TABLE `battle_results` (
  `id` int(11) NOT NULL,
  `battle_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `score` int(11) DEFAULT 0,
  `rank_position` int(11) DEFAULT 0,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coding_battles`
--

CREATE TABLE `coding_battles` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `difficulty` enum('easy','medium','hard','company') DEFAULT 'medium',
  `duration_minutes` int(11) DEFAULT 30,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `status` enum('draft','active','closed') DEFAULT 'draft',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coding_problems`
--

CREATE TABLE `coding_problems` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `statement` text NOT NULL,
  `difficulty` enum('easy','medium','hard','company') DEFAULT 'easy',
  `starter_code` text DEFAULT NULL,
  `input_format` text DEFAULT NULL,
  `output_format` text DEFAULT NULL,
  `constraints` text DEFAULT NULL,
  `sample_input` text DEFAULT NULL,
  `sample_output` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coding_problems`
--

INSERT INTO `coding_problems` (`id`, `title`, `statement`, `difficulty`, `starter_code`, `input_format`, `output_format`, `constraints`, `sample_input`, `sample_output`, `created_by`, `is_active`, `created_at`) VALUES
(1, 'Print Hello, World!', 'Write a Python program that prints the message \"Hello, World!\" on the screen.', 'easy', '# Write your code below', 'No input is required.', 'Print the text:\r\n\r\nHello, World!', 'No input is required.\r\nOutput must exactly match the required format.', '(No Input)', 'Hello, World!', 1, 1, '2026-08-04 16:39:35'),
(2, 'Sum of Two Numbers', 'Read two integers and print their sum.', 'easy', 'a, b = map(int, input().split())\n# Write your solution here', 'One line containing two space-separated integers.', 'Print one integer: the sum of the two values.', 'The values are between -10^9 and 10^9.', '7 5', '12', 1, 1, '2026-08-22 17:02:24'),
(3, 'Count Vowels', 'Read a line of text and count the vowels a, e, i, o, and u. Treat uppercase and lowercase letters equally.', 'easy', 'text = input()\n# Write your solution here', 'One line containing a string.', 'Print one integer: the number of vowels.', 'The string contains at most 1000 characters.', 'Hello Python', '3', 1, 1, '2026-08-22 17:02:43'),
(4, 'Find the Largest Number', 'Read three integers and print the largest value without sorting the input.', 'medium', 'numbers = list(map(int, input().split()))\n# Write your solution here', 'One line containing three space-separated integers.', 'Print the largest integer.', 'The input contains exactly three integers.', '12 7 19', '19', 1, 1, '2026-08-22 17:02:43');

-- --------------------------------------------------------

--
-- Table structure for table `coding_problem_submissions`
--

CREATE TABLE `coding_problem_submissions` (
  `id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `language` varchar(40) DEFAULT 'python',
  `source_code` longtext NOT NULL,
  `status` enum('pending','accepted','wrong_answer','runtime_error','compilation_error','pending_review','reviewed') DEFAULT 'pending',
  `score` int(11) DEFAULT 0,
  `executed_output` text DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `review_status` enum('draft','pending_review','reviewed') DEFAULT 'draft',
  `review_notes` text DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coding_problem_submissions`
--

INSERT INTO `coding_problem_submissions` (`id`, `problem_id`, `student_id`, `language`, `source_code`, `status`, `score`, `executed_output`, `error_message`, `submitted_at`, `review_status`, `review_notes`, `reviewed_by`, `reviewed_at`) VALUES
(1, 1, 3, 'python', '# Write your code below\r\nprin(\"Hello,World\")', 'wrong_answer', 0, 'Traceback (most recent call last):\n  File \"C:\\Users\\LALBAS~1\\AppData\\Local\\Temp\\slb_problem_6a7215fc71a0f6.67956386\\runner.py\", line 16, in <module>\n    runpy.run_path(os.path.join(os.path.dirname(__file__), \"solution.py\"), run_name=\"__main__\")\n    ~~~~~~~~~~~~~~^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^\n  File \"<frozen runpy>\", line 294, in run_path\n  File \"<frozen runpy>\", line 98, in _run_module_code\n  File \"<frozen runpy>\", line 88, in _run_code\n  File \"C:\\Users\\LALBAS~1\\AppData\\Local\\Temp\\slb_problem_6a7215fc71a0f6.67956386\\solution.py\", line 2, in <module>\n    prin(\"Hello,World\")\n    ^^^^\nNameError: name \'prin\' is not defined. Did you mean: \'print\'?', '', '2026-08-04 16:40:28', 'reviewed', '', 4, '2026-08-21 16:18:49'),
(2, 1, 3, 'python', '# Write your code below\r\nprint(\"Hello,World\")', 'wrong_answer', 0, 'Hello,World', '', '2026-08-04 16:40:42', 'draft', NULL, NULL, NULL),
(3, 1, 3, 'python', '# Write your code below\r\nprin(\"Hello,World\")', 'wrong_answer', 0, 'Traceback (most recent call last):\n  File \"C:\\Users\\LALBAS~1\\AppData\\Local\\Temp\\slb_problem_6a721b9630de75.52062403\\runner.py\", line 16, in <module>\n    runpy.run_path(os.path.join(os.path.dirname(__file__), \"solution.py\"), run_name=\"__main__\")\n    ~~~~~~~~~~~~~~^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^\n  File \"<frozen runpy>\", line 294, in run_path\n  File \"<frozen runpy>\", line 98, in _run_module_code\n  File \"<frozen runpy>\", line 88, in _run_code\n  File \"C:\\Users\\LALBAS~1\\AppData\\Local\\Temp\\slb_problem_6a721b9630de75.52062403\\solution.py\", line 2, in <module>\n    prin(\"Hello,World\")\n    ^^^^\nNameError: name \'prin\' is not defined. Did you mean: \'print\'?', '', '2026-08-04 17:04:22', 'reviewed', 'wrong', 2, '2026-08-22 09:03:20'),
(4, 1, 3, 'python', '# Write your code below\r\nprint(\"Hello,World\")', 'wrong_answer', 0, 'Hello,World', '', '2026-08-04 17:04:35', 'pending_review', NULL, NULL, NULL),
(5, 1, 3, 'python', '# Write your code below\r\nprint(\"Hello World\")', 'wrong_answer', 0, 'Hello World', '', '2026-08-04 17:04:59', 'pending_review', NULL, NULL, NULL),
(6, 1, 3, 'python', '# Write your code below\r\nprint(\"Hello, World!\")', 'runtime_error', 100, 'Hello, World!', '', '2026-08-04 17:05:36', 'reviewed', 'Make perfect', 2, '2026-08-22 09:03:05'),
(7, 1, 3, 'python', '# Write your code below\r\nprint(\"Hello, World!\"', 'wrong_answer', 0, 'Traceback (most recent call last):\n  File \"C:\\Users\\LALBAS~1\\AppData\\Local\\Temp\\slb_problem_6a721bf86fcb20.45206873\\runner.py\", line 16, in <module>\n    runpy.run_path(os.path.join(os.path.dirname(__file__), \"solution.py\"), run_name=\"__main__\")\n    ~~~~~~~~~~~~~~^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^\n  File \"<frozen runpy>\", line 293, in run_path\n  File \"<frozen runpy>\", line 266, in _get_code_from_file\n  File \"C:\\Users\\LALBAS~1\\AppData\\Local\\Temp\\slb_problem_6a721bf86fcb20.45206873\\solution.py\", line 2\n    print(\"Hello, World!\"\n         ^\nSyntaxError: \'(\' was never closed', '', '2026-08-04 17:06:00', 'reviewed', '', 4, '2026-08-21 15:54:19'),
(8, 1, 3, 'python', '# Write your code below', 'accepted', 0, '', '', '2026-08-07 06:59:01', 'reviewed', '', 4, '2026-08-21 15:54:07'),
(9, 1, 3, 'python', '# Write your code below\r\nprint(\"Hello, World!\")', 'accepted', 100, 'Hello, World!', '', '2026-08-22 08:48:35', 'reviewed', '', 2, '2026-08-22 08:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `coding_problem_test_cases`
--

CREATE TABLE `coding_problem_test_cases` (
  `id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `input_data` text NOT NULL,
  `expected_output` text NOT NULL,
  `is_sample` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coding_problem_test_cases`
--

INSERT INTO `coding_problem_test_cases` (`id`, `problem_id`, `input_data`, `expected_output`, `is_sample`, `created_at`) VALUES
(1, 1, '(No Input)', 'Hello, World!', 0, '2026-08-04 16:39:35'),
(2, 2, '7 5', '12', 1, '2026-08-22 17:02:24'),
(3, 2, '-10 3', '-7', 0, '2026-08-22 17:02:24'),
(4, 3, 'Hello Python', '3', 1, '2026-08-22 17:02:43'),
(5, 3, 'AVANTHI', '3', 0, '2026-08-22 17:02:43'),
(6, 4, '12 7 19', '19', 1, '2026-08-22 17:02:43'),
(7, 4, '-4 -9 -2', '-2', 0, '2026-08-22 17:02:43');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `stage` varchar(80) DEFAULT 'Stage 1 - Foundation',
  `faculty_id` int(11) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT 'assets/images/course-default.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `module`, `description`, `stage`, `faculty_id`, `thumbnail`, `created_at`) VALUES
(1, 'Python for Beginners', 'PythonVerse', 'Learn Python from scratch with real-world mini projects.', 'Stage 2 - Programming', 2, 'assets/images/course-default.png', '2026-08-04 16:30:23'),
(2, 'Web Development Bootcamp', 'WebVerse', 'HTML, CSS, JavaScript, React and Node.js full stack journey.', 'Stage 3 - Software Development', 2, 'assets/images/course-default.png', '2026-08-04 16:30:23'),
(3, 'Machine Learning Fundamentals', 'AIVerse', 'Introduction to ML, Deep Learning and Generative AI.', 'Stage 4 - Advanced Technologies', 2, 'assets/images/course-default.png', '2026-08-04 16:30:23'),
(4, 'Cloud Computing with AWS', 'CloudVerse', 'AWS, Docker, Kubernetes and DevOps basics.', 'Stage 4 - Advanced Technologies', 2, 'assets/images/course-default.png', '2026-08-04 16:30:23'),
(5, 'Data Analytics with SQL & Power BI', 'DataVerse', 'SQL queries, Power BI dashboards, Excel analytics.', 'Stage 4 - Advanced Technologies', 2, 'assets/images/course-default.png', '2026-08-04 16:30:23');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `progress` int(11) DEFAULT 0,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `course_id`, `progress`, `enrolled_at`) VALUES
(1, 3, 1, 0, '2026-08-04 16:35:14');

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `concept` text DEFAULT NULL,
  `syntax` text DEFAULT NULL,
  `coding_task` text DEFAULT NULL,
  `starter_code` text DEFAULT NULL,
  `expected_output` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `resource_link` varchar(255) DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT 10,
  `order_no` int(11) DEFAULT 0,
  `exercise_difficulty` enum('easy','medium','hard','advanced') DEFAULT 'easy',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `course_id`, `title`, `description`, `concept`, `syntax`, `coding_task`, `starter_code`, `expected_output`, `video_url`, `resource_link`, `duration_minutes`, `order_no`, `exercise_difficulty`, `created_at`) VALUES
(1, 1, 'Introduction to Python & Setup', 'What Python is and how the interpreter works.', 'Python is a high-level interpreted language that uses indentation instead of braces and supports procedural, object-oriented, and functional styles.', 'print(\"Hello, World!\")', 'Write a Python script that prints \"Hello, World!\" exactly as shown.', 'print(\"\")', 'Hello, World!', 'https://www.youtube.com/embed/rfscVS0vtbw', NULL, 15, 1, 'easy', '2026-08-04 16:30:23'),
(2, 1, 'Variables & Data Types', 'Learn how Python stores and uses data.', 'Python variables do not require explicit type declarations. Common data types include int, float, str, bool, list, tuple, dict, and set.', 'name = \"Alice\"\nage = 25\npi = 3.14\nis_active = True', 'Create variables for a name, age, pi value, and a boolean flag, then print each variable on a separate line.', 'name = \"Alice\"\nage = 25\npi = 3.14\nis_active = True\nprint(name)\nprint(age)\nprint(pi)\nprint(is_active)', 'Alice\n25\n3.14\nTrue', 'https://www.youtube.com/embed/khKv-8q7YmY', NULL, 20, 2, 'easy', '2026-08-04 16:30:23'),
(3, 1, 'Conditional Statements', 'Use if, elif, and else to make decisions.', 'Python uses if, elif, and else to branch execution. Comparisons include ==, !=, <, >, <=, and >=.', 'score = 72\nif score >= 90:\n    grade = \"A\"\nelif score >= 75:\n    grade = \"B\"\nelse:\n    grade = \"C\"\nprint(grade)', 'Build a script that checks a numeric score and prints A, B, C, or F following these rules: 90+ => A, 75+ => B, 60+ => C, otherwise F.', 'score = 68\nif score >= 90:\n    grade = \"A\"\nelif score >= 75:\n    grade = \"B\"\nelif score >= 60:\n    grade = \"C\"\nelse:\n    grade = \"F\"\nprint(grade)', 'C', NULL, NULL, 18, 3, 'easy', '2026-08-04 16:30:23'),
(4, 1, 'Loops in Python', 'Repeat actions using for and while loops.', 'for loops iterate over sequences, while loops repeat while a condition is true. break stops the loop, continue skips the current iteration.', 'for i in range(5):\n    print(i)\ncount = 0\nwhile count < 3:\n    print(count)\n    count += 1', 'Write a loop that prints numbers 1 through 5, then a second loop that prints odd numbers from 1 to 9.', 'for i in range(1, 6):\n    print(i)\nfor j in range(1, 10, 2):\n    print(j)', '1\n2\n3\n4\n5\n1\n3\n5\n7\n9', NULL, NULL, 20, 4, 'medium', '2026-08-04 16:30:23'),
(5, 1, 'Functions, Lists & Dictionaries', 'Create reusable functions and organize data in lists and dictionaries.', 'Functions are defined with def. Lists are ordered collections, dictionaries store key/value pairs.', 'def greet(name):\n    return f\"Hello, {name}!\"\nfruits = [\"apple\", \"banana\", \"cherry\"]\nstudent = {\"name\": \"John\", \"score\": 88}', 'Define a function that accepts a name and returns a greeting, then create a list and a dictionary and print their values.', 'def greet(name):\n    return f\"Hello, {name}!\"\nprint(greet(\"Jenny\"))\nfruits = [\"apple\", \"banana\", \"cherry\"]\nstudent = {\"name\": \"John\", \"score\": 88}\nprint(fruits[1])\nprint(student[\"score\"])', 'Hello, Jenny!\nbanana\n88', NULL, NULL, 25, 5, 'medium', '2026-08-04 16:30:23'),
(6, 1, 'Python Modules & File I/O', 'Import modules and read/write files.', 'Use import to bring in modules like math and os. Open files with open(), then read/write and close them using with statements.', 'import math\nwith open(\"sample.txt\", \"w\") as f:\n    f.write(\"Hello\n\")\nwith open(\"sample.txt\", \"r\") as f:\n    print(f.read())', 'Write a script that imports math and prints the square root of 25.', 'import math\nprint(math.sqrt(25))', '5.0', NULL, NULL, 25, 6, 'medium', '2026-08-04 16:30:23'),
(7, 1, 'Object-Oriented Python', 'Classes, objects, methods, and properties.', 'Define classes with class keyword, use __init__ for constructors, and call methods on objects.', 'class Student:\n    def __init__(self, name, score):\n        self.name = name\n        self.score = score\n    def greeting(self):\n        return f\"{self.name} scored {self.score}\"\n\nstudent = Student(\"Asha\", 92)\nprint(student.greeting())', 'Create a Student class with name and score, then instantiate it and print the greeting.', 'class Student:\n    def __init__(self, name, score):\n        self.name = name\n        self.score = score\n    def greeting(self):\n        return f\"{self.name} scored {self.score}\"\n\nstudent = Student(\"Asha\", 92)\nprint(student.greeting())', 'Asha scored 92', NULL, NULL, 30, 7, 'hard', '2026-08-04 16:30:23'),
(8, 1, 'Error Handling & Debugging', 'Catch exceptions and debug code gracefully.', 'Use try, except, else, and finally to handle runtime errors. Print helpful errors and avoid crashes.', 'try:\n    value = int(\"abc\")\nexcept ValueError as e:\n    print(\"Invalid integer\", e)', 'Write a script that attempts to convert text to int and prints \"Invalid input\" if conversion fails.', 'try:\n    value = int(\"abc\")\nexcept ValueError:\n    print(\"Invalid input\")', 'Invalid input', NULL, NULL, 25, 8, 'hard', '2026-08-04 16:30:23'),
(9, 1, 'Data Structures & Comprehensions', 'Create lists, sets, dicts, and comprehensions.', 'List and dictionary comprehensions create collections concisely. Example: squares = [x*x for x in range(5)]', 'squares = [x*x for x in range(5)]\nfirst_three = squares[:3]\nprint(squares)\nprint(first_three)', 'Generate a list of squares from 0 to 4 and print the first three values.', 'squares = [x*x for x in range(5)]\nprint(squares[:3])', '[0, 1, 4]', NULL, NULL, 25, 9, 'hard', '2026-08-04 16:30:23'),
(10, 1, 'Advanced Python: Generators & Decorators', 'Use generators and decorators to write more powerful Python.', 'Generators use yield to produce values lazily. Decorators wrap functions to modify behavior.', '@uppercase\ndef greet(name):\n    return f\"Hello, {name}\"', 'Write a decorator that converts function output to uppercase and apply it to a greeting function.', 'def uppercase(func):\n    def wrapper(*args, **kwargs):\n        return func(*args, **kwargs).upper()\n    return wrapper\n\n@uppercase\ndef greet(name):\n    return f\"Hello, {name}\"\n\nprint(greet(\"Sara\"))', 'HELLO, SARA', NULL, NULL, 30, 10, 'advanced', '2026-08-04 16:30:23'),
(11, 1, 'Introduction to Python & Setup', 'What is Python, installing Python, writing your first program.', 'Python is a high-level interpreted language that uses indentation to define code blocks.', 'print(\"Hello, World!\")', 'Write a Python script that prints \"Hello, World!\".', 'print(\"\")', 'Hello, World!', 'https://www.youtube.com/embed/rfscVS0vtbw', NULL, 15, 1, 'easy', '2026-08-04 16:43:42'),
(12, 1, 'Variables & Data Types', 'Understanding variables, strings, integers, floats and booleans.', 'Python variables do not require explicit type declarations. Common types are int, float, str, bool, list, dict.', 'name = \"Alice\"\nage = 25\npi = 3.14\nflag = True', 'Create variables and print each value on a separate line.', 'name = \"Alice\"\nage = 25\npi = 3.14\nflag = True\nprint(name)\nprint(age)\nprint(pi)\nprint(flag)', 'Alice\n25\n3.14\nTrue', 'https://www.youtube.com/embed/khKv-8q7YmY', NULL, 20, 2, 'easy', '2026-08-04 16:43:42'),
(13, 1, 'Conditional Statements', 'if, elif, else and real-life decision-making problems.', 'Use if, elif, else to branch logic when conditions vary.', 'score = 70\nif score >= 90:\n    print(\"A\")\nelif score >= 75:\n    print(\"B\")\nelse:\n    print(\"C\")', 'Write a script that prints A, B, or C based on a score value.', 'score = 68\nif score >= 90:\n    print(\"A\")\nelif score >= 75:\n    print(\"B\")\nelse:\n    print(\"C\")', 'C', NULL, NULL, 18, 3, 'easy', '2026-08-04 16:43:42');

-- --------------------------------------------------------

--
-- Table structure for table `lesson_progress`
--

CREATE TABLE `lesson_progress` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `completed` tinyint(1) DEFAULT 1,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_submissions`
--

CREATE TABLE `lesson_submissions` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `submitted_code` text NOT NULL,
  `status` enum('pending','reviewed','approved','rejected') DEFAULT 'pending',
  `faculty_feedback` text DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 3, 'Your coding problem submission for \'Print Hello, World!\' was reviewed: Runtime Error. Feedback: Make perfect', 'http://localhost/slb-techverse/student/coding_problems.php?problem_id=1', 0, '2026-08-22 09:03:05'),
(2, 3, 'Your coding problem submission for \'Print Hello, World!\' was reviewed: Wrong Answer. Feedback: wrong', 'http://localhost/slb-techverse/student/coding_problems.php?problem_id=1', 0, '2026-08-22 09:03:20'),
(3, 3, 'Your assignment \'Build a Grade Calculator\' has been graded: A.', 'student/assignments.php', 0, '2026-08-22 17:32:10');

-- --------------------------------------------------------

--
-- Table structure for table `placement_profiles`
--

CREATE TABLE `placement_profiles` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `company_interest` varchar(100) DEFAULT 'Infosys',
  `education` text DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `projects` text DEFAULT NULL,
  `certifications` text DEFAULT NULL,
  `resume_summary` text DEFAULT NULL,
  `resume_score` int(11) DEFAULT 0,
  `mock_interview_score` int(11) DEFAULT 0,
  `readiness_score` int(11) DEFAULT 0,
  `python_score` int(11) DEFAULT 0,
  `sql_score` int(11) DEFAULT 0,
  `html_css_score` int(11) DEFAULT 0,
  `javascript_score` int(11) DEFAULT 0,
  `communication_score` int(11) DEFAULT 0,
  `projects_score` int(11) DEFAULT 0,
  `github_score` int(11) DEFAULT 0,
  `resume_skill_score` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `placement_profiles`
--

INSERT INTO `placement_profiles` (`id`, `student_id`, `company_interest`, `education`, `skills`, `projects`, `certifications`, `resume_summary`, `resume_score`, `mock_interview_score`, `readiness_score`, `python_score`, `sql_score`, `html_css_score`, `javascript_score`, `communication_score`, `projects_score`, `github_score`, `resume_skill_score`, `updated_at`) VALUES
(1, 3, 'Infosys', '', '', '', '', '', 60, 69, 63, 60, 58, 62, 57, 85, 62, 62, 61, '2026-08-21 15:01:54');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `project_title` varchar(150) NOT NULL,
  `project_link` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `difficulty` enum('easy','medium','hard','company') DEFAULT 'easy',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `course_id`, `title`, `description`, `difficulty`, `created_by`, `created_at`) VALUES
(1, 4, 'PYTHON', 'PYTHON BASICS', 'easy', 1, '2026-08-04 16:44:42'),
(2, 1, 'Python Fundamentals Quiz', 'Practice variables, data types, operators, and basic output.', 'easy', 1, '2026-08-22 17:02:24'),
(3, 1, 'Python Control Flow Quiz', 'Test your understanding of conditions, loops, ranges, and Boolean logic.', 'medium', 1, '2026-08-22 17:02:24'),
(4, 1, 'Python Functions and Collections Quiz', 'Review lists, dictionaries, function arguments, and return values.', 'medium', 1, '2026-08-22 17:02:24');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempts`
--

CREATE TABLE `quiz_attempts` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `score` int(11) DEFAULT 0,
  `total_questions` int(11) DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` enum('a','b','c','d') NOT NULL,
  `explanation` text DEFAULT NULL,
  `order_no` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `explanation`, `order_no`) VALUES
(1, 2, 'Which keyword is used to define a function in Python?', 'function', 'def', 'func', 'define', 'b', 'Python uses def to start a function definition.', 1),
(2, 2, 'What is the type of the value 3.14?', 'int', 'str', 'float', 'bool', 'c', 'A number with a decimal point is a float in Python.', 2),
(3, 2, 'Which function displays text in the console?', 'show()', 'echo()', 'write()', 'print()', 'd', 'The print() function writes values to standard output.', 3),
(4, 3, 'Which statement repeats while a condition remains true?', 'if', 'while', 'with', 'try', 'b', 'A while loop continues as long as its condition is true.', 1),
(5, 3, 'What values are produced by range(3)?', '1, 2, 3', '0, 1, 2', '0, 1, 2, 3', '3 only', 'b', 'range(3) starts at zero and stops before three.', 2),
(6, 3, 'Which keyword skips to the next loop iteration?', 'break', 'pass', 'continue', 'skip', 'c', 'continue skips the remaining body of the current iteration.', 3),
(7, 4, 'Which collection stores key-value pairs?', 'list', 'tuple', 'dictionary', 'set', 'c', 'A dictionary maps unique keys to values.', 1),
(8, 4, 'Which keyword sends a value back from a function?', 'yield', 'return', 'send', 'output', 'b', 'return ends a function and provides its result to the caller.', 2),
(9, 4, 'Which list method adds one item to the end of a list?', 'push()', 'insert_end()', 'append()', 'add()', 'c', 'append() adds a single item at the end of a list.', 3);

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `grade` varchar(10) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `assignment_id`, `student_id`, `file_path`, `remarks`, `grade`, `submitted_at`) VALUES
(1, 1, 3, NULL, '', 'B', '2026-08-22 17:20:53'),
(2, 2, 3, 'uploads/assignments/sub_3_2_1787419573.jpg', 'java', 'A', '2026-08-22 17:26:13');

-- --------------------------------------------------------

--
-- Table structure for table `tutorials`
--

CREATE TABLE `tutorials` (
  `id` int(11) NOT NULL,
  `module` varchar(50) NOT NULL,
  `title` varchar(180) NOT NULL,
  `content` text NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `resource_link` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutorials`
--

INSERT INTO `tutorials` (`id`, `module`, `title`, `content`, `video_url`, `resource_link`, `created_by`, `created_at`) VALUES
(1, 'PythonVerse', 'Python Variables and Data Types', 'Python variables are created when a value is assigned, so you do not need to declare a type separately. Common types include int for whole numbers, float for decimal values, str for text, bool for True or False values, and collections such as list, tuple, set, and dict. Use type(value) to inspect a value while learning. Choose clear variable names and keep one idea in each variable.', NULL, NULL, 1, '2026-08-22 17:06:44'),
(2, 'PythonVerse', 'Python Conditions and Loops', 'Use if, elif, and else when a program must choose between paths. Use a for loop to process each item in a sequence or a range of numbers. Use a while loop when repetition should continue until a condition changes. The break statement stops a loop, while continue skips the rest of the current iteration. Keep conditions simple and use meaningful names to make control flow easy to read.', NULL, NULL, 1, '2026-08-22 17:06:44'),
(3, 'PythonVerse', 'Writing Reusable Python Functions', 'A function groups a reusable piece of logic. Define one with def, give it a descriptive name, and accept inputs through parameters. Use return to send a result back to the caller. A good function usually has one clear responsibility. Break large tasks into small functions, validate inputs at the boundary, and avoid changing global variables inside a function.', NULL, NULL, 1, '2026-08-22 17:06:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','faculty','student') NOT NULL DEFAULT 'student',
  `phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT 'assets/images/default-avatar.png',
  `xp_points` int(11) DEFAULT 0,
  `status` enum('active','blocked') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `year` varchar(20) DEFAULT NULL,
  `branch` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `phone`, `profile_image`, `xp_points`, `status`, `created_at`, `year`, `branch`) VALUES
(1, 'Shaik Lalu Basha', 'admin@slbtechverse.com', '$2y$10$tdS5zwBgNXV/Qttj5Kmkt.7tNKSTJvLFXq25/2cy1.KdBocEtMqHW', 'admin', '7993417685', 'uploads/profile/user_1786035474_bd5510b9.jpg', 0, 'active', '2026-08-04 16:30:23', NULL, NULL),
(2, 'Demo Faculty', 'faculty@slbtechverse.com', '$2y$10$PC1WJGSUIbSTEIJ/obuhnusZWvboBbXhw9WIfogzNORvvlDCh/sPC', 'faculty', '7993417685', 'assets/images/default-avatar.png', 0, 'active', '2026-08-04 16:30:23', NULL, NULL),
(3, 'Demo Student', 'student@slbtechverse.com', '$2y$10$n7vVLAWCSyUs15.eQAjwzOmiyvA6HCvMh0w0FCLR5libiDwNtce8q', 'student', '8888888888', 'uploads/profile/user_1785863027_5750f06c.jpg', 40, 'active', '2026-08-04 16:30:23', 'II', 'CSE'),
(4, 'SHAIK LALU BASHA', '22x51a3840@srecnandyal.edu.in', '$2y$10$UUlXqPHJ5aEqxz/3o2q/kOAQ4AceRa3OT9nxAi6fIXcvwxcDxf0ju', 'faculty', '6304249294', 'uploads/profile/user_1787327604_bdab4c18.jpg', 0, 'active', '2026-08-21 15:53:24', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_badges`
--

CREATE TABLE `user_badges` (
  `id` int(11) NOT NULL,
  `badge_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `awarded_by` int(11) DEFAULT NULL,
  `awarded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`student_id`,`course_id`,`attendance_date`),
  ADD KEY `faculty_id` (`faculty_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `badges`
--
ALTER TABLE `badges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `battle_participants`
--
ALTER TABLE `battle_participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_participant` (`battle_id`,`student_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `battle_results`
--
ALTER TABLE `battle_results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_result` (`battle_id`,`student_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `coding_battles`
--
ALTER TABLE `coding_battles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `coding_problems`
--
ALTER TABLE `coding_problems`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `coding_problem_submissions`
--
ALTER TABLE `coding_problem_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `problem_id` (`problem_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `coding_problem_test_cases`
--
ALTER TABLE `coding_problem_test_cases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `problem_id` (`problem_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`student_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_progress` (`student_id`,`lesson_id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Indexes for table `lesson_submissions`
--
ALTER TABLE `lesson_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `placement_profiles`
--
ALTER TABLE `placement_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assignment_id` (`assignment_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `tutorials`
--
ALTER TABLE `tutorials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `badge_id` (`badge_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `awarded_by` (`awarded_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `badges`
--
ALTER TABLE `badges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `battle_participants`
--
ALTER TABLE `battle_participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `battle_results`
--
ALTER TABLE `battle_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coding_battles`
--
ALTER TABLE `coding_battles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coding_problems`
--
ALTER TABLE `coding_problems`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `coding_problem_submissions`
--
ALTER TABLE `coding_problem_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `coding_problem_test_cases`
--
ALTER TABLE `coding_problem_test_cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lesson_submissions`
--
ALTER TABLE `lesson_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `placement_profiles`
--
ALTER TABLE `placement_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tutorials`
--
ALTER TABLE `tutorials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_badges`
--
ALTER TABLE `user_badges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `battle_participants`
--
ALTER TABLE `battle_participants`
  ADD CONSTRAINT `battle_participants_ibfk_1` FOREIGN KEY (`battle_id`) REFERENCES `coding_battles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `battle_participants_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `battle_results`
--
ALTER TABLE `battle_results`
  ADD CONSTRAINT `battle_results_ibfk_1` FOREIGN KEY (`battle_id`) REFERENCES `coding_battles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `battle_results_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `battle_results_ibfk_3` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `coding_battles`
--
ALTER TABLE `coding_battles`
  ADD CONSTRAINT `coding_battles_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `coding_problems`
--
ALTER TABLE `coding_problems`
  ADD CONSTRAINT `coding_problems_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `coding_problem_submissions`
--
ALTER TABLE `coding_problem_submissions`
  ADD CONSTRAINT `coding_problem_submissions_ibfk_1` FOREIGN KEY (`problem_id`) REFERENCES `coding_problems` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coding_problem_submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coding_problem_test_cases`
--
ALTER TABLE `coding_problem_test_cases`
  ADD CONSTRAINT `coding_problem_test_cases_ibfk_1` FOREIGN KEY (`problem_id`) REFERENCES `coding_problems` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `lessons_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD CONSTRAINT `lesson_progress_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lesson_progress_ibfk_2` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lesson_submissions`
--
ALTER TABLE `lesson_submissions`
  ADD CONSTRAINT `lesson_submissions_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lesson_submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `placement_profiles`
--
ALTER TABLE `placement_profiles`
  ADD CONSTRAINT `placement_profiles_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `projects_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quizzes_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `quiz_attempts_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_attempts_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tutorials`
--
ALTER TABLE `tutorials`
  ADD CONSTRAINT `tutorials_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `user_badges_ibfk_1` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_badges_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_badges_ibfk_3` FOREIGN KEY (`awarded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
