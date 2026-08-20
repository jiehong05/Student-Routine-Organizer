-- Run this once when upgrading an existing exercise_dairy_money database.
-- It preserves existing tables and records, adds account ownership to Money,
-- and creates the integrated Habit Tracker tables.

USE exercise_tracker_db;

SET @transactions_exists = (
    SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'transactions'
);
SET @create_transactions_sql = IF(
    @transactions_exists = 0,
    'CREATE TABLE transactions (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id INT UNSIGNED NOT NULL,
        transaction_date DATE NOT NULL,
        description VARCHAR(120) NOT NULL,
        category VARCHAR(80) NOT NULL,
        account_name VARCHAR(80) NOT NULL,
        type ENUM(''income'', ''expense'') NOT NULL,
        amount DECIMAL(12, 2) UNSIGNED NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_transactions_user_date (user_id, transaction_date),
        CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users (id)
            ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB',
    'SELECT 1'
);
PREPARE create_transactions_statement FROM @create_transactions_sql;
EXECUTE create_transactions_statement;
DEALLOCATE PREPARE create_transactions_statement;

SET @money_has_user_id = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'transactions'
      AND COLUMN_NAME = 'user_id'
);
SET @add_money_user_sql = IF(
    @money_has_user_id = 0,
    'ALTER TABLE transactions ADD COLUMN user_id INT UNSIGNED NULL AFTER id',
    'SELECT 1'
);
PREPARE add_money_user_statement FROM @add_money_user_sql;
EXECUTE add_money_user_statement;
DEALLOCATE PREPARE add_money_user_statement;

-- Legacy Money records did not contain ownership information. During migration,
-- they are assigned to the earliest registered account so that no records are lost.
SET @first_user_id = (SELECT MIN(id) FROM users);
UPDATE transactions
SET user_id = @first_user_id
WHERE user_id IS NULL
  AND @first_user_id IS NOT NULL;

SET @money_index_exists = (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'transactions'
      AND INDEX_NAME = 'idx_transactions_user_date'
);
SET @add_money_index_sql = IF(
    @money_index_exists = 0,
    'ALTER TABLE transactions ADD INDEX idx_transactions_user_date (user_id, transaction_date)',
    'SELECT 1'
);
PREPARE add_money_index_statement FROM @add_money_index_sql;
EXECUTE add_money_index_statement;
DEALLOCATE PREPARE add_money_index_statement;

SET @money_fk_exists = (
    SELECT COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND CONSTRAINT_NAME = 'fk_transactions_user'
);
SET @add_money_fk_sql = IF(
    @money_fk_exists = 0,
    'ALTER TABLE transactions ADD CONSTRAINT fk_transactions_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE',
    'SELECT 1'
);
PREPARE add_money_fk_statement FROM @add_money_fk_sql;
EXECUTE add_money_fk_statement;
DEALLOCATE PREPARE add_money_fk_statement;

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
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_habits_user_created (user_id, created_at),
    CONSTRAINT fk_habits_user FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS habit_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    habit_id INT UNSIGNED NOT NULL,
    log_date DATE NOT NULL,
    status ENUM('In Progress', 'Completed', 'Failed') NOT NULL DEFAULT 'In Progress',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_habit_logs_habit_date (habit_id, log_date),
    KEY idx_habit_logs_date_status (log_date, status),
    CONSTRAINT fk_habit_logs_habit FOREIGN KEY (habit_id) REFERENCES habits (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
