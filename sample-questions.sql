-- Insert sample questions for PHP course (assuming course_id=1)
INSERT INTO questions (course_id, question, option1, option2, option3, option4, correct_option) VALUES
(1, 'What does PHP stand for?', 'Personal Home Page', 'PHP: Hypertext Preprocessor', 'Public HTML Processor', 'Private Home Page', 2),
(1, 'Which function is used to connect to a MySQL database in PHP?', 'mysql_connect()', 'mysqli_connect()', 'pdo_connect()', 'db_connect()', 2),
(1, 'What is the correct way to start a PHP block?', '<?php', '<php>', '<?', '<script>', 1),
(1, 'Which superglobal array contains form data submitted via POST method?', '$_GET', '$_POST', '$_REQUEST', '$_SESSION', 2),
(1, 'How do you comment a single line in PHP?', '// comment', '# comment', '/* comment */', '-- comment', 1);

-- Insert sample questions for JavaScript course (assuming course_id=2)
INSERT INTO questions (course_id, question, option1, option2, option3, option4, correct_option) VALUES
(2, 'What is JavaScript?', 'A programming language', 'A markup language', 'A styling language', 'A database', 1),
(2, 'Which keyword is used to declare a variable in JavaScript?', 'var', 'let', 'const', 'All of the above', 4),
(2, 'What does DOM stand for?', 'Document Object Model', 'Data Object Model', 'Dynamic Object Model', 'Display Object Model', 1),
(2, 'Which method is used to add an element to the end of an array?', 'push()', 'pop()', 'shift()', 'unshift()', 1),
(2, 'How do you write a comment in JavaScript?', '// comment', '/* comment */', '# comment', '-- comment', 1);

-- Insert sample questions for Python course (assuming course_id=3)
INSERT INTO questions (course_id, question, option1, option2, option3, option4, correct_option) VALUES
(3, 'What is Python?', 'A snake', 'A programming language', 'A database', 'An IDE', 2),
(3, 'Which keyword is used to define a function in Python?', 'def', 'function', 'fun', 'define', 1),
(3, 'How do you create a list in Python?', '[]', '{}', '()', '""', 1),
(3, 'What is the output of print(2**3)?', '6', '8', '9', 'Error', 2),
(3, 'Which module is used for regular expressions in Python?', 're', 'regex', 'regexp', 'pattern', 1);

-- Insert sample questions for Java course (assuming course_id=4)
INSERT INTO questions (course_id, question, option1, option2, option3, option4, correct_option) VALUES
(4, 'What is Java?', 'A coffee', 'A programming language', 'An island', 'A car', 2),
(4, 'Which keyword is used to define a class in Java?', 'class', 'Class', 'define', 'struct', 1),
(4, 'What is the main method signature in Java?', 'public static void main(String[] args)', 'public void main(String args)', 'static void main(String[] args)', 'void main(String args)', 1),
(4, 'Which data type is used to store text in Java?', 'int', 'String', 'char', 'boolean', 2),
(4, 'How do you print to console in Java?', 'System.out.println()', 'print()', 'console.log()', 'echo()', 1);
