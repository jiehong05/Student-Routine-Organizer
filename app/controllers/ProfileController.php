<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

final class ProfileController
{
    private const GENDERS = ['Male', 'Female'];

    private User $userModel;

    public function __construct(?User $userModel = null)
    {
        $this->userModel = $userModel ?? new User();
    }

    public function profile(int $userId): ?array
    {
        return $this->userModel->findProfileById($userId);
    }

    public function update(int $userId, array $input): array
    {
        $user = $this->sanitize($input);
        $errors = $this->validate($user);

        if ($errors !== []) {
            return $errors;
        }

        $this->userModel->updateProfile($userId, [
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'phone_number' => $user['phone_number'],
            'gender' => $user['gender'],
            'date_of_birth' => $user['date_of_birth'],
            'height' => (float) $user['height'],
            'weight' => (float) $user['weight'],
            'target_weight' => $user['target_weight'] === ''
                ? null
                : (float) $user['target_weight'],
        ]);

        return [];
    }

    public function changePassword(int $userId, array $input): array
    {
        $currentPassword = (string) ($input['current_password'] ?? '');
        $newPassword = (string) ($input['new_password'] ?? '');
        $passwordConfirmation = (string) ($input['password_confirmation'] ?? '');
        $errors = [];

        if ($currentPassword === '') {
            $errors['current_password'] = 'Current password is required.';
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

        $passwordHash = $this->userModel->findPasswordHashById($userId);

        if ($errors === [] && ($passwordHash === null || !password_verify($currentPassword, $passwordHash))) {
            $errors['current_password'] = 'Current password is incorrect.';
        }

        if ($errors === [] && password_verify($newPassword, $passwordHash)) {
            $errors['new_password'] = 'New password must be different from the current password.';
        }

        if ($errors !== []) {
            return $errors;
        }

        $this->userModel->updatePassword(
            $userId,
            password_hash($newPassword, PASSWORD_DEFAULT)
        );

        return [];
    }

    public function formData(array $user): array
    {
        return [
            'first_name' => (string) ($user['first_name'] ?? ''),
            'last_name' => (string) ($user['last_name'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'phone_number' => (string) ($user['phone_number'] ?? ''),
            'gender' => (string) ($user['gender'] ?? ''),
            'date_of_birth' => (string) ($user['date_of_birth'] ?? ''),
            'height' => (string) ($user['height'] ?? ''),
            'weight' => (string) ($user['weight'] ?? ''),
            'target_weight' => (string) ($user['target_weight'] ?? ''),
        ];
    }

    private function sanitize(array $input): array
    {
        return [
            'first_name' => trim((string) ($input['first_name'] ?? '')),
            'last_name' => trim((string) ($input['last_name'] ?? '')),
            'phone_number' => trim((string) ($input['phone_number'] ?? '')),
            'gender' => trim((string) ($input['gender'] ?? '')),
            'date_of_birth' => trim((string) ($input['date_of_birth'] ?? '')),
            'height' => trim((string) ($input['height'] ?? '')),
            'weight' => trim((string) ($input['weight'] ?? '')),
            'target_weight' => trim((string) ($input['target_weight'] ?? '')),
        ];
    }

    private function validate(array $user): array
    {
        $errors = [];

        if ($user['first_name'] === '') {
            $errors['first_name'] = 'First name is required.';
        } elseif (mb_strlen($user['first_name']) > 50) {
            $errors['first_name'] = 'First name must not exceed 50 characters.';
        }

        if ($user['last_name'] === '') {
            $errors['last_name'] = 'Last name is required.';
        } elseif (mb_strlen($user['last_name']) > 50) {
            $errors['last_name'] = 'Last name must not exceed 50 characters.';
        }

        if ($user['phone_number'] === '') {
            $errors['phone_number'] = 'Phone number is required.';
        } elseif (!preg_match('/^\d{8,15}$/', $user['phone_number'])) {
            $errors['phone_number'] = 'Phone number must contain 8 to 15 digits.';
        }

        if (!in_array($user['gender'], self::GENDERS, true)) {
            $errors['gender'] = 'Please select a valid gender.';
        }

        if (!$this->isValidDateOfBirth($user['date_of_birth'])) {
            $errors['date_of_birth'] = 'Date of birth cannot be in the future.';
        }

        if (!$this->isInRange($user['height'], 80, 250)) {
            $errors['height'] = 'Height must be between 80 and 250 cm.';
        }

        if (!$this->isInRange($user['weight'], 20, 300)) {
            $errors['weight'] = 'Weight must be between 20 and 300 kg.';
        }

        if ($user['target_weight'] !== ''
            && (!$this->isPositiveNumber($user['target_weight']))
        ) {
            $errors['target_weight'] = 'Target weight must be greater than 0.';
        }

        return $errors;
    }

    private function isValidDateOfBirth(string $date): bool
    {
        $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $date);
        $dateErrors = DateTimeImmutable::getLastErrors();

        return $parsedDate !== false
            && ($dateErrors === false
                || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
            && $parsedDate->format('Y-m-d') === $date
            && $parsedDate <= new DateTimeImmutable('today');
    }

    private function isInRange(string $value, float $minimum, float $maximum): bool
    {
        return is_numeric($value)
            && is_finite((float) $value)
            && (float) $value >= $minimum
            && (float) $value <= $maximum;
    }

    private function isPositiveNumber(string $value): bool
    {
        return is_numeric($value) && is_finite((float) $value) && (float) $value > 0;
    }
}
