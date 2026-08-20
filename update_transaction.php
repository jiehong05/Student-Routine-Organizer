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
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$date = (string) ($_POST['transaction_date'] ?? '');
$description = trim((string) ($_POST['description'] ?? ''));
$category = trim((string) ($_POST['category'] ?? ''));
$account = trim((string) ($_POST['account_name'] ?? ''));
$type = (string) ($_POST['type'] ?? '');
$amount = (float) ($_POST['amount'] ?? 0);
$parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
$validDate = $parsedDate !== false && $parsedDate->format('Y-m-d') === $date;

if (
    $id === false
    || $id === null
    || $id < 1
    || !$validDate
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
        'UPDATE transactions
         SET transaction_date = :transaction_date,
             description = :description,
             category = :category,
             account_name = :account_name,
             type = :type,
             amount = :amount
         WHERE id = :transaction_id
           AND user_id = :user_id'
    );
    $statement->execute([
        'transaction_date' => $date,
        'description' => $description,
        'category' => $category,
        'account_name' => $account,
        'type' => $type,
        'amount' => $amount,
        'transaction_id' => $id,
        'user_id' => $userId,
    ]);
    set_flash('success', 'Transaction updated successfully.');
} catch (Throwable $exception) {
    error_log('Update Money transaction failed: ' . $exception->getMessage());
    set_flash('danger', 'The transaction could not be updated. Please try again later.');
}

redirect('Money_Tracker.php');
