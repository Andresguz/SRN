-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS todo_db;

-- Use the database
USE todo_db;

-- Create the tasks table if it doesn't exist
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert some sample data if the table is empty
INSERT IGNORE INTO tasks (title, completed) VALUES
    ('Buy groceries', FALSE),
    ('Finish the project', TRUE),
    ('Call mom', FALSE);
