<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/HabitController.php';

require_authentication();

$currentUser = current_user();
$userId = (int) $currentUser['id'];
$habitController = new HabitController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $habitController->handlePost($userId);
}

$habitController->index($userId);
