CREATE TABLE IF NOT EXISTS courses (
    course_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    course_link VARCHAR(500) NULL,
    level VARCHAR(20) NOT NULL,
    length_weeks INT UNSIGNED NOT NULL,
    image VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO courses (title, description, course_link, level, length_weeks, image) VALUES
('HTML Basics', 'Learn the structure of web pages using HTML elements and tags.', '', 'Beginner', 3, ''),
('CSS Styling', 'Learn how to style websites with colours, layouts and responsive design.', '', 'Beginner', 4, ''),
('JavaScript Essentials', 'Understand JavaScript fundamentals and add interactivity to websites.', '', 'Intermediate', 6, ''),
('Python Programming', 'Start programming with Python and learn its core concepts.', '', 'Intermediate', 1, '');
