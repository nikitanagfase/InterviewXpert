-- ============================================================
--  InterviewXpert – Smart Interview Analysis Platform
--  Database Setup Script
--  Run this in phpMyAdmin > SQL tab
-- ============================================================

CREATE DATABASE IF NOT EXISTS interviewxpert CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE interviewxpert;

-- -------------------------
-- Table: users
-- -------------------------
CREATE TABLE IF NOT EXISTS users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------
-- Table: questions
-- -------------------------
CREATE TABLE IF NOT EXISTS questions (
    question_id   INT AUTO_INCREMENT PRIMARY KEY,
    category      ENUM('Technical','HR','Aptitude') NOT NULL,
    question_text TEXT          NOT NULL,
    option_a      VARCHAR(300)  NOT NULL,
    option_b      VARCHAR(300)  NOT NULL,
    option_c      VARCHAR(300)  NOT NULL,
    option_d      VARCHAR(300)  NOT NULL,
    correct_ans   ENUM('A','B','C','D') NOT NULL,
    difficulty    ENUM('Easy','Medium','Hard') DEFAULT 'Medium',
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------
-- Table: results
-- -------------------------
CREATE TABLE IF NOT EXISTS results (
    result_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT           NOT NULL,
    category        VARCHAR(50)   NOT NULL,
    total_questions INT           NOT NULL,
    correct_answers INT           NOT NULL,
    score_percent   DECIMAL(5,2)  NOT NULL,
    feedback        TEXT,
    taken_at        DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- Table: user_progress
-- -------------------------
CREATE TABLE IF NOT EXISTS user_progress (
    progress_id  INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT  NOT NULL,
    category     VARCHAR(50),
    questions_attempted INT DEFAULT 0,
    best_score   DECIMAL(5,2) DEFAULT 0,
    last_attempt DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
--  SAMPLE QUESTIONS – Technical (20 questions)
-- ============================================================
INSERT INTO questions (category, question_text, option_a, option_b, option_c, option_d, correct_ans, difficulty) VALUES

('Technical', 'What does HTML stand for?',
 'HyperText Markup Language', 'HighText Machine Language', 'HyperText and links Markup Language', 'None of the above',
 'A', 'Easy'),

('Technical', 'Which tag is used to create a hyperlink in HTML?',
 '<link>', '<a>', '<href>', '<url>',
 'B', 'Easy'),

('Technical', 'Which of the following is NOT a JavaScript data type?',
 'String', 'Boolean', 'Float', 'Undefined',
 'C', 'Easy'),

('Technical', 'What does CSS stand for?',
 'Colorful Style Sheets', 'Computer Style Sheets', 'Cascading Style Sheets', 'Creative Style Sheets',
 'C', 'Easy'),

('Technical', 'Which SQL clause is used to filter records?',
 'ORDER BY', 'WHERE', 'GROUP BY', 'HAVING',
 'B', 'Easy'),

('Technical', 'What is the correct way to declare a variable in PHP?',
 'var name;', 'dim name;', '$name;', 'variable name;',
 'C', 'Easy'),

('Technical', 'Which HTTP method is used to send form data to the server?',
 'GET', 'POST', 'PUT', 'DELETE',
 'B', 'Easy'),

('Technical', 'What does OOP stand for?',
 'Object Oriented Programming', 'Ordered Object Processing', 'Object Operational Processing', 'Oriented Object Programming',
 'A', 'Easy'),

('Technical', 'Which of the following is a primary key property?',
 'Can contain NULL values', 'Must be unique for each record', 'Can be duplicated', 'Is optional in a table',
 'B', 'Medium'),

('Technical', 'What is the purpose of the JOIN clause in SQL?',
 'To combine rows from two or more tables based on a related column', 'To delete rows from a table', 'To insert multiple rows', 'To update all records',
 'A', 'Medium'),

('Technical', 'Which concept in OOP allows a class to inherit properties from another class?',
 'Encapsulation', 'Polymorphism', 'Inheritance', 'Abstraction',
 'C', 'Medium'),

('Technical', 'What does the PHP function mysqli_connect() do?',
 'Closes a database connection', 'Opens a connection to a MySQL server', 'Executes a SQL query', 'Fetches a row from the database',
 'B', 'Medium'),

('Technical', 'Which CSS property is used to change the font size?',
 'text-style', 'font-size', 'text-size', 'font-style',
 'B', 'Easy'),

('Technical', 'What is a foreign key in a relational database?',
 'A key used to uniquely identify each record in its own table', 'A field that links two tables together', 'A key that encrypts data', 'A key used for sorting records',
 'B', 'Medium'),

('Technical', 'In JavaScript, which method is used to parse a JSON string?',
 'JSON.stringify()', 'JSON.parse()', 'JSON.convert()', 'JSON.read()',
 'B', 'Medium'),

('Technical', 'Which sorting algorithm has the best average-case time complexity?',
 'Bubble Sort', 'Selection Sort', 'Quick Sort', 'Insertion Sort',
 'C', 'Hard'),

('Technical', 'What is the difference between GET and POST methods?',
 'GET sends data in URL; POST sends in request body', 'POST sends data in URL; GET sends in request body', 'Both send data in URL', 'Both send data in request body',
 'A', 'Medium'),

('Technical', 'Which data structure uses LIFO (Last In First Out) principle?',
 'Queue', 'Stack', 'Array', 'Linked List',
 'B', 'Easy'),

('Technical', 'What is the use of the PHP session_start() function?',
 'Closes a user session', 'Starts or resumes a session', 'Deletes session data', 'Refreshes the page',
 'B', 'Medium'),

('Technical', 'Which of the following is used for responsive web design?',
 'Bootstrap', 'jQuery', 'Node.js', 'Angular',
 'A', 'Easy');

-- ============================================================
--  SAMPLE QUESTIONS – HR (20 questions)
-- ============================================================
INSERT INTO questions (category, question_text, option_a, option_b, option_c, option_d, correct_ans, difficulty) VALUES

('HR', 'What does HR stand for in a company?',
 'Human Relations', 'Human Resources', 'High Revenue', 'Human Recruitment',
 'B', 'Easy'),

('HR', 'Which of the following best describes a strength you should mention in an interview?',
 'A weakness framed positively', 'A skill directly relevant to the job', 'Personal hobbies only', 'Traits unrelated to work',
 'B', 'Easy'),

('HR', 'What is the best response to "Tell me about yourself" in an interview?',
 'Talk about your childhood and family', 'Give a brief professional summary relevant to the role', 'List every job you have ever had', 'Discuss your salary expectations',
 'B', 'Easy'),

('HR', 'Why is body language important in an interview?',
 'It shows your salary expectations', 'It communicates confidence, attitude, and professionalism', 'It replaces verbal communication', 'It is not important at all',
 'B', 'Easy'),

('HR', 'What is the appropriate attire for a formal job interview?',
 'Casual wear like jeans and t-shirt', 'Professional business attire', 'Sportswear', 'Beachwear',
 'B', 'Easy'),

('HR', 'How should you handle a question you do not know the answer to in an interview?',
 'Make up an answer confidently', 'Leave the room immediately', 'Honestly admit you do not know but express willingness to learn', 'Blame your previous employer',
 'C', 'Medium'),

('HR', 'What does "work-life balance" mean?',
 'Spending all time at work', 'Maintaining equilibrium between professional responsibilities and personal life', 'Avoiding personal life entirely', 'Only working part-time',
 'B', 'Easy'),

('HR', 'What is a common question asked in behavioral interviews?',
 'What is your favorite color?', 'Tell me about a time when you handled a difficult situation at work', 'What is your age?', 'Where do you live?',
 'B', 'Medium'),

('HR', 'What does CTC stand for in salary discussions?',
 'Cost To Company', 'Cash To Candidate', 'Compensation Tax Credit', 'Corporate Tax Calculation',
 'A', 'Medium'),

('HR', 'What is the STAR method used for in interviews?',
 'Situation, Task, Action, Result – a structured way to answer behavioral questions', 'Start, Think, Act, Respond', 'Study, Test, Analyze, Report', 'Strategy, Timeline, Approach, Reward',
 'A', 'Medium'),

('HR', 'Which of the following is a sign of a good team player?',
 'Takes all credit for team success', 'Communicates openly, supports teammates, and shares credit', 'Works alone and avoids collaboration', 'Criticizes colleagues frequently',
 'B', 'Easy'),

('HR', 'What is the best way to answer "What is your greatest weakness?"',
 'Say you have no weaknesses', 'Mention a genuine weakness and explain how you are working to improve it', 'List many serious flaws', 'Refuse to answer',
 'B', 'Medium'),

('HR', 'Why do employers ask "Where do you see yourself in five years?"',
 'To plan their company timeline', 'To assess your ambition, goal-setting, and alignment with the company', 'To check your age', 'To determine your hobbies',
 'B', 'Medium'),

('HR', 'What is the importance of researching a company before an interview?',
 'To impress the interviewer with knowledge and show genuine interest in the role', 'It is not important', 'To negotiate a higher salary only', 'To criticize their competitors',
 'A', 'Easy'),

('HR', 'What does "notice period" mean in employment?',
 'The time an employee must work after resigning before leaving the company', 'A warning letter from HR', 'A public holiday notice', 'A notice for salary increment',
 'A', 'Medium'),

('HR', 'How should you end a job interview?',
 'Leave without saying anything', 'Thank the interviewer and ask about next steps in the hiring process', 'Demand immediate feedback', 'Ask about the salary first',
 'B', 'Easy'),

('HR', 'What is professional ethics?',
 'Personal opinions about work', 'A set of moral principles and standards that guide behavior in the workplace', 'Rules only for managers', 'Guidelines for social media use',
 'B', 'Medium'),

('HR', 'What is the importance of punctuality in the workplace?',
 'It shows disrespect for others\' time', 'It demonstrates professionalism, reliability, and respect for others\' time', 'It is unimportant in modern workplaces', 'Only relevant for entry-level positions',
 'B', 'Easy'),

('HR', 'What should you do if you get a job offer but are waiting for another offer?',
 'Immediately reject the first offer', 'Politely ask for a reasonable extension of time to decide', 'Accept both offers simultaneously', 'Stop the recruitment process',
 'B', 'Medium'),

('HR', 'What is constructive feedback?',
 'Negative criticism meant to demotivate', 'Specific, helpful suggestions aimed at improving performance', 'Praise with no practical advice', 'Feedback given only in writing',
 'B', 'Medium');

-- ============================================================
--  SAMPLE QUESTIONS – Aptitude (20 questions)
-- ============================================================
INSERT INTO questions (category, question_text, option_a, option_b, option_c, option_d, correct_ans, difficulty) VALUES

('Aptitude', 'If a train travels 60 km in 1 hour, how far will it travel in 3.5 hours?',
 '180 km', '200 km', '210 km', '220 km',
 'C', 'Easy'),

('Aptitude', 'What is 15% of 200?',
 '25', '30', '35', '40',
 'B', 'Easy'),

('Aptitude', 'A shopkeeper buys an item for ₹400 and sells it for ₹500. What is the profit percentage?',
 '20%', '25%', '15%', '10%',
 'B', 'Easy'),

('Aptitude', 'If 5 workers complete a job in 12 days, how many days will 10 workers take to complete the same job?',
 '12 days', '8 days', '6 days', '4 days',
 'C', 'Medium'),

('Aptitude', 'What is the next number in the series: 2, 6, 12, 20, 30, ?',
 '40', '42', '44', '46',
 'B', 'Medium'),

('Aptitude', 'A tap fills a tank in 4 hours. Another tap empties it in 8 hours. If both are open, how long to fill the tank?',
 '4 hours', '6 hours', '8 hours', '12 hours',
 'C', 'Medium'),

('Aptitude', 'If the ratio of boys to girls in a class is 3:2 and there are 30 students, how many girls are there?',
 '12', '18', '15', '10',
 'A', 'Easy'),

('Aptitude', 'What is the simple interest on ₹2000 at 5% per annum for 3 years?',
 '₹200', '₹250', '₹300', '₹350',
 'C', 'Easy'),

('Aptitude', 'Find the odd one out: 3, 5, 7, 9, 11',
 '3', '5', '9', '11',
 'C', 'Easy'),

('Aptitude', 'A car covers 150 km in 3 hours. What is its speed in km/h?',
 '45 km/h', '50 km/h', '55 km/h', '60 km/h',
 'B', 'Easy'),

('Aptitude', 'What is 25% of 480?',
 '100', '110', '120', '130',
 'C', 'Easy'),

('Aptitude', 'If APPLE is coded as 1-16-16-12-5, what is the code for BALL?',
 '2-1-12-12', '2-2-12-12', '3-1-12-12', '2-1-11-12',
 'A', 'Medium'),

('Aptitude', 'Two numbers are in ratio 4:5. If their sum is 180, find the larger number.',
 '80', '90', '100', '110',
 'C', 'Medium'),

('Aptitude', 'Which number is divisible by both 4 and 6?',
 '10', '14', '24', '22',
 'C', 'Easy'),

('Aptitude', 'A clock shows 3:00. What is the angle between the hour and minute hands?',
 '60°', '75°', '90°', '120°',
 'C', 'Easy'),

('Aptitude', 'In a sequence 1, 4, 9, 16, 25, what is the next number?',
 '30', '32', '36', '40',
 'C', 'Easy'),

('Aptitude', 'A person walks 10 km North, then 10 km East. How far is he from the starting point?',
 '10√2 km', '15 km', '20 km', '5√2 km',
 'A', 'Medium'),

('Aptitude', 'The average of 5 numbers is 20. If one number is removed, the average becomes 18. What is the removed number?',
 '26', '28', '30', '32',
 'B', 'Medium'),

('Aptitude', 'What comes next: A, C, E, G, ?',
 'H', 'I', 'J', 'K',
 'B', 'Easy'),

('Aptitude', 'Pipe A fills a tank in 6 hours and Pipe B fills it in 4 hours. Together, how long will they take?',
 '2.4 hours', '3 hours', '3.5 hours', '4 hours',
 'A', 'Medium');

-- ============================================================
--  Default Admin User  (password: admin123)
-- ============================================================
INSERT INTO users (full_name, email, password) VALUES
('Admin User', 'admin@interviewxpert.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Note: Default password hash above is for 'password'. 
-- Change this after setup.

