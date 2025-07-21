CREATE DATABASE IF NOT EXISTS elearning_db;
USE elearning_db;

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    details TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    reviews TEXT
);

-- Insert sample courses
INSERT INTO courses (name, details, price, reviews) VALUES
('Web Development', 'Learn HTML, CSS, JS, and PHP in-depth.', 50.00, 'Excellent course with detailed insights.'),
('Data Science', 'Learn Python, Machine Learning, and Data Visualization.', 70.00, 'Informative with good hands-on exercises.'),
('Digital Marketing', 'Master SEO, social media, and marketing strategies.', 40.00, 'Very helpful for beginners.');
