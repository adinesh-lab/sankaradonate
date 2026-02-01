-- Multicare Community Welfare Management System Database
-- Sri Sankara Sevalayam, Karuvalur
-- Created: February 2026

-- Create Database
CREATE DATABASE IF NOT EXISTS sankaradonate;
USE sankaradonate;

-- ===================================
-- Users Table (for authentication)
-- ===================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'donor', 'visitor', 'member') NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(15),
    status ENUM('active', 'inactive', 'blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ===================================
-- Members Table (50 members)
-- ===================================
CREATE TABLE IF NOT EXISTS members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    age INT,
    category ENUM('child', 'elderly', 'disabled') NOT NULL,
    photo VARCHAR(255),
    health_condition TEXT,
    description TEXT,
    admission_date DATE,
    status ENUM('active', 'inactive', 'discharged') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ===================================
-- Donations Table
-- ===================================
CREATE TABLE IF NOT EXISTS donations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    donor_name VARCHAR(150),
    donor_email VARCHAR(100),
    donor_phone VARCHAR(15),
    amount DECIMAL(10, 2) NOT NULL,
    donation_date DATE NOT NULL,
    payment_method ENUM('cash', 'online', 'cheque') NOT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'completed',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===================================
-- Donation Usage Table
-- ===================================
CREATE TABLE IF NOT EXISTS donation_usage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    donation_id INT NOT NULL,
    category VARCHAR(100) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    usage_date DATE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donation_id) REFERENCES donations(id) ON DELETE CASCADE
);

-- ===================================
-- Visitors Table
-- ===================================
CREATE TABLE IF NOT EXISTS visitors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    contact VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    visit_date DATE NOT NULL,
    visit_time TIME NOT NULL,
    duration_hours INT NOT NULL,
    member_to_visit INT,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_to_visit) REFERENCES members(id) ON DELETE SET NULL
);

-- ===================================
-- Contact Messages Table
-- ===================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    reply_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================================
-- Sample Data - 50 Members
-- ===================================

-- Children (20 members)
INSERT INTO members (name, age, category, health_condition, description, admission_date, status) VALUES
('Arjun Kumar', 8, 'child', 'Healthy', 'Smart student, loves cricket', '2020-05-15', 'active'),
('Priya Sharma', 9, 'child', 'Healthy', 'Excellent in academics', '2020-06-20', 'active'),
('Rahul Singh', 7, 'child', 'Mild asthma', 'Energetic and playful', '2021-01-10', 'active'),
('Divya Patel', 10, 'child', 'Healthy', 'Creative and artistic', '2020-08-25', 'active'),
('Arun Kumar', 6, 'child', 'Healthy', 'Nursery student', '2022-02-14', 'active'),
('Sneha Reddy', 11, 'child', 'Healthy', 'Sports enthusiast', '2019-10-30', 'active'),
('Vikram Gupta', 9, 'child', 'Healthy', 'Science club member', '2021-03-18', 'active'),
('Anjali Verma', 8, 'child', 'Healthy', 'Music and dance lover', '2020-09-12', 'active'),
('Rohan Mishra', 7, 'child', 'Mild diabetes', 'Friendly and outgoing', '2021-07-22', 'active'),
('Pooja Singh', 10, 'child', 'Healthy', 'Good swimmer', '2020-11-05', 'active'),
('Sanjay Kumar', 6, 'child', 'Healthy', 'Kindergarten student', '2022-01-08', 'active'),
('Neha Joshi', 9, 'child', 'Healthy', 'Dance student', '2021-05-16', 'active'),
('Deepak Rao', 8, 'child', 'Healthy', 'Good reader', '2020-12-20', 'active'),
('Isha Nair', 11, 'child', 'Healthy', 'Debate champion', '2019-09-25', 'active'),
('Manoj Reddy', 7, 'child', 'Healthy', 'Playful and curious', '2021-08-14', 'active'),
('Anu Sharma', 10, 'child', 'Healthy', 'Mathematics expert', '2020-10-10', 'active'),
('Samir Khan', 6, 'child', 'Healthy', 'Early learner', '2022-03-05', 'active'),
('Ritu Verma', 9, 'child', 'Healthy', 'Art class participant', '2021-04-20', 'active'),
('Nikhil Gupta', 8, 'child', 'Healthy', 'Computer classes', '2021-02-28', 'active'),
('Swati Dutta', 10, 'child', 'Healthy', 'Sports class member', '2020-07-15', 'active'),

-- Elderly (20 members)
('Ramakrishnan S.', 78, 'elderly', 'Arthritis', 'Retired teacher, wisdom keeper', '2015-03-10', 'active'),
('Lakshmi Devi', 82, 'elderly', 'High blood pressure', 'Former homemaker, kind-hearted', '2014-06-22', 'active'),
('Subramaniam N.', 75, 'elderly', 'Diabetes', 'Retired engineer, gardening hobby', '2016-01-18', 'active'),
('Indrani Roy', 80, 'elderly', 'Healthy', 'Former principal, loves reading', '2015-08-30', 'active'),
('Raghunathan', 77, 'elderly', 'Joint pain', 'Retired factory worker', '2016-05-12', 'active'),
('Kamakshi Amma', 79, 'elderly', 'Healthy', 'Former nurse, caregiver spirit', '2015-10-25', 'active'),
('Vasanth Kumar', 76, 'elderly', 'Heart condition', 'Retired accountant', '2016-11-08', 'active'),
('Savitri Bai', 81, 'elderly', 'Healthy', 'Traditional craft maker', '2014-09-15', 'active'),
('Murugan Iyer', 74, 'elderly', 'Healthy', 'Spiritual person, good health', '2017-02-20', 'active'),
('Anusaya Devi', 78, 'elderly', 'Mild dementia', 'Needs constant care', '2015-12-05', 'active'),
('Srinivas Reddy', 76, 'elderly', 'Healthy', 'Retired civil servant', '2016-07-10', 'active'),
('Padma Amma', 75, 'elderly', 'Diabetes', 'Former teacher', '2017-01-16', 'active'),
('Venkata Rao', 79, 'elderly', 'Arthritis', 'Retired businessman', '2015-04-22', 'active'),
('Sarada Devi', 77, 'elderly', 'Healthy', 'Traditional music enthusiast', '2016-03-18', 'active'),
('Krishnan Nair', 81, 'elderly', 'Heart issues', 'Requires medical attention', '2014-11-09', 'active'),
('Meera Devi', 74, 'elderly', 'Healthy', 'Social welfare advocate', '2017-05-30', 'active'),
('Ashok Kumar', 80, 'elderly', 'Diabetes', 'Former principal', '2015-02-14', 'active'),
('Jayalakshmi', 76, 'elderly', 'Healthy', 'Art and culture expert', '2016-09-11', 'active'),
('Rajesh Kumar', 78, 'elderly', 'Arthritis, diabetes', 'Needs special care', '2015-07-25', 'active'),
('Gomathi Amma', 77, 'elderly', 'Healthy', 'Spiritual guide', '2016-06-19', 'active'),

-- Disabled People (10 members)
('Manikandan', 35, 'disabled', 'Wheelchair user, paraplegia', 'Skilled in handicrafts', '2018-01-20', 'active'),
('Ravi Kumar', 42, 'disabled', 'Hearing impaired', 'Excellent with computers', '2017-08-15', 'active'),
('Sakshi Verma', 28, 'disabled', 'Visually impaired', 'Great voice, loves music', '2019-03-22', 'active'),
('Aditya Singh', 38, 'disabled', 'Cerebral palsy', 'Can communicate verbally', '2018-06-10', 'active'),
('Meera Sharma', 32, 'disabled', 'Wheelchair user, polio', 'Good at tailoring', '2018-11-18', 'active'),
('Ramesh Patel', 45, 'disabled', 'Speech impairment', 'Excellent memory', '2016-12-05', 'active'),
('Priya Nair', 29, 'disabled', 'Deaf-blind', 'Requires 24/7 care', '2019-10-30', 'active'),
('Vikram Gupta', 40, 'disabled', 'Muscle dystrophy', 'Mentally sharp', '2017-04-12', 'active'),
('Sneha Dutta', 26, 'disabled', 'Multiple sclerosis', 'Good at painting', '2020-02-08', 'active'),
('Arjun Rao', 37, 'disabled', 'Partially sighted', 'Loves phone calls', '2018-09-25', 'active');

-- Sample Users (various roles)
INSERT INTO users (username, email, password, role, full_name, phone, status) VALUES
('admin', 'admin@sankaradonate.com', '$2y$10$Hxz2mK7pQx9vL8nW5jR3TeUq9xT5mK2pQx9vL8nW5jR3TeUq9xT5m', 'admin', 'Admin User', '9999999999', 'active'),
('staff1', 'staff1@sankaradonate.com', '$2y$10$K9qL2mN5oP8vR7sU4tV1WeXy8zA3bC4dE5fG6hI7jK8lM9nO0pP1q', 'staff', 'Staff Member 1', '8888888888', 'active'),
('staff2', 'staff2@sankaradonate.com', '$2y$10$S2tU3vW4xY5zA6bC7dE8fG9hI0jK1lM2nO3pQ4rS5tU6vW7xY8zA9b', 'staff', 'Staff Member 2', '8888888887', 'active'),
('donor1', 'donor1@gmail.com', '$2y$10$B3cD4eF5gH6iJ7kL8mN9oP0qR1sT2uV3wX4yZ5aB6cD7eF8gH9iJ0k', 'donor', 'Rajesh Donor', '7777777777', 'active'),
('donor2', 'donor2@gmail.com', '$2y$10$L5mN6oP7qR8sT9uV0wX1yZ2aC3bD4eF5gH6iJ7kL8mN9oP0qR1sT2u', 'donor', 'Priya Benefactor', '7777777776', 'active'),
('visitor1', 'visitor1@gmail.com', '$2y$10$V7wX8yZ9aB0cD1eF2gH3iJ4kL5mN6oP7qR8sT9uV0wX1yZ2aC3bD4e', 'visitor', 'Visitor One', '6666666666', 'active'),
('member1', 'member1@sankaradonate.com', '$2y$10$F9gH0iJ1kL2mN3oP4qR5sT6uV7wX8yZ9aB0cD1eF2gH3iJ4kL5mN6o', 'member', 'Arjun Kumar', '0000000001', 'active');

-- Sample Donations
INSERT INTO donations (user_id, donor_name, donor_email, donor_phone, amount, donation_date, payment_method, status, remarks) VALUES
(4, 'Rajesh Donor', 'donor1@gmail.com', '7777777777', 5000, '2026-01-15', 'online', 'completed', 'Monthly donation'),
(4, 'Rajesh Donor', 'donor1@gmail.com', '7777777777', 3000, '2025-12-25', 'cash', 'completed', 'Christmas donation'),
(5, 'Priya Benefactor', 'donor2@gmail.com', '7777777776', 2000, '2026-01-20', 'online', 'completed', 'Food supplies'),
(4, 'Rajesh Donor', 'donor1@gmail.com', '7777777777', 1500, '2025-11-10', 'online', 'completed', 'Medical supplies'),
(5, 'Priya Benefactor', 'donor2@gmail.com', '7777777776', 4000, '2026-01-01', 'cheque', 'completed', 'New Year donation');

-- Sample Donation Usage (Split donations)
INSERT INTO donation_usage (donation_id, category, amount, usage_date, description) VALUES
(1, 'Food', 2500, '2026-01-16', 'Rice, vegetables, and pulses for January'),
(1, 'Medicine', 1500, '2026-01-16', 'Essential medicines and medical supplies'),
(1, 'Maintenance', 1000, '2026-01-16', 'Building repairs and utilities'),
(2, 'Food', 1500, '2025-12-26', 'Christmas special meals'),
(2, 'Medicine', 800, '2025-12-26', 'Doctor fees'),
(2, 'Clothing', 700, '2025-12-26', 'Warm clothes for winter'),
(3, 'Food', 1200, '2026-01-21', 'Vegetables and dairy'),
(3, 'Medicine', 800, '2026-01-21', 'Vitamin supplements'),
(4, 'Medicine', 1500, '2025-11-11', 'Monthly medical checkup'),
(5, 'Food', 2000, '2026-01-02', 'Grains and provisions'),
(5, 'Medicine', 1500, '2026-01-02', 'Pharmaceuticals'),
(5, 'Maintenance', 500, '2026-01-02', 'Utilities payment');

-- Sample Visitor Requests
INSERT INTO visitors (name, contact, email, visit_date, visit_time, duration_hours, member_to_visit, status, remarks) VALUES
('Rohan Sharma', '9876543210', 'rohan@gmail.com', '2026-02-05', '10:00:00', 2, 1, 'approved', 'Family visit'),
('Neha Singh', '9876543211', 'neha@gmail.com', '2026-02-06', '14:30:00', 1, 15, 'pending', 'Wants to meet elderly member'),
('Amit Patel', '9876543212', 'amit@gmail.com', '2026-02-07', '11:00:00', 2, 5, 'approved', 'Friend visit'),
('Swati Verma', '9876543213', 'swati@gmail.com', '2026-02-08', '15:00:00', 1, 21, 'pending', 'Volunteer visit'),
('Karan Kumar', '9876543214', 'karan@gmail.com', '2026-02-10', '10:30:00', 3, 8, 'approved', 'Extended family time');

-- Sample Contact Messages
INSERT INTO contact_messages (name, email, phone, subject, message, status, reply_message) VALUES
('Ravi Kumar', 'ravi@gmail.com', '9123456789', 'General Inquiry', 'I want to know more about your organization and how I can help.', 'read', 'Thank you for reaching out. Please visit our website for more information.'),
('Anita Devi', 'anita@gmail.com', '9123456790', 'Donation Inquiry', 'I am interested in making a monthly donation.', 'new', NULL),
('Rajesh Singh', 'rajesh@gmail.com', '9123456791', 'Volunteer Opportunity', 'Can I volunteer for your organization?', 'read', 'We appreciate your interest. Please fill the volunteer form.'),
('Priya Sharma', 'priya@gmail.com', '9123456792', 'Visit Request', 'Can I visit the facility next week?', 'new', NULL);
