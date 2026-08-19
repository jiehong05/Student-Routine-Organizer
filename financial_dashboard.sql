CREATE DATABASE IF NOT EXISTS financial_dashboard
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE financial_dashboard;

DROP TABLE IF EXISTS transactions;

CREATE TABLE transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaction_date DATE NOT NULL,
    description VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    account_name VARCHAR(80) NOT NULL,
    type ENUM('income','expense') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data. The relative dates make the dashboard useful whenever you import it.
INSERT INTO transactions (transaction_date, description, category, account_name, type, amount) VALUES
(DATE_FORMAT(CURDATE(), '%Y-%m-02'), 'Monthly Salary', 'Salary', 'Main Bank', 'income', 5100.00),
(DATE_FORMAT(CURDATE(), '%Y-%m-03'), 'Freelance Project', 'Freelance', 'Main Bank', 'income', 850.00),
(DATE_FORMAT(CURDATE(), '%Y-%m-04'), 'Apartment Rent', 'Housing', 'Main Bank', 'expense', 1200.00),
(DATE_FORMAT(CURDATE(), '%Y-%m-05'), 'Groceries', 'Groceries', 'Debit Card', 'expense', 420.50),
(DATE_FORMAT(CURDATE(), '%Y-%m-08'), 'Fuel', 'Transportation', 'Credit Card', 'expense', 210.00),
(DATE_FORMAT(CURDATE(), '%Y-%m-10'), 'Movie Night', 'Entertainment', 'Credit Card', 'expense', 95.00),
(DATE_FORMAT(CURDATE(), '%Y-%m-12'), 'Online Shopping', 'Shopping', 'Credit Card', 'expense', 310.00),
(DATE_FORMAT(CURDATE(), '%Y-%m-14'), 'Electric & Water', 'Utilities', 'Main Bank', 'expense', 255.00),
(DATE_FORMAT(CURDATE(), '%Y-%m-17'), 'Restaurant', 'Dining', 'Debit Card', 'expense', 165.00),

(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-02'), 'Monthly Salary', 'Salary', 'Main Bank', 'income', 5000.00),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-04'), 'Apartment Rent', 'Housing', 'Main Bank', 'expense', 1200.00),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-08'), 'Groceries', 'Groceries', 'Debit Card', 'expense', 560.00),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-14'), 'Transport', 'Transportation', 'Credit Card', 'expense', 260.00),

(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-03'), 'Monthly Salary', 'Salary', 'Main Bank', 'income', 4900.00),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 2 MONTH), '%Y-%m-09'), 'Living Expenses', 'Other', 'Debit Card', 'expense', 2500.00),

(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-03'), 'Monthly Salary', 'Salary', 'Main Bank', 'income', 5200.00),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 3 MONTH), '%Y-%m-09'), 'Living Expenses', 'Other', 'Debit Card', 'expense', 2800.00),

(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-03'), 'Monthly Salary', 'Salary', 'Main Bank', 'income', 4600.00),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 4 MONTH), '%Y-%m-09'), 'Living Expenses', 'Other', 'Debit Card', 'expense', 2300.00),

(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-03'), 'Monthly Salary', 'Salary', 'Main Bank', 'income', 4100.00),
(DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-09'), 'Living Expenses', 'Other', 'Debit Card', 'expense', 1800.00);
