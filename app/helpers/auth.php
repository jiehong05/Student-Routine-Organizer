<?php

declare(strict_types=1);

function start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function is_authenticated(): bool
{
    start_session();

    return isset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['full_name']);
}

function current_user(): array
{
    start_session();

    return [
        'id' => $_SESSION['user_id'] ?? null,
        'role' => $_SESSION['role'] ?? null,
        'full_name' => $_SESSION['full_name'] ?? null,
    ];
}

function require_authentication(): void
{
    if (!is_authenticated()) {
        set_flash('danger', 'Please login to continue.');
        set_open_modal('loginModal');
        redirect('index.php');
    }
}

function require_admin(): void
{
    if (!is_authenticated()) {
        set_flash('danger', 'Please login to continue.');
        set_open_modal('loginModal');
        redirect('index.php');
    }

    if (current_user()['role'] !== 'admin') {
        set_flash('danger', 'You do not have permission to access the Admin Panel.');
        redirect('dashboard.php');
    }
}

function require_guest(): void
{
    if (is_authenticated()) {
        redirect('dashboard.php');
    }
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    start_session();
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pull_flash(): ?array
{
    start_session();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function set_open_modal(string $modalId): void
{
    start_session();
    $_SESSION['open_modal'] = $modalId;
}

function pull_open_modal(): ?string
{
    start_session();
    $modalId = $_SESSION['open_modal'] ?? null;
    unset($_SESSION['open_modal']);

    return $modalId;
}

function set_old_input(array $input): void
{
    start_session();
    unset($input['password'], $input['password_confirmation']);
    $_SESSION['old_input'] = $input;
}

function pull_old_input(): array
{
    start_session();
    $input = $_SESSION['old_input'] ?? [];
    unset($_SESSION['old_input']);

    return $input;
}

function set_validation_errors(array $errors): void
{
    start_session();
    $_SESSION['validation_errors'] = $errors;
}

function pull_validation_errors(): array
{
    start_session();
    $errors = $_SESSION['validation_errors'] ?? [];
    unset($_SESSION['validation_errors']);

    return $errors;
}
