-- Blog Application Database Setup
-- Simple session-based authentication with user_id

-- Create database
CREATE DATABASE IF NOT EXISTS blog_app;
USE blog_app;

-- Drop existing tables if they exist (for clean setup)
DROP TABLE IF EXISTS blogs;
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create blogs table
CREATE TABLE blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_author_id (author_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample users with plain text passwords
INSERT INTO users (username, email, password) VALUES
('john_doe', 'john@example.com', 'password123'),
('jane_smith', 'jane@example.com', 'password123');

-- Insert sample blog posts with Markdown content
INSERT INTO blogs (title, content, author_id) VALUES
('Welcome to My Blog', '# Welcome!\n\nThis is my first blog post. I am excited to share my thoughts with you.\n\n## About This Blog\n\nHere I will write about technology, programming, and life in general.\n\nStay tuned for more posts!', 1),
('Getting Started with Markdown', '# Markdown Basics\n\nMarkdown is a lightweight markup language that you can use to add formatting elements to plaintext text documents.\n\n## Why Use Markdown?\n\n- **Easy to learn**: Simple syntax\n- **Portable**: Plain text files\n- **Platform independent**: Works everywhere\n\n### Code Example\n\n```javascript\nfunction hello() {\n  console.log("Hello, World!");\n}\n```\n\nHappy writing!', 1),
('My Programming Journey', '# My Programming Journey\n\nI started programming 5 years ago, and it has been an incredible adventure.\n\n## What I have Learned\n\n1. Never stop learning\n2. Practice makes perfect\n3. Community is important\n\nLooking forward to sharing more!', 2);

-- Display success message
SELECT 'Database setup completed successfully!' AS Message;
SELECT 'You can now register new users or login with sample accounts' AS Info;
SELECT 'Sample accounts: john@example.com or jane@example.com, password: password123' AS Credentials;
