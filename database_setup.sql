-- Create database (run this in phpMyAdmin or MySQL command line)
CREATE DATABASE IF NOT EXISTS resume;

-- Use the database
USE resume;

-- Create the registrations table
CREATE TABLE IF NOT EXISTS registrations (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    email_address VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    file_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: Insert sample data for testing
INSERT INTO registrations (full_name, phone_number, email_address, address) VALUES
('John Doe', '1234567890', 'john@example.com', '123 Main St, City, State'),
('Jane Smith', '0987654321', 'jane@example.com', '456 Oak Ave, Town, State');