<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class Exercise
{
    private PDO $database;

    public function __construct(?PDO $database = null)
    {
        $this->database = $database ?? Database::connection();
    }

    public function findByUserId(int $userId): array
    {
        $statement = $this->database->prepare(
            'SELECT id, exercise_date, exercise_type, start_time, end_time,
                    duration, distance, calories
             FROM exercises
             WHERE user_id = :user_id
             ORDER BY exercise_date DESC, start_time DESC, id DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function create(array $exercise): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO exercises
                (user_id, exercise_type, exercise_date, start_time, end_time,
                 duration, distance, calories)
             VALUES
                (:user_id, :exercise_type, :exercise_date, :start_time, :end_time,
                 :duration, :distance, :calories)'
        );
        $statement->execute([
            'user_id' => $exercise['user_id'],
            'exercise_type' => $exercise['exercise_type'],
            'exercise_date' => $exercise['exercise_date'],
            'start_time' => $exercise['start_time'],
            'end_time' => $exercise['end_time'],
            'duration' => $exercise['duration'],
            'distance' => $exercise['distance'],
            'calories' => $exercise['calories'],
        ]);

        return (int) $this->database->lastInsertId();
    }

    public function findShareableByUserId(int $userId): array
    {
        $statement = $this->database->prepare(
            'SELECT id, exercise_type, exercise_date, duration, distance,
                    calories, is_shared
             FROM exercises
             WHERE user_id = :user_id
             ORDER BY exercise_date DESC, id DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function findShared(): array
    {
        $statement = $this->database->prepare(
            'SELECT e.id, CONCAT(u.first_name, \' \', u.last_name) AS full_name,
                    e.exercise_type, e.exercise_date, e.duration,
                    e.distance, e.calories
             FROM exercises e
             INNER JOIN users u ON u.id = e.user_id
             WHERE e.is_shared = 1
             ORDER BY e.exercise_date DESC, e.id DESC'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function updateSharingStatus(int $exerciseId, int $userId, bool $isShared): void
    {
        $statement = $this->database->prepare(
            'UPDATE exercises
             SET is_shared = :is_shared
             WHERE id = :exercise_id
               AND user_id = :user_id'
        );
        $statement->execute([
            'is_shared' => $isShared ? 1 : 0,
            'exercise_id' => $exerciseId,
            'user_id' => $userId,
        ]);
    }
}
