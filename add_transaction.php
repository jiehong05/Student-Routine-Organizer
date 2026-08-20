<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/config/database.php';

require_authentication();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('Money_Tracker.php');
}

if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
    set_flash('danger', 'The form session expired. Please refresh and try again.');
    redirect('Money_Tracker.php');
}

$currentUser = current_user();
$userId = (int) $currentUser['id'];
$date = (string) ($_POST['transaction_date'] ?? '');
$description = trim((string) ($_POST['description'] ?? ''));
$category = trim((string) ($_POST['category'] ?? ''));
$account = trim((string) ($_POST['account_name'] ?? ''));
$type = (string) ($_POST['type'] ?? '');
$amount = (float) ($_POST['amount'] ?? 0);
$parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
$validDate = $parsedDate !== false && $parsedDate->format('Y-m-d') === $date;

if (
    !$validDate
    || $description === ''
    || strlen($description) > 120
    || $category === ''
    || strlen($category) > 80
    || $account === ''
    || strlen($account) > 80
    || !in_array($type, ['income', 'expense'], true)
    || $amount <= 0
    || $amount > 9999999999.99
) {
    set_flash('danger', 'Please check the transaction details and try again.');
    redirect('Money_Tracker.php');
}

try {
    $statement = Database::connection()->prepare(
        'INSERT INTO transactions
            (user_id, transaction_date, description, category, account_name, type, amount)
         VALUES
            (:user_id, :transaction_date, :description, :category, :account_name, :type, :amount)'
    );
    $statement->execute([
        'user_id' => $userId,
        'transaction_date' => $date,
        'description' => $description,
        'category' => $category,
        'account_name' => $account,
        'type' => $type,
        'amount' => $amount,
    ]);
    set_flash('success', 'Transaction added successfully.');
} catch (Throwable $exception) {
    error_log('Add Money transaction failed: ' . $exception->getMessage());
    set_flash('danger', 'The transaction could not be added. Please try again later.');
}

redirect('Money_Tracker.php');
