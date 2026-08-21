<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class Diary
{
    private PDO $database;

    public function __construct(?PDO $database = null)
    {
        $this->database = $database ?? Database::connection();
    }

    public function findByUser(
        int $userId,
        string $searchTerm,
        string $moodFilter,
        string $sortOrder
    ): array {
        [$where, $parameters] = $this->filters($userId, $searchTerm, $moodFilter);
        $statement = $this->database->prepare(
            'SELECT id, title, content, mood, entry_date, attachment,
                    is_private, created_at, updated_at
             FROM diary_entries
             WHERE ' . $where . '
             ORDER BY ' . $this->orderBy($sortOrder)
        );
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    public function findPage(
        int $userId,
        string $searchTerm,
        string $moodFilter,
        string $sortOrder,
        int $limit,
        int $offset
    ): array {
        [$where, $parameters] = $this->filters($userId, $searchTerm, $moodFilter);
        $countStatement = $this->database->prepare(
            'SELECT COUNT(*) FROM diary_entries WHERE ' . $where
        );
        $countStatement->execute($parameters);
        $total = (int) $countStatement->fetchColumn();

        $statement = $this->database->prepare(
            'SELECT id, title, content, mood, entry_date, attachment,
                    is_private, created_at, updated_at
             FROM diary_entries
             WHERE ' . $where . '
             ORDER BY ' . $this->orderBy($sortOrder) . '
             LIMIT :limit OFFSET :offset'
        );

        foreach ($parameters as $name => $value) {
            $statement->bindValue(':' . $name, $value);
        }

        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return [
            'entries' => $statement->fetchAll(),
            'total' => $total,
        ];
    }

    public function summary(int $userId): array
    {
        $totalStatement = $this->database->prepare(
            'SELECT COUNT(*) FROM diary_entries WHERE user_id = :user_id'
        );
        $totalStatement->execute(['user_id' => $userId]);

        $moodStatement = $this->database->prepare(
            'SELECT mood, COUNT(*) AS mood_count
             FROM diary_entries
             WHERE user_id = :user_id
             GROUP BY mood'
        );
        $moodStatement->execute(['user_id' => $userId]);

        $latestStatement = $this->database->prepare(
            'SELECT id, title, content, mood, entry_date, attachment,
                    is_private, created_at, updated_at
             FROM diary_entries
             WHERE user_id = :user_id
             ORDER BY entry_date DESC, created_at DESC
             LIMIT 1'
        );
        $latestStatement->execute(['user_id' => $userId]);

        return [
            'total' => (int) $totalStatement->fetchColumn(),
            'moods' => $moodStatement->fetchAll(),
            'latest' => $latestStatement->fetch() ?: null,
        ];
    }

    public function findOwnedById(int $entryId, int $userId): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, title, content, mood, entry_date, attachment,
                    is_private, created_at, updated_at
             FROM diary_entries
             WHERE id = :entry_id AND user_id = :user_id
             LIMIT 1'
        );
        $statement->execute([
            'entry_id' => $entryId,
            'user_id' => $userId,
        ]);
        $entry = $statement->fetch();

        return $entry ?: null;
    }

    public function create(int $userId, array $entry): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO diary_entries
                (user_id, title, content, mood, entry_date, attachment, is_private)
             VALUES
                (:user_id, :title, :content, :mood, :entry_date, :attachment, :is_private)'
        );
        $statement->execute([
            'user_id' => $userId,
            'title' => $entry['title'],
            'content' => $entry['content'],
            'mood' => $entry['mood'],
            'entry_date' => $entry['entry_date'],
            'attachment' => $entry['attachment'] ?? null,
            'is_private' => (int) ($entry['is_private'] ?? 0),
        ]);

        return (int) $this->database->lastInsertId();
    }

    public function update(int $entryId, int $userId, array $entry): void
    {
        $statement = $this->database->prepare(
            'UPDATE diary_entries
             SET title = :title,
                 content = :content,
                 mood = :mood,
                 entry_date = :entry_date,
                 attachment = :attachment,
                 is_private = :is_private
             WHERE id = :entry_id AND user_id = :user_id'
        );
        $statement->execute([
            'title' => $entry['title'],
            'content' => $entry['content'],
            'mood' => $entry['mood'],
            'entry_date' => $entry['entry_date'],
            'attachment' => $entry['attachment'] ?? null,
            'is_private' => (int) ($entry['is_private'] ?? 0),
            'entry_id' => $entryId,
            'user_id' => $userId,
        ]);
    }

    public function delete(int $entryId, int $userId): bool
    {
        $statement = $this->database->prepare(
            'DELETE FROM diary_entries
             WHERE id = :entry_id AND user_id = :user_id'
        );
        $statement->execute([
            'entry_id' => $entryId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
    }

    public function logError(string $code, string $message): void
    {
        error_log($code . ': ' . $message);

        try {
            $statement = $this->database->prepare(
                'INSERT INTO error_logs (error_code, error_message, error_time)
                 VALUES (:error_code, :error_message, NOW())'
            );
            $statement->execute([
                'error_code' => substr($code, 0, 50),
                'error_message' => substr($message, 0, 65000),
            ]);
        } catch (Throwable $loggingError) {
            error_log('Error log insert failed: ' . $loggingError->getMessage());
        }
    }

    private function filters(int $userId, string $searchTerm, string $moodFilter): array
    {
        $conditions = ['user_id = :user_id'];
        $parameters = ['user_id' => $userId];

        if ($searchTerm !== '') {
            $conditions[] = 'title LIKE :search';
            $parameters['search'] = '%' . $searchTerm . '%';
        }

        if ($moodFilter !== '') {
            $conditions[] = 'mood = :mood';
            $parameters['mood'] = $moodFilter;
        }

        return [implode(' AND ', $conditions), $parameters];
    }

    private function orderBy(string $sortOrder): string
    {
        return match ($sortOrder) {
            'oldest' => 'entry_date ASC, created_at ASC',
            'updated' => 'updated_at DESC, entry_date DESC',
            default => 'entry_date DESC, created_at DESC',
        };
    }
}
