-- Shared Student Routine Organizer database schema.

CREATE DATABASE IF NOT EXISTS exercise_tracker_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE exercise_tracker_db;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(15) NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    date_of_birth DATE NOT NULL,
    height DECIMAL(5, 2) NOT NULL,
    weight DECIMAL(5, 2) NOT NULL,
    target_weight DECIMAL(5, 2) NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS exercises (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    exercise_type ENUM(
        'Running',
        'Walking',
        'Cycling',
        'Swimming',
        'Gym',
        'Yoga',
        'Other',
        'Hiking',
        'Badminton',
        'Football',
        'Basketball'
    ) NOT NULL,
    exercise_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    duration DECIMAL(5, 2) NOT NULL,
    distance DECIMAL(8, 2) NULL,
    calories INT UNSIGNED NOT NULL,
    is_shared BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_exercises_user_id (user_id),
    CONSTRAINT fk_exercises_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS shared_records (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    exercise_id INT UNSIGNED NOT NULL,
    owner_id INT UNSIGNED NOT NULL,
    shared_with INT UNSIGNED NOT NULL,
    permission ENUM('view') NOT NULL DEFAULT 'view',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_shared_records_exercise_id (exercise_id),
    KEY idx_shared_records_owner_id (owner_id),
    KEY idx_shared_records_shared_with (shared_with),
    CONSTRAINT fk_shared_records_exercise
        FOREIGN KEY (exercise_id) REFERENCES exercises (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_shared_records_owner
        FOREIGN KEY (owner_id) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_shared_records_shared_with
        FOREIGN KEY (shared_with) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS diary_entries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    mood ENUM('Happy', 'Calm', 'Neutral', 'Sad', 'Stressed')
        NOT NULL DEFAULT 'Neutral',
    entry_date DATE NOT NULL,
    attachment VARCHAR(255) NULL,
    is_private TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_diary_user_date (user_id, entry_date),
    KEY idx_diary_user_mood_date (user_id, mood, entry_date),
    CONSTRAINT fk_diary_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS error_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    error_code VARCHAR(50) NOT NULL,
    error_message TEXT NOT NULL,
    error_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_error_logs_time (error_time)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transactions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    transaction_date DATE NOT NULL,
    description VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    account_name VARCHAR(80) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    amount DECIMAL(12, 2) UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_transactions_user_date (user_id, transaction_date),
    CONSTRAINT fk_transactions_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS habits (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    habit_name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    target_value DECIMAL(10, 2) UNSIGNED NOT NULL,
    unit VARCHAR(50) NOT NULL,
    frequency ENUM('daily', 'weekdays', 'weekends', 'specific_days') NOT NULL,
    selected_days VARCHAR(27) NOT NULL DEFAULT '',
    reminder_time TIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_habits_user_created (user_id, created_at),
    CONSTRAINT fk_habits_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS habit_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    habit_id INT UNSIGNED NOT NULL,
    log_date DATE NOT NULL,
    status ENUM('In Progress', 'Completed', 'Failed')
        NOT NULL DEFAULT 'In Progress',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_habit_logs_habit_date (habit_id, log_date),
    KEY idx_habit_logs_date_status (log_date, status),
    CONSTRAINT fk_habit_logs_habit
        FOREIGN KEY (habit_id) REFERENCES habits (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;
