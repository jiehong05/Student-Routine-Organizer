<?php

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/ExerciseController.php';

require_authentication();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$pageClass = 'dashboard-page';
$currentUser = current_user();
$exerciseController = new ExerciseController();
$exerciseErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_exercise') {
    $exerciseErrors = $exerciseController->create($_POST, (int) $currentUser['id']);

    if ($exerciseErrors !== []) {
        set_old_input($_POST);
        set_validation_errors($exerciseErrors);
        set_flash('danger', 'Please correct the highlighted exercise fields.');
        set_open_modal('addExerciseModal');
    } else {
        set_flash('success', 'Exercise added successfully.');
    }

    redirect('dashboard.php#exercise');
}

$flash = pull_flash();
$openModal = pull_open_modal();
$oldInput = pull_old_input();
$exerciseErrors = pull_validation_errors();
$exerciseRecords = $exerciseController->recordsForUser((int) $currentUser['id']);
$exerciseTypes = $exerciseController->exerciseTypes();

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/dashboard.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
