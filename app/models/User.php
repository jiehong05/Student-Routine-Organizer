<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class User
{
    private PDO $database;

    public function __construct(?PDO $database = null)
    {
        $this->database = $database ?? Database::connection();
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, first_name, last_name, email, password, role
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findProfileById(int $userId): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, first_name, last_name, email, phone_number, gender,
                    date_of_birth, height, weight, target_weight, role
             FROM users
             WHERE id = :user_id
             LIMIT 1'
        );
        $statement->execute(['user_id' => $userId]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findPasswordHashById(int $userId): ?string
    {
        $statement = $this->database->prepare(
            'SELECT password
             FROM users
             WHERE id = :user_id
             LIMIT 1'
        );
        $statement->execute(['user_id' => $userId]);
        $passwordHash = $statement->fetchColumn();

        return is_string($passwordHash) ? $passwordHash : null;
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        $statement = $this->database->prepare(
            'UPDATE users
             SET password = :password
             WHERE id = :user_id'
        );
        $statement->execute([
            'password' => $passwordHash,
            'user_id' => $userId,
        ]);
    }

    public function create(array $user): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO users
                (first_name, last_name, email, password, phone_number, gender,
                 date_of_birth, height, weight, target_weight)
             VALUES
                (:first_name, :last_name, :email, :password, :phone_number, :gender,
                 :date_of_birth, :height, :weight, :target_weight)'
        );
        $statement->execute([
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'password' => $user['password'],
            'phone_number' => $user['phone_number'] ?? null,
            'gender' => $user['gender'],
            'date_of_birth' => $user['date_of_birth'],
            'height' => $user['height'],
            'weight' => $user['weight'],
            'target_weight' => ($user['target_weight'] ?? '') === ''
                ? null
                : $user['target_weight'],
        ]);

        return (int) $this->database->lastInsertId();
    }

    public function findAllOrderedById(): array
    {
        $statement = $this->database->query(
            'SELECT id, first_name, last_name, email, role
             FROM users
             ORDER BY id DESC'
        );

        return $statement->fetchAll();
    }

    public function findForAdmin(int $userId): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, first_name, last_name, email, phone_number, gender,
                    date_of_birth, height, weight, target_weight, role
             FROM users
             WHERE id = :user_id
             LIMIT 1'
        );
        $statement->execute(['user_id' => $userId]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function updateAdminFields(int $userId, array $user): void
    {
        $statement = $this->database->prepare(
            'UPDATE users
             SET first_name = :first_name,
                 last_name = :last_name,
                 email = :email,
                 phone_number = :phone_number,
                 gender = :gender,
                 date_of_birth = :date_of_birth,
                 height = :height,
                 weight = :weight,
                 target_weight = :target_weight
             WHERE id = :user_id'
        );
        $statement->execute([
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'phone_number' => $user['phone_number'],
            'gender' => $user['gender'],
            'date_of_birth' => $user['date_of_birth'],
            'height' => $user['height'],
            'weight' => $user['weight'],
            'target_weight' => $user['target_weight'],
            'user_id' => $userId,
        ]);
    }

    public function updateProfile(int $userId, array $user): void
    {
        $statement = $this->database->prepare(
            'UPDATE users
             SET first_name = :first_name,
                 last_name = :last_name,
                 phone_number = :phone_number,
                 gender = :gender,
                 date_of_birth = :date_of_birth,
                 height = :height,
                 weight = :weight,
                 target_weight = :target_weight
             WHERE id = :user_id'
        );
        $statement->execute([
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'phone_number' => $user['phone_number'],
            'gender' => $user['gender'],
            'date_of_birth' => $user['date_of_birth'],
            'height' => $user['height'],
            'weight' => $user['weight'],
            'target_weight' => $user['target_weight'],
            'user_id' => $userId,
        ]);
    }

    public function emailExistsForAnotherUser(string $email, int $userId): bool
    {
        $statement = $this->database->prepare(
            'SELECT id
             FROM users
             WHERE email = :email
               AND id <> :user_id
             LIMIT 1'
        );
        $statement->execute([
            'email' => $email,
            'user_id' => $userId,
        ]);

        return $statement->fetchColumn() !== false;
    }

    public function deleteById(int $userId): void
    {
        $statement = $this->database->prepare('DELETE FROM users WHERE id = :user_id');
        $statement->execute(['user_id' => $userId]);
    }

    public function countAll(): int
    {
        return (int) $this->database->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function countExercises(): int
    {
        return (int) $this->database->query('SELECT COUNT(*) FROM exercises')->fetchColumn();
    }

    public function countSharedExercises(): int
    {
        return (int) $this->database->query(
            'SELECT COUNT(*) FROM exercises WHERE is_shared = 1'
        )->fetchColumn();
    }

    public function countExercisesForUser(int $userId): int
    {
        $statement = $this->database->prepare(
            'SELECT COUNT(*) FROM exercises WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);

        return (int) $statement->fetchColumn();
    }
}
