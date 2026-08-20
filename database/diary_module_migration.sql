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
