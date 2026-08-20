<?php

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/AdminController.php';

require_admin();

$currentUser = current_user();
$adminController = new AdminController();
$action = $_GET['action'] ?? '';
$selectedUser = null;
$formData = [];
$errors = [];
$flash = pull_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        set_flash('danger', 'The form session expired. Please refresh and try again.');
        redirect('admin');
    }

    $targetUserId = (int) ($_POST['user_id'] ?? 0);
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'update_user') {
        $selectedUser = $adminController->findUser($targetUserId);
        $errors = $selectedUser === null
            ? ['general' => 'The selected user could not be found.']
            : $adminController->updateUser($targetUserId, $_POST);

        if ($errors === []) {
            set_flash('success', 'User updated successfully.');
            redirect('admin');
        }

        $action = 'edit';
        $formData = $adminController->formData(array_merge($selectedUser ?? [], $_POST));
        $flash = ['type' => 'danger', 'message' => 'Please correct the highlighted fields.'];
    } elseif ($postAction === 'delete_user') {
        if ($targetUserId === (int) $currentUser['id']) {
            set_flash('danger', 'You cannot delete your own administrator account.');
        } else {
            $adminController->deleteUser($targetUserId, (int) $currentUser['id']);
            set_flash('success', 'User deleted successfully.');
        }

        redirect('admin');
    } else {
        redirect('admin');
    }
}

if (in_array($action, ['view', 'edit'], true)) {
    $selectedUser = $adminController->findUser((int) ($_GET['id'] ?? 0));

    if ($selectedUser === null) {
        set_flash('danger', 'The selected user could not be found.');
        redirect('admin');
    }

    $formData = $adminController->formData($selectedUser);
}

$pageTitle = 'Admin Panel';
$activePage = 'admin';
$pageClass = 'admin-page';
$statistics = $adminController->statistics();
$users = $adminController->users();

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/admin.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
