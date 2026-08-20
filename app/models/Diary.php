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
        $allowedSortOrders = [
            'newest' => 'entry_date DESC, created_at DESC',
            'oldest' => 'entry_date ASC, created_at ASC',
            'updated' => 'updated_at DESC, entry_date DESC',
        ];

        $orderBy = $allowedSortOrders[$sortOrder] ?? $allowedSortOrders['newest'];
        $conditions = ['user_id = :user_id'];
        $parameters = ['user_id' => $userId];

        if ($moodFilter !== '') {
            $conditions[] = 'mood = :mood';
            $parameters['mood'] = $moodFilter;
        }

        if ($searchTerm !== '') {
            $conditions[] = '(title LIKE :search_title OR content LIKE :search_content)';
            $parameters['search_title'] = '%' . $searchTerm . '%';
            $parameters['search_content'] = '%' . $searchTerm . '%';
        }

        $statement = $this->database->prepare(
            'SELECT id, title, content, mood, entry_date, created_at, updated_at
             FROM diary_entries
             WHERE ' . implode(' AND ', $conditions) . '
             ORDER BY ' . $orderBy
        );
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    public function findOwnedById(int $entryId, int $userId): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, title, content, mood, entry_date, created_at, updated_at
             FROM diary_entries
             WHERE id = :entry_id
               AND user_id = :user_id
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
            'INSERT INTO diary_entries (user_id, title, content, mood, entry_date)
             VALUES (:user_id, :title, :content, :mood, :entry_date)'
        );
        $statement->execute([
            'user_id' => $userId,
            'title' => $entry['title'],
            'content' => $entry['content'],
            'mood' => $entry['mood'],
            'entry_date' => $entry['entry_date'],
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
                 entry_date = :entry_date
             WHERE id = :entry_id
               AND user_id = :user_id'
        );
        $statement->execute([
            'title' => $entry['title'],
            'content' => $entry['content'],
            'mood' => $entry['mood'],
            'entry_date' => $entry['entry_date'],
            'entry_id' => $entryId,
            'user_id' => $userId,
        ]);
    }

    public function delete(int $entryId, int $userId): bool
    {
        $statement = $this->database->prepare(
            'DELETE FROM diary_entries
             WHERE id = :entry_id
               AND user_id = :user_id'
        );
        $statement->execute([
            'entry_id' => $entryId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
    }
}
