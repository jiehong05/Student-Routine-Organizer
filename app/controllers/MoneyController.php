<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/Transaction.php';

final class MoneyController
{
    private Transaction $transactionModel;

    public function __construct(
        ?Transaction $transactionModel = null
    ) {
        $this->transactionModel =
            $transactionModel ?? new Transaction();
    }

    public function index(): void
    {
        require_authentication();

        $userId = (int) current_user()['id'];
        $search = trim((string) ($_GET['search'] ?? ''));

if (strlen($search) > 120) {
    $search = substr($search, 0, 120);
}

$type = (string) ($_GET['type'] ?? 'all');

if (!in_array($type, ['all', 'income', 'expense'], true)) {
    $type = 'all';
}

$startDate = (string) ($_GET['start_date'] ?? '');
$endDate = (string) ($_GET['end_date'] ?? '');

if (!$this->isValidOptionalDate($startDate)) {
    $startDate = '';
}

if (!$this->isValidOptionalDate($endDate)) {
    $endDate = '';
}

$filterError = '';

if (
    $startDate !== ''
    && $endDate !== ''
    && $startDate > $endDate
) {
    $filterError = 'The start date cannot be later than the end date.';
    $startDate = '';
    $endDate = '';
}

$sortOptions = [
    'date_desc' => 'transaction_date DESC, id DESC',
    'date_asc' => 'transaction_date ASC, id ASC',
    'amount_desc' => 'amount DESC, id DESC',
    'amount_asc' => 'amount ASC, id ASC',
];

$sort = (string) ($_GET['sort'] ?? 'date_desc');

if (!isset($sortOptions[$sort])) {
    $sort = 'date_desc';
}

$pageInput = filter_var(
    $_GET['page'] ?? 1,
    FILTER_VALIDATE_INT
);

$currentPage = (
    $pageInput !== false
    && $pageInput !== null
    && $pageInput > 0
) ? $pageInput : 1;

$recordsPerPage = 10;
$totalRecords = 0;
$totalPages = 1;

$filters = [
    'search' => $search,
    'type' => $type,
    'start_date' => $startDate,
    'end_date' => $endDate,
];
        $pageTitle = 'Money Manager';
        $activePage = 'money_tracker';
        $pageClass = 'money-page';
        $additionalStyles = [
            'public/css/Money_Tracker.css?v=money-mvc-1'
        ];
        $additionalScripts = [
            'public/js/Money_Tracker.js?v=money-mvc-1'
        ];

        $transactions = [];
        $monthLabels = [];
        $monthIncome = [];
        $monthExpenses = [];
        $categoryLabels = [];
        $categoryTotals = [];
        $totalBalance = 0.0;
        $currentIncome = 0.0;
        $currentExpenses = 0.0;
        $incomeChange = 0.0;
        $expenseChange = 0.0;
        $moneyError = '';

        try {
            $totals = $this->transactionModel->getTotals($userId);
            $current = $this->transactionModel
                ->getMonthTotals($userId, 0);
            $previous = $this->transactionModel
                ->getMonthTotals($userId, 1);

            $totalIncome = (float) $totals['income'];
            $totalExpenses = (float) $totals['expenses'];
            $totalBalance = $totalIncome - $totalExpenses;

            $currentIncome = (float) $current['income'];
            $currentExpenses = (float) $current['expenses'];

            $incomeChange = $this->percentChange(
                $currentIncome,
                (float) $previous['income']
            );

            $expenseChange = $this->percentChange(
                $currentExpenses,
                (float) $previous['expenses']
            );

            $monthlyRows = $this->transactionModel
                ->getMonthlyChart($userId);

            $monthMap = [];

            foreach ($monthlyRows as $row) {
                $monthMap[$row['ym']] = $row;
            }

            for ($i = 5; $i >= 0; $i--) {
                $date = new DateTimeImmutable(
                    "first day of -{$i} months"
                );

                $key = $date->format('Y-m');

                $monthLabels[] = $date->format('M');
                $monthIncome[] = isset($monthMap[$key])
                    ? (float) $monthMap[$key]['income']
                    : 0;

                $monthExpenses[] = isset($monthMap[$key])
                    ? (float) $monthMap[$key]['expenses']
                    : 0;
            }

            $categoryRows = $this->transactionModel
                ->getExpenseCategories($userId);

            $categoryLabels = array_column(
                $categoryRows,
                'category'
            );

            $categoryTotals = array_map(
                'floatval',
                array_column($categoryRows, 'total')
            );

            $totalRecords = $this->transactionModel
    ->countByUser($userId, $filters);

$totalPages = max(
    1,
    (int) ceil($totalRecords / $recordsPerPage)
);

$currentPage = min($currentPage, $totalPages);

$offset = ($currentPage - 1) * $recordsPerPage;

$transactions = $this->transactionModel->findByUser(
    $userId,
    $filters,
    $sortOptions[$sort],
    $recordsPerPage,
    $offset
);
        } catch (Throwable $exception) {
            error_log(
                'Load Money Tracker failed: '
                . $exception->getMessage()
            );

            $moneyError =
                'Your financial records cannot be loaded at the moment.';
        }

        $flash = pull_flash();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/money/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function store(array $input): void
    {
        require_authentication();
        $this->requirePostAndValidCsrf($input);

        $data = $this->validateTransaction($input);

        if ($data === null) {
            set_flash(
                'danger',
                'Please check the transaction details.'
            );
            redirect('Money_Tracker.php');
        }

        try {
            $this->transactionModel->create(
                (int) current_user()['id'],
                $data
            );

            set_flash(
                'success',
                'Transaction added successfully.'
            );
        } catch (Throwable $exception) {
            error_log(
                'Add Money transaction failed: '
                . $exception->getMessage()
            );

            set_flash(
                'danger',
                'The transaction could not be added.'
            );
        }

        redirect('Money_Tracker.php');
    }

    public function update(array $input): void
    {
        require_authentication();
        $this->requirePostAndValidCsrf($input);

        $transactionId = filter_var(
            $input['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $data = $this->validateTransaction($input);

        if (
            $transactionId === false
            || $transactionId === null
            || $transactionId < 1
            || $data === null
        ) {
            set_flash(
                'danger',
                'Please check the transaction details.'
            );
            redirect('Money_Tracker.php');
        }

        try {
            $updated = $this->transactionModel->update(
                (int) current_user()['id'],
                $transactionId,
                $data
            );

            set_flash(
                $updated ? 'success' : 'danger',
                $updated
                    ? 'Transaction updated successfully.'
                    : 'Transaction not found or no changes were made.'
            );
        } catch (Throwable $exception) {
            error_log(
                'Update Money transaction failed: '
                . $exception->getMessage()
            );

            set_flash(
                'danger',
                'The transaction could not be updated.'
            );
        }

        redirect('Money_Tracker.php');
    }

    public function delete(array $input): void
    {
        require_authentication();
        $this->requirePostAndValidCsrf($input);

        $transactionId = filter_var(
            $input['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $transactionId === false
            || $transactionId === null
            || $transactionId < 1
        ) {
            set_flash('danger', 'Invalid transaction ID.');
            redirect('Money_Tracker.php');
        }

        try {
            $deleted = $this->transactionModel->delete(
                (int) current_user()['id'],
                $transactionId
            );

            set_flash(
                $deleted ? 'success' : 'danger',
                $deleted
                    ? 'Transaction deleted successfully.'
                    : 'Transaction not found or access denied.'
            );
        } catch (Throwable $exception) {
            error_log(
                'Delete Money transaction failed: '
                . $exception->getMessage()
            );

            set_flash(
                'danger',
                'The transaction could not be deleted.'
            );
        }

        redirect('Money_Tracker.php');
    }

    private function validateTransaction(array $input): ?array
    {
        $date = (string) ($input['transaction_date'] ?? '');
        $description = trim(
            (string) ($input['description'] ?? '')
        );
        $category = trim((string) ($input['category'] ?? ''));
        $account = trim(
            (string) ($input['account_name'] ?? '')
        );
        $type = (string) ($input['type'] ?? '');
        $amountInput = $input['amount'] ?? '';

        $parsedDate = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date
        );

        $validDate = $parsedDate !== false
            && $parsedDate->format('Y-m-d') === $date;

        if (
            !$validDate
            || $description === ''
            || strlen($description) > 120
            || $category === ''
            || strlen($category) > 80
            || $account === ''
            || strlen($account) > 80
            || !in_array($type, ['income', 'expense'], true)
            || !is_numeric($amountInput)
        ) {
            return null;
        }

        $amount = (float) $amountInput;

        if ($amount <= 0 || $amount > 9999999999.99) {
            return null;
        }

        return [
            'transaction_date' => $date,
            'description' => $description,
            'category' => $category,
            'account_name' => $account,
            'type' => $type,
            'amount' => $amount,
        ];
    }

    private function requirePostAndValidCsrf(array $input): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('Money_Tracker.php');
        }

        if (
            !valid_csrf_token(
                (string) ($input['csrf_token'] ?? '')
            )
        ) {
            set_flash(
                'danger',
                'The form session expired. Please try again.'
            );

            redirect('Money_Tracker.php');
        }
    }

    private function percentChange(
        float $current,
        float $previous
    ): float {
        if ($previous === 0.0) {
            return $current === 0.0 ? 0.0 : 100.0;
        }

        return (($current - $previous) / abs($previous)) * 100;
    }

    private function isValidOptionalDate(string $date): bool
{
    if ($date === '') {
        return true;
    }

    $parsedDate = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $date
    );

    return $parsedDate !== false
        && $parsedDate->format('Y-m-d') === $date;
}
}