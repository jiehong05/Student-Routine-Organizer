<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class Dashboard
{
    private PDO $database;

    public function __construct(?PDO $database = null)
    {
        $this->database = $database ?? Database::connection();
    }

    public function todaySummary(int $userId): array
    {
        $exerciseStatement = $this->database->prepare(
            'SELECT COUNT(*) AS workouts,
                    COALESCE(SUM(duration), 0) AS duration,
                    COALESCE(SUM(calories), 0) AS calories
             FROM exercises
             WHERE user_id = :user_id AND exercise_date = CURDATE()'
        );
        $exerciseStatement->execute(['user_id' => $userId]);

        $habitStatement = $this->database->prepare(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(hl.status = 'Completed'), 0) AS completed
             FROM habits h
             LEFT JOIN habit_logs hl
               ON hl.habit_id = h.id AND hl.log_date = CURDATE()
             WHERE h.user_id = :user_id
               AND (
                    h.frequency = 'daily'
                    OR (h.frequency = 'weekdays' AND DAYOFWEEK(CURDATE()) BETWEEN 2 AND 6)
                    OR (h.frequency = 'weekends' AND DAYOFWEEK(CURDATE()) IN (1, 7))
                    OR (h.frequency = 'specific_days'
                        AND FIND_IN_SET(LOWER(DATE_FORMAT(CURDATE(), '%a')), LOWER(h.selected_days)))
               )"
        );
        $habitStatement->execute(['user_id' => $userId]);

        $moneyStatement = $this->database->prepare(
            "SELECT COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income,
                    COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expenses,
                    COUNT(*) AS records
             FROM transactions
             WHERE user_id = :user_id AND transaction_date = CURDATE()"
        );
        $moneyStatement->execute(['user_id' => $userId]);

        $diaryStatement = $this->database->prepare(
            'SELECT mood
             FROM diary_entries
             WHERE user_id = :user_id AND entry_date = CURDATE()
             ORDER BY created_at DESC, id DESC
             LIMIT 1'
        );
        $diaryStatement->execute(['user_id' => $userId]);

        return [
            'exercise' => $exerciseStatement->fetch(),
            'habits' => $habitStatement->fetch(),
            'money' => $moneyStatement->fetch(),
            'mood' => $diaryStatement->fetchColumn() ?: null,
        ];
    }
}
