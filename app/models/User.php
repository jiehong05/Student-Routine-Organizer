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

    public function create(array $user): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO users
                (first_name, last_name, email, password, gender, date_of_birth, height, weight, target_weight)
             VALUES
                (:first_name, :last_name, :email, :password, :gender, :date_of_birth, :height, :weight, :target_weight)'
        );
        $statement->execute([
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'password' => $user['password'],
            'gender' => $user['gender'],
            'date_of_birth' => $user['date_of_birth'],
            'height' => $user['height'],
            'weight' => $user['weight'],
            'target_weight' => $user['target_weight'],
        ]);

        return (int) $this->database->lastInsertId();
    }
}
