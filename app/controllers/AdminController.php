<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

final class AdminController
{
    private const GENDERS = ['Male', 'Female'];

    private User $userModel;

    public function __construct(?User $userModel = null)
    {
        $this->userModel = $userModel ?? new User();
    }

    public function users(): array
    {
        return $this->userModel->findAllOrderedById();
    }

    public function statistics(): array
    {
        return [
            'users' => $this->userModel->countAll(),
            'exercises' => $this->userModel->countExercises(),
            'shared_exercises' => $this->userModel->countSharedExercises(),
        ];
    }

    public function findUser(int $userId): ?array
    {
        return $userId > 0 ? $this->userModel->findForAdmin($userId) : null;
    }

    public function exerciseCount(int $userId): int
    {
        return $this->userModel->countExercisesForUser($userId);
    }

    public function updateUser(int $userId, array $input): array
    {
        $user = $this->sanitize($input);
        $errors = $this->validate($user);

        if (!isset($errors['email'])
            && $this->userModel->emailExistsForAnotherUser($user['email'], $userId)
        ) {
            $errors['email'] = 'Email already exists.';
        }

        if ($errors !== []) {
            return $errors;
        }

        try {
            $this->userModel->updateAdminFields($userId, [
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'phone_number' => $user['phone_number'],
                'gender' => $user['gender'],
                'date_of_birth' => $user['date_of_birth'],
                'height' => (float) $user['height'],
                'weight' => (float) $user['weight'],
                'target_weight' => $user['target_weight'] === '' ? null : (float) $user['target_weight'],
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                return ['email' => 'Email already exists.'];
            }

            throw $exception;
        }

        return [];
    }

    public function deleteUser(int $userId, int $adminId): bool
    {
        if ($userId < 1 || $userId === $adminId || $this->findUser($userId) === null) {
            return false;
        }

        $this->userModel->deleteById($userId);

        return true;
    }

    public function age(string $dateOfBirth): int
    {
        $birthDate = new DateTimeImmutable($dateOfBirth);
        $today = new DateTimeImmutable('today');

        return $birthDate->diff($today)->y;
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
            'email' => trim((string) ($input['email'] ?? '')),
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
            $errors['first_name'] = 'Please enter the first name.';
        }

        if ($user['last_name'] === '') {
            $errors['last_name'] = 'Please enter the last name.';
        }

        if ($user['email'] === '') {
            $errors['email'] = 'Please enter the email address.';
        } elseif (filter_var($user['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($user['phone_number'] === '') {
            $errors['phone_number'] = 'Please enter the phone number.';
        } elseif (!preg_match('/^\d{8,15}$/', $user['phone_number'])) {
            $errors['phone_number'] = 'Phone number must contain 8 to 15 digits.';
        }

        if (!in_array($user['gender'], self::GENDERS, true)) {
            $errors['gender'] = 'Please select a valid gender.';
        }

        if (!$this->isValidDate($user['date_of_birth'])) {
            $errors['date_of_birth'] = 'Please enter a valid date of birth.';
        }

        if (!$this->isPositiveNumber($user['height'])) {
            $errors['height'] = 'Height must be a positive number.';
        }

        if (!$this->isPositiveNumber($user['weight'])) {
            $errors['weight'] = 'Weight must be a positive number.';
        }

        if ($user['target_weight'] !== '' && !$this->isPositiveNumber($user['target_weight'])) {
            $errors['target_weight'] = 'Target weight must be a positive number.';
        }

        return $errors;
    }

    private function isValidDate(string $date): bool
    {
        $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $date);
        $dateErrors = DateTimeImmutable::getLastErrors();

        return $parsedDate !== false
            && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
            && $parsedDate->format('Y-m-d') === $date;
    }

    private function isPositiveNumber(string $value): bool
    {
        return is_numeric($value) && is_finite((float) $value) && (float) $value > 0;
    }
}
