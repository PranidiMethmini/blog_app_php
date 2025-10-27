-- Fix foreign key constraint to reference correct table name 'users'
-- Run this in phpMyAdmin SQL tab or MySQL command line

USE blog_app;

-- Step 1: Drop the incorrect foreign key constraint
ALTER TABLE blogs DROP FOREIGN KEY blogs_ibfk_1;

-- Step 2: Add the correct foreign key constraint that references 'users' table (plural)
ALTER TABLE blogs
ADD CONSTRAINT blogs_ibfk_1
FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE;

-- Verify the change
SELECT 'Foreign key constraint fixed successfully!' AS Status;
SELECT 'Now the blogs table correctly references users(id)' AS Info;

-- Show the table structure to confirm
SHOW CREATE TABLE blogs;
