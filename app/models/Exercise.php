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

    public function dashboardSummary(int $userId, string $today): array
    {
        $statement = $this->database->prepare(
            'SELECT COUNT(*) AS total_exercises,
                    COALESCE(SUM(CASE WHEN exercise_date = :today THEN distance ELSE 0 END), 0) AS today_distance,
                    COALESCE(SUM(distance), 0) AS total_distance
             FROM exercises
             WHERE user_id = :user_id'
        );
        $statement->execute([
            'today' => $today,
            'user_id' => $userId,
        ]);

        return $statement->fetch() ?: [
            'total_exercises' => 0,
            'today_distance' => 0,
            'total_distance' => 0,
        ];
    }

    public function weeklyDistance(int $userId, string $weekStart, string $weekEnd): array
    {
        $statement = $this->database->prepare(
            'SELECT exercise_date,
                    COALESCE(SUM(distance), 0) AS distance,
                    COUNT(*) AS record_count
             FROM exercises
             WHERE user_id = :user_id
               AND exercise_date BETWEEN :week_start AND :week_end
             GROUP BY exercise_date
             ORDER BY exercise_date ASC'
        );
        $statement->execute([
            'user_id' => $userId,
            'week_start' => $weekStart,
            'week_end' => $weekEnd,
        ]);

        return $statement->fetchAll();
    }

    public function recentActivities(int $userId, int $limit = 5): array
    {
        $limit = max(1, min($limit, 5));
        $statement = $this->database->prepare(
            'SELECT exercise_type, exercise_date, distance
             FROM exercises
             WHERE user_id = :user_id
             ORDER BY exercise_date DESC, start_time DESC, id DESC
             LIMIT ' . $limit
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

    public function update(int $exerciseId, int $userId, array $exercise): bool
    {
        $statement = $this->database->prepare(
            'UPDATE exercises
             SET exercise_type = :exercise_type,
                 exercise_date = :exercise_date,
                 start_time = :start_time,
                 end_time = :end_time,
                 duration = :duration,
                 distance = :distance,
                 calories = :calories
             WHERE id = :exercise_id
               AND user_id = :user_id'
        );
        $statement->execute([
            'exercise_type' => $exercise['exercise_type'],
            'exercise_date' => $exercise['exercise_date'],
            'start_time' => $exercise['start_time'],
            'end_time' => $exercise['end_time'],
            'duration' => $exercise['duration'],
            'distance' => $exercise['distance'],
            'calories' => $exercise['calories'],
            'exercise_id' => $exerciseId,
            'user_id' => $userId,
        ]);

        if ($statement->rowCount() === 1) {
            return true;
        }

        $ownershipStatement = $this->database->prepare(
            'SELECT 1 FROM exercises
             WHERE id = :exercise_id
               AND user_id = :user_id
             LIMIT 1'
        );
        $ownershipStatement->execute([
            'exercise_id' => $exerciseId,
            'user_id' => $userId,
        ]);

        return (bool) $ownershipStatement->fetchColumn();
    }

    public function delete(int $exerciseId, int $userId): bool
    {
        $statement = $this->database->prepare(
            'DELETE FROM exercises
             WHERE id = :exercise_id
               AND user_id = :user_id'
        );
        $statement->execute([
            'exercise_id' => $exerciseId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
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
