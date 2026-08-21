-- Run this once when adding the Diary Journal to an existing Exercise database.
-- It preserves all existing users and Exercise records.

USE exercise_tracker_db;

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

ALTER TABLE diary_entries
    ADD COLUMN IF NOT EXISTS attachment VARCHAR(255) NULL AFTER entry_date,
    ADD COLUMN IF NOT EXISTS is_private TINYINT(1) NOT NULL DEFAULT 0 AFTER attachment,
    MODIFY COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    MODIFY COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP;

CREATE TABLE IF NOT EXISTS error_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    error_code VARCHAR(50) NOT NULL,
    error_message TEXT NOT NULL,
    error_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_error_logs_time (error_time)
) ENGINE=InnoDB;
