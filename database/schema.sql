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
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_diary_user_date (user_id, entry_date),
    KEY idx_diary_user_mood_date (user_id, mood, entry_date),
    CONSTRAINT fk_diary_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;
