<?php

require_once __DIR__ . '/app/config/database.php';
$pdo = Database::connection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Money_Tracker.php');
    exit;
}

$date = $_POST['transaction_date'] ?? '';
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? '');
$account = trim($_POST['account_name'] ?? '');
$type = $_POST['type'] ?? '';
$amount = (float)($_POST['amount'] ?? 0);

if (
    empty($date) ||
    empty($description) ||
    empty($category) ||
    empty($account) ||
    !in_array($type, ['income', 'expense'], true) ||
    $amount <= 0
) {
    die('Invalid input. Please go back and check the form.');
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO transactions
        (
            transaction_date,
            description,
            category,
            account_name,
            type,
            amount
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $date,
        $description,
        $category,
        $account,
        $type,
        $amount
    ]);

    header('Location: Money_Tracker.php');
    exit;

} catch (PDOException $e) {
    die('Failed to add transaction: ' . $e->getMessage());
}