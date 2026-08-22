<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class Transaction
{
    private PDO $database;

    public function __construct(?PDO $database = null)
    {
        $this->database = $database ?? Database::connection();
    }

    public function findByUser(
    int $userId,
    array $filters,
    string $orderBy,
    int $limit,
    int $offset
): array {
    $conditions = ['user_id = :user_id'];

    $parameters = [
        'user_id' => $userId,
    ];

    $search = trim((string) ($filters['search'] ?? ''));
    $type = (string) ($filters['type'] ?? 'all');
    $startDate = (string) ($filters['start_date'] ?? '');
    $endDate = (string) ($filters['end_date'] ?? '');

    if ($search !== '') {
        $conditions[] = '(
            description LIKE :search_description
            OR category LIKE :search_category
            OR account_name LIKE :search_account
        )';

        $searchValue = '%' . $search . '%';

        $parameters['search_description'] = $searchValue;
        $parameters['search_category'] = $searchValue;
        $parameters['search_account'] = $searchValue;
    }

    if (in_array($type, ['income', 'expense'], true)) {
        $conditions[] = 'type = :type';
        $parameters['type'] = $type;
    }

    if ($startDate !== '') {
        $conditions[] = 'transaction_date >= :start_date';
        $parameters['start_date'] = $startDate;
    }

    if ($endDate !== '') {
        $conditions[] = 'transaction_date <= :end_date';
        $parameters['end_date'] = $endDate;
    }

    $sql = sprintf(
        'SELECT id, transaction_date, description, category,
                account_name, type, amount
         FROM transactions
         WHERE %s
         ORDER BY %s
         LIMIT :limit OFFSET :offset',
        implode(' AND ', $conditions),
        $orderBy
    );

    $statement = $this->database->prepare($sql);

    foreach ($parameters as $name => $value) {
        $statement->bindValue(
            ':' . $name,
            $value,
            $name === 'user_id' ? PDO::PARAM_INT : PDO::PARAM_STR
        );
    }

    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

public function countByUser(
    int $userId,
    array $filters
): int {
    $conditions = ['user_id = :user_id'];

    $parameters = [
        'user_id' => $userId,
    ];

    $search = trim((string) ($filters['search'] ?? ''));
    $type = (string) ($filters['type'] ?? 'all');
    $startDate = (string) ($filters['start_date'] ?? '');
    $endDate = (string) ($filters['end_date'] ?? '');

    if ($search !== '') {
        $conditions[] = '(
            description LIKE :search_description
            OR category LIKE :search_category
            OR account_name LIKE :search_account
        )';

        $searchValue = '%' . $search . '%';

        $parameters['search_description'] = $searchValue;
        $parameters['search_category'] = $searchValue;
        $parameters['search_account'] = $searchValue;
    }

    if (in_array($type, ['income', 'expense'], true)) {
        $conditions[] = 'type = :type';
        $parameters['type'] = $type;
    }

    if ($startDate !== '') {
        $conditions[] = 'transaction_date >= :start_date';
        $parameters['start_date'] = $startDate;
    }

    if ($endDate !== '') {
        $conditions[] = 'transaction_date <= :end_date';
        $parameters['end_date'] = $endDate;
    }

    $sql = sprintf(
        'SELECT COUNT(*)
         FROM transactions
         WHERE %s',
        implode(' AND ', $conditions)
    );

    $statement = $this->database->prepare($sql);
    $statement->execute($parameters);

    return (int) $statement->fetchColumn();
}

    public function getTotals(int $userId): array
    {
        $statement = $this->database->prepare(
            "SELECT
                COALESCE(
                    SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END),
                    0
                ) AS income,
                COALESCE(
                    SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END),
                    0
                ) AS expenses
             FROM transactions
             WHERE user_id = :user_id"
        );

        $statement->execute(['user_id' => $userId]);

        return $statement->fetch() ?: [
            'income' => 0,
            'expenses' => 0,
        ];
    }

    public function getMonthTotals(
    int $userId,
    int $monthOffset = 0
): array {
    $monthOffset = max(0, $monthOffset);

    $startDate = new DateTimeImmutable('first day of this month');
    $startDate = $startDate->modify("-{$monthOffset} months");

    $endDate = $startDate->modify('+1 month');

    $statement = $this->database->prepare(
        "SELECT
            COALESCE(
                SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END),
                0
            ) AS income,
            COALESCE(
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END),
                0
            ) AS expenses
         FROM transactions
         WHERE user_id = :user_id
           AND transaction_date >= :start_date
           AND transaction_date < :end_date"
    );

    $statement->execute([
        'user_id' => $userId,
        'start_date' => $startDate->format('Y-m-d'),
        'end_date' => $endDate->format('Y-m-d'),
    ]);

    return $statement->fetch() ?: [
        'income' => 0,
        'expenses' => 0,
    ];
}

    public function getMonthlyChart(int $userId): array
    {
        $statement = $this->database->prepare(
            "SELECT
                DATE_FORMAT(transaction_date, '%Y-%m') AS ym,
                SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END)
                    AS income,
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END)
                    AS expenses
             FROM transactions
             WHERE user_id = :user_id
               AND transaction_date >=
                   DATE_FORMAT(
                       DATE_SUB(CURDATE(), INTERVAL 5 MONTH),
                       '%Y-%m-01'
                   )
             GROUP BY ym
             ORDER BY ym"
        );

        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function getExpenseCategories(int $userId): array
    {
        $statement = $this->database->prepare(
            "SELECT category, SUM(amount) AS total
             FROM transactions
             WHERE user_id = :user_id
               AND type = 'expense'
               AND YEAR(transaction_date) = YEAR(CURDATE())
               AND MONTH(transaction_date) = MONTH(CURDATE())
             GROUP BY category
             ORDER BY total DESC"
        );

        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function create(int $userId, array $data): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO transactions
                (
                    user_id,
                    transaction_date,
                    description,
                    category,
                    account_name,
                    type,
                    amount
                )
             VALUES
                (
                    :user_id,
                    :transaction_date,
                    :description,
                    :category,
                    :account_name,
                    :type,
                    :amount
                )'
        );

        $statement->execute([
            'user_id' => $userId,
            'transaction_date' => $data['transaction_date'],
            'description' => $data['description'],
            'category' => $data['category'],
            'account_name' => $data['account_name'],
            'type' => $data['type'],
            'amount' => $data['amount'],
        ]);
    }

    public function update(
        int $userId,
        int $transactionId,
        array $data
    ): bool {
        $statement = $this->database->prepare(
            'UPDATE transactions
             SET transaction_date = :transaction_date,
                 description = :description,
                 category = :category,
                 account_name = :account_name,
                 type = :type,
                 amount = :amount
             WHERE id = :transaction_id
               AND user_id = :user_id'
        );

        $statement->execute([
            'transaction_date' => $data['transaction_date'],
            'description' => $data['description'],
            'category' => $data['category'],
            'account_name' => $data['account_name'],
            'type' => $data['type'],
            'amount' => $data['amount'],
            'transaction_id' => $transactionId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
    }

    public function delete(int $userId, int $transactionId): bool
    {
        $statement = $this->database->prepare(
            'DELETE FROM transactions
             WHERE id = :transaction_id
               AND user_id = :user_id'
        );

        $statement->execute([
            'transaction_id' => $transactionId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
    }
}