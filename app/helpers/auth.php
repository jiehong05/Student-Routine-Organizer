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
        set_intended_url_from_request();
        set_flash('danger', 'Please log in to continue.');
        set_open_modal('loginModal');
        redirect('index.php');
    }
}

function require_admin(): void
{
    if (!is_authenticated()) {
        set_intended_url_from_request();
        set_flash('danger', 'Please log in to continue.');
        set_open_modal('loginModal');
        redirect('index.php');
    }

    if (current_user()['role'] !== 'admin') {
        clear_intended_url();
        clear_open_modal();
        allow_authenticated_home_once();
        set_flash('danger', 'Administrator access is required.');
        redirect('index.php');
    }
}

function require_guest(): void
{
    if (is_authenticated()) {
        if (consume_authenticated_home_access()) {
            return;
        }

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

function clear_open_modal(): void
{
    start_session();
    unset($_SESSION['open_modal']);
}

function allow_authenticated_home_once(): void
{
    start_session();
    $_SESSION['allow_authenticated_home'] = true;
}

function consume_authenticated_home_access(): bool
{
    start_session();
    $allowed = $_SESSION['allow_authenticated_home'] ?? false;
    unset($_SESSION['allow_authenticated_home']);

    return $allowed === true;
}

function set_intended_url_from_request(): void
{
    start_session();

    $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $parsedUri = parse_url($requestUri);
    $path = $parsedUri['path'] ?? null;

    if (!is_string($path) || $path === '' || str_starts_with($path, '//')) {
        return;
    }

    $query = isset($parsedUri['query']) ? '?' . $parsedUri['query'] : '';
    $_SESSION['intended_url'] = $path . $query;
}

function pull_intended_url(): ?string
{
    start_session();
    $intendedUrl = $_SESSION['intended_url'] ?? null;
    unset($_SESSION['intended_url']);

    return is_string($intendedUrl) && $intendedUrl !== '' ? $intendedUrl : null;
}

function clear_intended_url(): void
{
    start_session();
    unset($_SESSION['intended_url']);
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

function csrf_token(): string
{
    start_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function valid_csrf_token(string $submittedToken): bool
{
    start_session();

    return isset($_SESSION['csrf_token'])
        && $submittedToken !== ''
        && hash_equals((string) $_SESSION['csrf_token'], $submittedToken);
}
