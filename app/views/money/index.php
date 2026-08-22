<?php

/** @var string $moneyError */
/** @var array|null $flash */
/** @var float $totalBalance */
/** @var float $currentIncome */
/** @var float $currentExpenses */
/** @var float $incomeChange */
/** @var float $expenseChange */
/** @var array $transactions */
/** @var array $monthLabels */
/** @var array $monthIncome */
/** @var array $monthExpenses */
/** @var array $categoryLabels */
/** @var array $categoryTotals */
/** @var array $filters */
/** @var string $sort */
/** @var string $filterError */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var int $totalRecords */

$formatMoney = static function (float $value): string {
    return '$' . number_format($value, 2);
};

?>
<?php if ($filterError !== ''): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars(
            $filterError,
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </div>
<?php endif; ?>
?>

    <div class="page-shell">
        <div class="money-page-title">
            <h1>My Financial Dashboard</h1>
        </div>
        <?php if ($moneyError !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($moneyError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash['message'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <section class="summary-grid">
            <article class="summary-card">
                <div>
                    <p>Total Balance</p>
                    <h2><?= $formatMoney($totalBalance) ?></h2>
                </div>
                <div class="summary-side blue">
                    <div class="summary-icon">▣</div>
                    <span class="trend up">▲ Net</span>
                </div>
            </article>

            <article class="summary-card">
                <div>
                    <p>Total Income (This Month)</p>
                    <h2><?= $formatMoney($currentIncome) ?></h2>
                </div>
                <div class="summary-side green">
                    <div class="summary-icon">$</div>
                    <span class="trend <?= $incomeChange >= 0 ? 'up' : 'down' ?>">
                        <?= $incomeChange >= 0 ? '▲' : '▼' ?> <?= number_format(abs($incomeChange), 2) ?>%
                    </span>
                </div>
            </article>

            <article class="summary-card">
                <div>
                    <p>Total Expenses (This Month)</p>
                    <h2><?= $formatMoney($currentExpenses) ?></h2>
                </div>
                <div class="summary-side orange">
                    <div class="summary-icon">▤</div>
                    <span class="trend <?= $expenseChange <= 0 ? 'up' : 'down' ?>">
                        <?= $expenseChange <= 0 ? '▲' : '▼' ?> <?= number_format(abs($expenseChange), 2) ?>%
                    </span>
                </div>
            </article>
        </section>

        <section class="charts-grid">
            <article class="panel chart-panel">
                <div class="panel-heading">
                    <h3>Monthly Income vs. Expenses</h3>
                    <div class="mini-controls">
                        <span class="pill active">Income</span>
                        <!-- <span class="pill">6 months</span> -->
                    </div>
                </div>
                <div class="chart-wrap line-wrap"><canvas id="incomeExpenseChart"></canvas></div>
            </article>

            <article class="panel breakdown-panel">
                <div class="panel-heading">
                    <h3>Expenses Breakdown by Category</h3>
                </div>
                <div class="breakdown-content">
                    <div class="chart-wrap pie-wrap"><canvas id="expenseChart"></canvas></div>
                    <div class="category-list" id="categoryList"></div>
                </div>
            </article>
        </section>

        <section class="panel transactions-panel">
            <div class="transactions-toolbar">
    <div>
        <h3>Transactions</h3>

        <p class="transaction-count">
            <?= number_format($totalRecords) ?>
            transaction<?= $totalRecords === 1 ? '' : 's' ?> found
        </p>
    </div>

    <button
        class="primary-btn"
        id="openAddModal"
        type="button"
    >
        ＋ Add Transaction
    </button>
</div>

<form
    action="Money_Tracker.php"
    method="GET"
    class="transaction-filters"
>
    <label>
        Search
        <input
            class="control"
            type="search"
            name="search"
            placeholder="Description, category or account"
            value="<?= htmlspecialchars(
                $filters['search'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >
    </label>

    <label>
        Type
        <select name="type" class="control">
            <option
                value="all"
                <?= $filters['type'] === 'all' ? 'selected' : '' ?>
            >
                All types
            </option>

            <option
                value="income"
                <?= $filters['type'] === 'income' ? 'selected' : '' ?>
            >
                Income
            </option>

            <option
                value="expense"
                <?= $filters['type'] === 'expense' ? 'selected' : '' ?>
            >
                Expense
            </option>
        </select>
    </label>

    <label>
        Start date
        <input
            class="control"
            type="date"
            name="start_date"
            value="<?= htmlspecialchars(
                $filters['start_date'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >
    </label>

    <label>
        End date
        <input
            class="control"
            type="date"
            name="end_date"
            value="<?= htmlspecialchars(
                $filters['end_date'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >
    </label>

    <label>
        Sort by
        <select name="sort" class="control">
            <option
                value="date_desc"
                <?= $sort === 'date_desc' ? 'selected' : '' ?>
            >
                Newest first
            </option>

            <option
                value="date_asc"
                <?= $sort === 'date_asc' ? 'selected' : '' ?>
            >
                Oldest first
            </option>

            <option
                value="amount_desc"
                <?= $sort === 'amount_desc' ? 'selected' : '' ?>
            >
                Highest amount
            </option>

            <option
                value="amount_asc"
                <?= $sort === 'amount_asc' ? 'selected' : '' ?>
            >
                Lowest amount
            </option>
        </select>
    </label>

    <div class="filter-buttons">
        <button class="primary-btn" type="submit">
            Apply
        </button>

        <a
            class="secondary-btn reset-filter"
            href="Money_Tracker.php"
        >
            Reset
        </a>
    </div>
</form>

            <div class="table-scroll">
                <table id="transactionTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Account</th>
                            <th>Amount</th>
                            <th class="actions-col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($transactions === []): ?>
    <tr>
        <td colspan="6" class="empty-table-row">
            <strong>No transactions found.</strong>

            <span>
                Try changing the filters or add a new transaction.
            </span>
        </td>
    </tr>
<?php endif; ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr data-type="<?= htmlspecialchars($t['type']) ?>">
                                <td><?= date('M d, Y', strtotime($t['transaction_date'])) ?></td>
                                <td><?= htmlspecialchars($t['description']) ?></td>
                                <td><?= htmlspecialchars($t['category']) ?></td>
                                <td><?= htmlspecialchars($t['account_name']) ?></td>
                                <td class="amount <?= $t['type'] === 'income' ? 'income' : 'expense' ?>">
                                    <?= $t['type'] === 'income' ? '+' : '-' ?><?= $formatMoney((float) $t['amount']) ?>
                                </td>
                                <td class="row-actions">
                                    <button class="small-btn edit-btn"
                                        data-id="<?= (int)$t['id'] ?>"
                                        data-date="<?= htmlspecialchars($t['transaction_date']) ?>"
                                        data-description="<?= htmlspecialchars($t['description'], ENT_QUOTES) ?>"
                                        data-category="<?= htmlspecialchars($t['category'], ENT_QUOTES) ?>"
                                        data-account="<?= htmlspecialchars($t['account_name'], ENT_QUOTES) ?>"
                                        data-type="<?= htmlspecialchars($t['type']) ?>"
                                        data-amount="<?= htmlspecialchars($t['amount']) ?>">✎ Edit</button>
                                    <form action="delete_transaction.php" method="POST" onsubmit="return confirm('Delete this transaction?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                        <button class="small-btn delete-btn" type="submit">🗑 Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php if ($totalPages > 1): ?>
    <?php
    $paginationParameters = [
        'search' => $filters['search'],
        'type' => $filters['type'],
        'start_date' => $filters['start_date'],
        'end_date' => $filters['end_date'],
        'sort' => $sort,
    ];

    $pageUrl = static function (int $page) use (
        $paginationParameters
    ): string {
        return 'Money_Tracker.php?' . http_build_query([
            ...$paginationParameters,
            'page' => $page,
        ]);
    };
    ?>

    <nav
        class="pagination"
        aria-label="Transaction pages"
    >
        <?php if ($currentPage > 1): ?>
            <a
                class="page-link"
                href="<?= htmlspecialchars(
                    $pageUrl($currentPage - 1),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >
                Previous
            </a>
        <?php else: ?>
            <span class="page-link disabled">
                Previous
            </span>
        <?php endif; ?>

        <?php for ($page = 1; $page <= $totalPages; $page++): ?>
            <a
                class="page-link <?= $page === $currentPage
                    ? 'active'
                    : '' ?>"
                href="<?= htmlspecialchars(
                    $pageUrl($page),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                <?= $page === $currentPage
                    ? 'aria-current="page"'
                    : '' ?>
            >
                <?= $page ?>
            </a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a
                class="page-link"
                href="<?= htmlspecialchars(
                    $pageUrl($currentPage + 1),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >
                Next
            </a>
        <?php else: ?>
            <span class="page-link disabled">
                Next
            </span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Add transaction modal -->
    <div class="modal" id="addModal" aria-hidden="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Add Transaction</h3>
                <button class="close-btn" data-close="addModal">×</button>
            </div>
            <form action="add_transaction.php" method="POST" class="transaction-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                <label>Date<input type="date" name="transaction_date" value="<?= date('Y-m-d') ?>" required></label>
                <label>Description<input type="text" name="description" placeholder="e.g. Salary" required maxlength="120"></label>
                <label>
                    Category
                    <select name="category" id="addCategory" required>
                        <option value="" selected disabled>Select Category</option>
                        <option value="Salary">Salary</option>
                        <option value="Groceries">Groceries</option>
                        <option value="Housing">Housing</option>
                        <option value="Transportation">Transportation</option>
                        <option value="Dining">Dining</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Shopping">Shopping</option>
                        <option value="Utilities">Utilities</option>
                        <option value="Others">Others</option>
                    </select>
                </label>

                <label>
                    Account
                    <select name="account_name" required>
                        <option value="" selected disabled>Select Account</option>
                        <option value="Cash">Cash</option>
                        <option value="Main Bank">Main Bank</option>
                        <option value="Maybank">Maybank</option>
                        <option value="CIMB">CIMB</option>
                        <option value="Public Bank">Public Bank</option>
                        <option value="Debit Card">Debit Card</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="Touch 'n Go eWallet">Touch 'n Go eWallet</option>
                        <option value="Others">Others</option>
                    </select>
                </label>
                <label>
                    Type
                    <select name="type" id="addType" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </label>
                <label>Amount<input type="number" name="amount" min="0.01" step="0.01" placeholder="0.00" required></label>
                <div class="form-actions">
                    <button type="button" class="secondary-btn" data-close="addModal">Cancel</button>
                    <button type="submit" class="primary-btn">Save Transaction</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit transaction modal -->
    <div class="modal" id="editModal" aria-hidden="true">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Edit Transaction</h3>
                <button class="close-btn" data-close="editModal">×</button>
            </div>
            <form action="update_transaction.php" method="POST" class="transaction-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" id="editId">
                <label>Date<input type="date" name="transaction_date" id="editDate" required></label>
                <label>Description<input type="text" name="description" id="editDescription" required maxlength="120"></label>
                <label>
                    Category
                    <select name="category" id="editCategory" required>
                        <option value="" selected disabled>Select Category</option>
                        <option value="Salary">Salary</option>
                        <option value="Groceries">Groceries</option>
                        <option value="Housing">Housing</option>
                        <option value="Transportation">Transportation</option>
                        <option value="Dining">Dining</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Shopping">Shopping</option>
                        <option value="Utilities">Utilities</option>
                        <option value="Others">Others</option>
                    </select>
                </label>

                <label>
                    Account
                    <select name="account_name" id="editAccount" required>
                        <option value="" selected disabled>Select Account</option>
                        <option value="Cash">Cash</option>
                        <option value="Main Bank">Main Bank</option>
                        <option value="Maybank">Maybank</option>
                        <option value="CIMB">CIMB</option>
                        <option value="Public Bank">Public Bank</option>
                        <option value="Debit Card">Debit Card</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="Touch 'n Go eWallet">Touch 'n Go eWallet</option>
                        <option value="Others">Others</option>
                    </select>
                </label>
                <label>Type
                    <select name="type" id="editType" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </label>
                <label>Amount<input type="number" name="amount" id="editAmount" min="0.01" step="0.01" required></label>
                <div class="form-actions">
                    <button type="button" class="secondary-btn" data-close="editModal">Cancel</button>
                    <button type="submit" class="primary-btn">Update Transaction</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.dashboardData = <?= json_encode(
                                    [
                                        'months' => $monthLabels,
                                        'income' => $monthIncome,
                                        'expenses' => $monthExpenses,
                                        'categories' => $categoryLabels,
                                        'categoryTotals' => $categoryTotals,
                                    ],
                                    JSON_UNESCAPED_SLASHES
                                        | JSON_HEX_TAG
                                        | JSON_HEX_AMP
                                        | JSON_HEX_APOS
                                        | JSON_HEX_QUOT
                                ) ?>;
    </script>