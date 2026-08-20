<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class Habit
{
    private PDO $database;

    public function __construct(?PDO $database = null)
    {
        $this->database = $database ?? Database::connection();
    }

    public function findByUser(int $userId): array
    {
        $statement = $this->database->prepare(
            "SELECT h.id,
                    h.habit_name,
                    h.category,
                    h.target_value,
                    h.unit,
                    h.frequency,
                    h.selected_days,
                    TIME_FORMAT(h.reminder_time, '%H:%i') AS habit_time,
                    COALESCE(hl.status, 'In Progress') AS status,
                    hl.log_date
             FROM habits h
             LEFT JOIN habit_logs hl
               ON hl.habit_id = h.id
              AND hl.log_date = CURDATE()
             WHERE h.user_id = :user_id
             ORDER BY h.created_at DESC, h.id DESC"
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function findOwnedById(int $habitId, int $userId): ?array
    {
        $statement = $this->database->prepare(
            "SELECT id, habit_name, category, target_value, unit,
                    frequency, selected_days,
                    TIME_FORMAT(reminder_time, '%H:%i') AS habit_time
             FROM habits
             WHERE id = :habit_id
               AND user_id = :user_id
             LIMIT 1"
        );
        $statement->execute([
            'habit_id' => $habitId,
            'user_id' => $userId,
        ]);
        $habit = $statement->fetch();

        return $habit ?: null;
    }

    public function create(int $userId, array $habit): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO habits
                (user_id, habit_name, category, target_value, unit,
                 frequency, selected_days, reminder_time)
             VALUES
                (:user_id, :habit_name, :category, :target_value, :unit,
                 :frequency, :selected_days, :reminder_time)'
        );
        $statement->execute([
            'user_id' => $userId,
            'habit_name' => $habit['habit_name'],
            'category' => $habit['category'],
            'target_value' => $habit['target_value'],
            'unit' => $habit['unit'],
            'frequency' => $habit['frequency'],
            'selected_days' => $habit['selected_days'],
            'reminder_time' => $habit['habit_time'],
        ]);

        return (int) $this->database->lastInsertId();
    }

    public function update(int $habitId, int $userId, array $habit): bool
    {
        $statement = $this->database->prepare(
            'UPDATE habits
             SET habit_name = :habit_name,
                 category = :category,
                 target_value = :target_value,
                 unit = :unit,
                 frequency = :frequency,
                 selected_days = :selected_days,
                 reminder_time = :reminder_time
             WHERE id = :habit_id
               AND user_id = :user_id'
        );
        $statement->execute([
            'habit_name' => $habit['habit_name'],
            'category' => $habit['category'],
            'target_value' => $habit['target_value'],
            'unit' => $habit['unit'],
            'frequency' => $habit['frequency'],
            'selected_days' => $habit['selected_days'],
            'reminder_time' => $habit['habit_time'],
            'habit_id' => $habitId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1
            || $this->findOwnedById($habitId, $userId) !== null;
    }

    public function delete(int $habitId, int $userId): bool
    {
        $statement = $this->database->prepare(
            'DELETE FROM habits
             WHERE id = :habit_id
               AND user_id = :user_id'
        );
        $statement->execute([
            'habit_id' => $habitId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
    }

    public function updateTodayStatus(
        int $habitId,
        int $userId,
        string $status
    ): bool {
        $statement = $this->database->prepare(
            "INSERT INTO habit_logs (habit_id, log_date, status)
             SELECT id, CURDATE(), :new_status
             FROM habits
             WHERE id = :habit_id
               AND user_id = :user_id
             ON DUPLICATE KEY UPDATE
                status = VALUES(status),
                updated_at = CURRENT_TIMESTAMP"
        );
        $statement->execute([
            'new_status' => $status,
            'habit_id' => $habitId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() > 0;
    }

    public function initializeTodayLogs(int $userId): void
    {
        $statement = $this->database->prepare(
            "INSERT INTO habit_logs (habit_id, log_date, status)
             SELECT h.id, CURDATE(), 'In Progress'
             FROM habits h
             LEFT JOIN habit_logs hl
               ON hl.habit_id = h.id
              AND hl.log_date = CURDATE()
             WHERE h.user_id = :user_id
               AND hl.id IS NULL
               AND (
                    h.frequency = 'daily'
                    OR (h.frequency = 'weekdays' AND DAYOFWEEK(CURDATE()) BETWEEN 2 AND 6)
                    OR (h.frequency = 'weekends' AND DAYOFWEEK(CURDATE()) IN (1, 7))
                    OR (
                        h.frequency = 'specific_days'
                        AND FIND_IN_SET(
                            LOWER(DATE_FORMAT(CURDATE(), '%a')),
                            LOWER(h.selected_days)
                        )
                    )
               )"
        );
        $statement->execute(['user_id' => $userId]);
    }

    public function weeklyProgress(int $userId): array
    {
        $statement = $this->database->prepare(
            "SELECT COUNT(*) AS total_logs,
                    COALESCE(SUM(hl.status = 'Completed'), 0) AS completed_logs
             FROM habit_logs hl
             INNER JOIN habits h ON h.id = hl.habit_id
             WHERE h.user_id = :user_id
               AND hl.log_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND CURDATE()"
        );
        $statement->execute(['user_id' => $userId]);
        $summary = $statement->fetch() ?: [];

        return [
            'total' => (int) ($summary['total_logs'] ?? 0),
            'completed' => (int) ($summary['completed_logs'] ?? 0),
        ];
    }
}
