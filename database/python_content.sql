-- PythonVerse starter content: three quizzes and three coding problems.
-- Safe to run more than once; records are matched by title.

INSERT INTO quizzes (course_id, title, description, difficulty, created_by)
SELECT 1, 'Python Fundamentals Quiz', 'Practice variables, data types, operators, and basic output.', 'easy', 1
WHERE NOT EXISTS (SELECT 1 FROM quizzes WHERE course_id = 1 AND title = 'Python Fundamentals Quiz');

SET @quiz_fundamentals = (SELECT id FROM quizzes WHERE course_id = 1 AND title = 'Python Fundamentals Quiz' LIMIT 1);
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_fundamentals, 'Which keyword is used to define a function in Python?', 'function', 'def', 'func', 'define', 'b', 'Python uses def to start a function definition.', 1
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_fundamentals AND question_text = 'Which keyword is used to define a function in Python?');
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_fundamentals, 'What is the type of the value 3.14?', 'int', 'str', 'float', 'bool', 'c', 'A number with a decimal point is a float in Python.', 2
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_fundamentals AND question_text = 'What is the type of the value 3.14?');
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_fundamentals, 'Which function displays text in the console?', 'show()', 'echo()', 'write()', 'print()', 'd', 'The print() function writes values to standard output.', 3
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_fundamentals AND question_text = 'Which function displays text in the console?');

INSERT INTO quizzes (course_id, title, description, difficulty, created_by)
SELECT 1, 'Python Control Flow Quiz', 'Test your understanding of conditions, loops, ranges, and Boolean logic.', 'medium', 1
WHERE NOT EXISTS (SELECT 1 FROM quizzes WHERE course_id = 1 AND title = 'Python Control Flow Quiz');

SET @quiz_control = (SELECT id FROM quizzes WHERE course_id = 1 AND title = 'Python Control Flow Quiz' LIMIT 1);
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_control, 'Which statement repeats while a condition remains true?', 'if', 'while', 'with', 'try', 'b', 'A while loop continues as long as its condition is true.', 1
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_control AND question_text = 'Which statement repeats while a condition remains true?');
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_control, 'What values are produced by range(3)?', '1, 2, 3', '0, 1, 2', '0, 1, 2, 3', '3 only', 'b', 'range(3) starts at zero and stops before three.', 2
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_control AND question_text = 'What values are produced by range(3)?');
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_control, 'Which keyword skips to the next loop iteration?', 'break', 'pass', 'continue', 'skip', 'c', 'continue skips the remaining body of the current iteration.', 3
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_control AND question_text = 'Which keyword skips to the next loop iteration?');

INSERT INTO quizzes (course_id, title, description, difficulty, created_by)
SELECT 1, 'Python Functions and Collections Quiz', 'Review lists, dictionaries, function arguments, and return values.', 'medium', 1
WHERE NOT EXISTS (SELECT 1 FROM quizzes WHERE course_id = 1 AND title = 'Python Functions and Collections Quiz');

SET @quiz_functions = (SELECT id FROM quizzes WHERE course_id = 1 AND title = 'Python Functions and Collections Quiz' LIMIT 1);
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_functions, 'Which collection stores key-value pairs?', 'list', 'tuple', 'dictionary', 'set', 'c', 'A dictionary maps unique keys to values.', 1
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_functions AND question_text = 'Which collection stores key-value pairs?');
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_functions, 'Which keyword sends a value back from a function?', 'yield', 'return', 'send', 'output', 'b', 'return ends a function and provides its result to the caller.', 2
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_functions AND question_text = 'Which keyword sends a value back from a function?');
INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, order_no)
SELECT @quiz_functions, 'Which list method adds one item to the end of a list?', 'push()', 'insert_end()', 'append()', 'add()', 'c', 'append() adds a single item at the end of a list.', 3
WHERE NOT EXISTS (SELECT 1 FROM quiz_questions WHERE quiz_id = @quiz_functions AND question_text = 'Which list method adds one item to the end of a list?');

INSERT INTO coding_problems (title, statement, difficulty, starter_code, input_format, output_format, constraints, sample_input, sample_output, created_by)
SELECT 'Sum of Two Numbers', 'Read two integers and print their sum.', 'easy', 'a, b = map(int, input().split())\n# Write your solution here', 'One line containing two space-separated integers.', 'Print one integer: the sum of the two values.', 'The values are between -10^9 and 10^9.', '7 5', '12', 1
WHERE NOT EXISTS (SELECT 1 FROM coding_problems WHERE title = 'Sum of Two Numbers');
SET @problem_sum = (SELECT id FROM coding_problems WHERE title = 'Sum of Two Numbers' LIMIT 1);
INSERT INTO coding_problem_test_cases (problem_id, input_data, expected_output, is_sample)
SELECT @problem_sum, '7 5', '12', 1 WHERE NOT EXISTS (SELECT 1 FROM coding_problem_test_cases WHERE problem_id = @problem_sum AND input_data = '7 5');
INSERT INTO coding_problem_test_cases (problem_id, input_data, expected_output)
SELECT @problem_sum, '-10 3', '-7' WHERE NOT EXISTS (SELECT 1 FROM coding_problem_test_cases WHERE problem_id = @problem_sum AND input_data = '-10 3');

INSERT INTO coding_problems (title, statement, difficulty, starter_code, input_format, output_format, constraints, sample_input, sample_output, created_by)
SELECT 'Count Vowels', 'Read a line of text and count the vowels a, e, i, o, and u. Treat uppercase and lowercase letters equally.', 'easy', 'text = input()\n# Write your solution here', 'One line containing a string.', 'Print one integer: the number of vowels.', 'The string contains at most 1000 characters.', 'Hello Python', '3', 1
WHERE NOT EXISTS (SELECT 1 FROM coding_problems WHERE title = 'Count Vowels');
SET @problem_vowels = (SELECT id FROM coding_problems WHERE title = 'Count Vowels' LIMIT 1);
INSERT INTO coding_problem_test_cases (problem_id, input_data, expected_output, is_sample)
SELECT @problem_vowels, 'Hello Python', '3', 1 WHERE NOT EXISTS (SELECT 1 FROM coding_problem_test_cases WHERE problem_id = @problem_vowels AND input_data = 'Hello Python');
INSERT INTO coding_problem_test_cases (problem_id, input_data, expected_output)
SELECT @problem_vowels, 'AVANTHI', '3' WHERE NOT EXISTS (SELECT 1 FROM coding_problem_test_cases WHERE problem_id = @problem_vowels AND input_data = 'AVANTHI');

INSERT INTO coding_problems (title, statement, difficulty, starter_code, input_format, output_format, constraints, sample_input, sample_output, created_by)
SELECT 'Find the Largest Number', 'Read three integers and print the largest value without sorting the input.', 'medium', 'numbers = list(map(int, input().split()))\n# Write your solution here', 'One line containing three space-separated integers.', 'Print the largest integer.', 'The input contains exactly three integers.', '12 7 19', '19', 1
WHERE NOT EXISTS (SELECT 1 FROM coding_problems WHERE title = 'Find the Largest Number');
SET @problem_largest = (SELECT id FROM coding_problems WHERE title = 'Find the Largest Number' LIMIT 1);
INSERT INTO coding_problem_test_cases (problem_id, input_data, expected_output, is_sample)
SELECT @problem_largest, '12 7 19', '19', 1 WHERE NOT EXISTS (SELECT 1 FROM coding_problem_test_cases WHERE problem_id = @problem_largest AND input_data = '12 7 19');
INSERT INTO coding_problem_test_cases (problem_id, input_data, expected_output)
SELECT @problem_largest, '-4 -9 -2', '-2' WHERE NOT EXISTS (SELECT 1 FROM coding_problem_test_cases WHERE problem_id = @problem_largest AND input_data = '-4 -9 -2');

INSERT INTO assignments (course_id, faculty_id, title, description, due_date)
SELECT 1, 2, 'Python Basics Practice', 'Create a Python program that stores a student name, age, and course name in variables, then prints a clear summary. Include comments explaining each variable and submit your .py file or a PDF of your solution.', DATE_ADD(CURDATE(), INTERVAL 7 DAY)
WHERE NOT EXISTS (SELECT 1 FROM assignments WHERE course_id = 1 AND title = 'Python Basics Practice');

INSERT INTO assignments (course_id, faculty_id, title, description, due_date)
SELECT 1, 2, 'Build a Grade Calculator', 'Write a Python program that reads marks for three subjects, calculates the total and average, and prints a grade using if/elif/else conditions. Handle the input clearly and include at least three test examples in your submission.', DATE_ADD(CURDATE(), INTERVAL 14 DAY)
WHERE NOT EXISTS (SELECT 1 FROM assignments WHERE course_id = 1 AND title = 'Build a Grade Calculator');

INSERT INTO assignments (course_id, faculty_id, title, description, due_date)
SELECT 1, 2, 'Python Contact Book Project', 'Build a small menu-driven contact book using a Python dictionary. Support adding a contact, searching by name, listing contacts, and exiting the program. Submit your source code and a short document with sample runs.', DATE_ADD(CURDATE(), INTERVAL 21 DAY)
WHERE NOT EXISTS (SELECT 1 FROM assignments WHERE course_id = 1 AND title = 'Python Contact Book Project');

INSERT INTO tutorials (module, title, content, video_url, resource_link, created_by)
SELECT 'PythonVerse', 'Python Variables and Data Types', 'Python variables are created when a value is assigned, so you do not need to declare a type separately. Common types include int for whole numbers, float for decimal values, str for text, bool for True or False values, and collections such as list, tuple, set, and dict. Use type(value) to inspect a value while learning. Choose clear variable names and keep one idea in each variable.', NULL, NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM tutorials WHERE module = 'PythonVerse' AND title = 'Python Variables and Data Types');

INSERT INTO tutorials (module, title, content, video_url, resource_link, created_by)
SELECT 'PythonVerse', 'Python Conditions and Loops', 'Use if, elif, and else when a program must choose between paths. Use a for loop to process each item in a sequence or a range of numbers. Use a while loop when repetition should continue until a condition changes. The break statement stops a loop, while continue skips the rest of the current iteration. Keep conditions simple and use meaningful names to make control flow easy to read.', NULL, NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM tutorials WHERE module = 'PythonVerse' AND title = 'Python Conditions and Loops');

INSERT INTO tutorials (module, title, content, video_url, resource_link, created_by)
SELECT 'PythonVerse', 'Writing Reusable Python Functions', 'A function groups a reusable piece of logic. Define one with def, give it a descriptive name, and accept inputs through parameters. Use return to send a result back to the caller. A good function usually has one clear responsibility. Break large tasks into small functions, validate inputs at the boundary, and avoid changing global variables inside a function.', NULL, NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM tutorials WHERE module = 'PythonVerse' AND title = 'Writing Reusable Python Functions');
