-- Create database
CREATE DATABASE IF NOT EXISTS `student result management system`;

-- Use the database
USE `student result management system`;

-- Create admin table
CREATE TABLE IF NOT EXISTS `admin_login` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `emailid` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL
);

-- Insert default admin user
INSERT INTO `admin_login` (`emailid`, `password`) VALUES ('admin@gmail.com', '1234');

-- Create student results table
CREATE TABLE IF NOT EXISTS `student_results` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `emailid` VARCHAR(255) NOT NULL,
    `section` VARCHAR(10) NOT NULL,
    `rollno` VARCHAR(20) NOT NULL,
    `regno` VARCHAR(20) NOT NULL,
    `math_2` INT NOT NULL,
    `dsa` INT NOT NULL,
    `be` INT NOT NULL,
    `chemistry` INT NOT NULL,
    `cetc` INT NOT NULL,
    `subtotal` INT NOT NULL,
    `status` VARCHAR(50) NOT NULL,
    `image_path` VARCHAR(255)
);
