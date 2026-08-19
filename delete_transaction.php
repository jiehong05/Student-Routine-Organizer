<?php
require_once __DIR__ . '/app/config/database.php';
$pdo = Database::connection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Money_Tracker.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    die('Invalid transaction ID.');
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM transactions
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header('Location: Money_Tracker.php');
    exit;

} catch (PDOException $e) {
    die('Failed to delete transaction: ' . $e->getMessage());
}