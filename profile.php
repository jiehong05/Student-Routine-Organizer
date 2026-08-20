<?php

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/ProfileController.php';

require_authentication();

$profileController = new ProfileController();
$userId = (int) current_user()['id'];
$profileUser = $profileController->profile($userId);

if ($profileUser === null) {
    redirect('dashboard.php');
}

$errors = [];
$editModalOpen = false;
$changePasswordErrors = [];
$changePasswordModalOpen = false;
$formData = $profileController->formData($profileUser);
$flash = pull_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && !valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))
) {
    set_flash('danger', 'The form session expired. Please refresh and try again.');
    redirect('profile.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
    $errors = $profileController->update($userId, $_POST);

    if ($errors === []) {
        $updatedUser = $profileController->profile($userId);
        start_session();
        $_SESSION['full_name'] = trim($updatedUser['first_name'] . ' ' . $updatedUser['last_name']);
        set_flash('success', 'Profile updated successfully.');
        redirect('profile.php');
    }

    $formData = array_merge($formData, [
        'first_name' => trim((string) ($_POST['first_name'] ?? '')),
        'last_name' => trim((string) ($_POST['last_name'] ?? '')),
        'phone_number' => trim((string) ($_POST['phone_number'] ?? '')),
        'gender' => trim((string) ($_POST['gender'] ?? '')),
        'date_of_birth' => trim((string) ($_POST['date_of_birth'] ?? '')),
        'height' => trim((string) ($_POST['height'] ?? '')),
        'weight' => trim((string) ($_POST['weight'] ?? '')),
        'target_weight' => trim((string) ($_POST['target_weight'] ?? '')),
    ]);
    $editModalOpen = true;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
    $changePasswordErrors = $profileController->changePassword($userId, $_POST);

    if ($changePasswordErrors === []) {
        set_flash('success', 'Password updated successfully.');
        redirect('profile.php');
    }

    $changePasswordModalOpen = true;
}

$pageTitle = 'My Profile';
$activePage = 'profile';
$pageClass = 'profile-page';

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/profile.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
