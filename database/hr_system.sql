-- HR Management System database
-- Import this in phpMyAdmin (Import tab) or run:  mysql -u root < database/hr_system.sql

CREATE DATABASE IF NOT EXISTS hr_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE hr_system;

CREATE TABLE departments (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name    VARCHAR(100) NOT NULL,
    last_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    username      VARCHAR(50)  NOT NULL,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('employee', 'hr_manager') NOT NULL DEFAULT 'employee',
    position      VARCHAR(100) NOT NULL,
    department_id INT UNSIGNED NULL,
    profile_image VARCHAR(255) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_username (username),
    CONSTRAINT fk_users_department FOREIGN KEY (department_id) REFERENCES departments (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE attendance (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    date    DATE NOT NULL,
    status  VARCHAR(20) NOT NULL DEFAULT 'Present',
    PRIMARY KEY (id),
    UNIQUE KEY uq_attendance_user_date (user_id, date),
    CONSTRAINT fk_attendance_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE salaries (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    salary  DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_salaries_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample data
INSERT INTO departments (name) VALUES ('Human Resources'), ('Engineering'), ('Sales');

-- Demo HR manager. Username: admin   Password: password123  (change it after first login)
INSERT INTO users (first_name, last_name, email, username, password, role, position, department_id)
VALUES ('Demo', 'Manager', 'admin@hr.test', 'admin',
        '$2y$10$xUbW6/aFawztKoQQO.WP9ep/f2m00OprfXJL2Gltn8fL8TZurB1FG',
        'hr_manager', 'HR Manager', 1);
