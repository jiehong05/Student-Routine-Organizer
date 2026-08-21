<?php

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

start_session();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $controller = new AuthController();

    if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        set_flash('danger', 'The form session expired. Please refresh and try again.');
        if ($action !== 'cookie_consent') {
            set_open_modal(match ($action) {
                'register' => 'registerModal',
                'forgot_password' => 'forgotPasswordModal',
                default => 'loginModal',
            });
        }
        redirect('index.php');
    }

    if ($action === 'cookie_consent') {
        if (!$controller->saveCookieConsent((string) ($_POST['consent'] ?? ''))) {
            set_flash('danger', 'Please choose Accept Cookies or Reject Cookies.');
        }
    } elseif ($action === 'register') {
        $errors = $controller->register($_POST);
        if ($errors !== []) {
            set_old_input($_POST);
            set_validation_errors($errors);
            $message = $errors['email'] ?? 'Please correct the highlighted fields and try again.';
            set_flash('danger', $message);
        }
        set_open_modal('registerModal');
    } elseif ($action === 'login') {
        $errors = $controller->login($_POST);
        if ($errors !== []) {
            set_old_input(['email' => $_POST['email'] ?? '']);
            set_validation_errors($errors);
            set_flash('danger', $errors['general'] ?? 'Please correct the highlighted fields and try again.');
        }
        set_open_modal('loginModal');
    } elseif ($action === 'forgot_password') {
        $errors = $controller->forgotPassword($_POST);
        set_old_input(['email' => $_POST['email'] ?? '']);

        if ($errors !== []) {
            set_validation_errors($errors);
            set_flash('danger', $errors['email']
                ?? $errors['new_password']
                ?? $errors['password_confirmation']
                ?? 'Please correct the highlighted fields and try again.');
            set_open_modal('forgotPasswordModal');
        } else {
            set_validation_errors([]);
            set_flash('success', 'Password reset successfully.');
            set_open_modal('loginModal');
        }
    } else {
        set_flash('danger', 'The requested action is not available.');
    }

    redirect('index.php');
}

$flash = pull_flash();
$openModal = pull_open_modal();
$oldInput = pull_old_input();
$validationErrors = pull_validation_errors();
$cookieConsent = (string) ($_COOKIE['cookie_consent'] ?? '');
$showCookieBanner = !in_array($cookieConsent, ['accepted', 'rejected'], true);
$rememberedEmail = $cookieConsent === 'accepted'
    && filter_var($_COOKIE['remembered_email'] ?? '', FILTER_VALIDATE_EMAIL)
        ? (string) $_COOKIE['remembered_email']
        : '';

require_once __DIR__ . '/app/views/layouts/header.php';
require_once __DIR__ . '/app/views/home.php';
require_once __DIR__ . '/app/views/layouts/footer.php';
