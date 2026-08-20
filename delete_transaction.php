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

if ($id === false || $id === null || $id < 1) {
    set_flash('danger', 'Invalid transaction ID.');
    redirect('Money_Tracker.php');
}

try {
    $statement = Database::connection()->prepare(
        'DELETE FROM transactions
         WHERE id = :transaction_id
           AND user_id = :user_id'
    );
    $statement->execute([
        'transaction_id' => $id,
        'user_id' => $userId,
    ]);
    set_flash(
        $statement->rowCount() === 1 ? 'success' : 'danger',
        $statement->rowCount() === 1
            ? 'Transaction deleted successfully.'
            : 'The transaction was not found or does not belong to your account.'
    );
} catch (Throwable $exception) {
    error_log('Delete Money transaction failed: ' . $exception->getMessage());
    set_flash('danger', 'The transaction could not be deleted. Please try again later.');
}

redirect('Money_Tracker.php');
