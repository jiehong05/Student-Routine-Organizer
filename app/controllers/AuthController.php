<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/User.php';

final class AuthController
{
    private User $userModel;

    public function __construct(?User $userModel = null)
    {
        $this->userModel = $userModel ?? new User();
    }

    public function register(array $input): array
    {
        $data = $this->sanitizeRegistrationInput($input);
        $errors = $this->validateRegistration($data);

        if ($errors !== []) {
            return $errors;
        }

        if ($this->userModel->findByEmail($data['email']) !== null) {
            return ['email' => 'This email address is already registered.'];
        }

        try {
            $this->userModel->create([
                ...$data,
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ]);
        } catch (PDOException $exception) {
            if ((int) $exception->errorInfo[1] === 1062) {
                return ['email' => 'This email address is already registered.'];
            }

            throw $exception;
        }

        set_flash('success', "Registration successful!\nPlease login to continue.");
        set_open_modal('loginModal');
        redirect('index.php');
    }

    public function login(array $input): array
    {
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');
        $errors = [];

        if ($email === '') {
            $errors['email'] = 'Please enter your email address.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Please enter your password.';
        }

        if ($errors !== []) {
            return $errors;
        }

        $user = $this->userModel->findByEmail($email);

        if ($user === null || !password_verify($password, $user['password'])) {
            return ['general' => 'Invalid email or password.'];
        }

        $intendedUrl = pull_intended_url();
        start_session();
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = trim($user['first_name'] . ' ' . $user['last_name']);

        $rememberEmail = isset($input['rememberMe'])
            && ($_COOKIE['cookie_consent'] ?? '') === 'accepted';
        $this->writeCookie(
            'remembered_email',
            $rememberEmail ? $email : '',
            $rememberEmail ? time() + (30 * 24 * 60 * 60) : time() - 3600
        );

        clear_open_modal();
        redirect($intendedUrl ?? 'dashboard.php');
    }

    public function saveCookieConsent(string $choice): bool
    {
        if (!in_array($choice, ['accepted', 'rejected'], true)) {
            return false;
        }

        $this->writeCookie('cookie_consent', $choice, time() + (30 * 24 * 60 * 60));

        if ($choice === 'rejected') {
            $this->writeCookie('remembered_email', '', time() - 3600);
            $this->writeCookie('diary_sort', '', time() - 3600);
        }

        return true;
    }

    public function forgotPassword(array $input): array
    {
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $newPassword = (string) ($input['new_password'] ?? '');
        $passwordConfirmation = (string) ($input['password_confirmation'] ?? '');
        $errors = [];

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        }

        if ($newPassword === '') {
            $errors['new_password'] = 'New password is required.';
        } elseif (strlen($newPassword) < 8) {
            $errors['new_password'] = 'Password must be at least 8 characters.';
        }

        if ($passwordConfirmation === '') {
            $errors['password_confirmation'] = 'Confirm password is required.';
        } elseif ($passwordConfirmation !== $newPassword) {
            $errors['password_confirmation'] = 'Passwords do not match.';
        }

        $user = $email === '' ? null : $this->userModel->findByEmail($email);

        if ($email !== '' && $user === null) {
            $errors['email'] = 'Email address not found.';
        }

        if ($errors === [] && password_verify($newPassword, $user['password'])) {
            $errors['new_password'] = 'New password must be different from the current password.';
        }

        if ($errors !== []) {
            return $errors;
        }

        $this->userModel->updatePassword(
            (int) $user['id'],
            password_hash($newPassword, PASSWORD_DEFAULT)
        );

        return [];
    }

    private function sanitizeRegistrationInput(array $input): array
    {
        return [
            'first_name' => trim((string) ($input['first_name'] ?? '')),
            'last_name' => trim((string) ($input['last_name'] ?? '')),
            'email' => strtolower(trim((string) ($input['email'] ?? ''))),
            'phone_number' => trim((string) ($input['phone_number'] ?? '')),
            'password' => (string) ($input['password'] ?? ''),
            'password_confirmation' => (string) ($input['password_confirmation'] ?? ''),
            'gender' => (string) ($input['gender'] ?? ''),
            'date_of_birth' => (string) ($input['date_of_birth'] ?? ''),
            'height' => trim((string) ($input['height'] ?? '')),
            'weight' => trim((string) ($input['weight'] ?? '')),
            'target_weight' => trim((string) ($input['target_weight'] ?? '')),
        ];
    }

    private function validateRegistration(array $data): array
    {
        $errors = [];

        if ($data['first_name'] === '') {
            $errors['first_name'] = 'Please enter your first name.';
        }

        if ($data['last_name'] === '') {
            $errors['last_name'] = 'Please enter your last name.';
        }

        if ($data['phone_number'] === '') {
            $errors['phone_number'] = 'Please enter your phone number.';
        } elseif (!preg_match('/^\d{8,15}$/', $data['phone_number'])) {
            $errors['phone_number'] = 'Phone number must contain 8 to 15 digits.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Please enter your email address.';
        } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($data['password'] === '') {
            $errors['password'] = 'Please enter your password.';
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if ($data['password_confirmation'] !== $data['password']) {
            $errors['password_confirmation'] = 'Passwords must match.';
        }

        if (!in_array($data['gender'], ['Male', 'Female'], true)) {
            $errors['gender'] = 'Please select your gender.';
        }

        if (!$this->isValidDate($data['date_of_birth'])) {
            $errors['date_of_birth'] = 'Please enter your date of birth.';
        }

        foreach (['height' => 'height', 'weight' => 'weight'] as $field => $label) {
            if ($data[$field] === '' || !is_numeric($data[$field]) || (float) $data[$field] <= 0) {
                $errors[$field] = sprintf('Please enter a positive %s.', $label);
            }
        }

        if ($data['target_weight'] !== ''
            && (!is_numeric($data['target_weight']) || (float) $data['target_weight'] <= 0)
        ) {
            $errors['target_weight'] = 'Please enter a positive target weight.';
        }

        return $errors;
    }

    private function isValidDate(string $date): bool
    {
        $parsedDate = DateTime::createFromFormat('Y-m-d', $date);

        return $parsedDate !== false
            && $parsedDate->format('Y-m-d') === $date;
    }

    private function writeCookie(string $name, string $value, int $expires): void
    {
        setcookie($name, $value, [
            'expires' => $expires,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
