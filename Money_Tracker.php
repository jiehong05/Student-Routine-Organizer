<?php

declare(strict_types=1);

require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/config/database.php';

require_authentication();

$currentUser = current_user();
$userId = (int) $currentUser['id'];
$pdo = Database::connection();
$pageTitle = 'Money Manager';
$activePage = 'money_tracker';
$pageClass = 'money-page';
$additionalStyles = ['public/css/Money_Tracker.css?v=money-integrated-1'];

function money(float $value): string
{
    return '$' . number_format($value, 2);
}

function percentChange(float $current, float $previous): float
{
    if ($previous == 0.0) {
        return $current == 0.0 ? 0.0 : 100.0;
    }
    return (($current - $previous) / abs($previous)) * 100;
}

$totalIncome = 0.0;
$totalExpenses = 0.0;
$totalBalance = 0.0;
$currentIncome = 0.0;
$currentExpenses = 0.0;
$incomeChange = 0.0;
$expenseChange = 0.0;
$monthlyRows = [];
$categoryRows = [];
$transactions = [];
$moneyError = '';

try {
    $totalStatement = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income,
            COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expenses
         FROM transactions
         WHERE user_id = :user_id"
    );
    $totalStatement->execute(['user_id' => $userId]);
    $totals = $totalStatement->fetch();
    $totalIncome = (float) ($totals['income'] ?? 0);
    $totalExpenses = (float) ($totals['expenses'] ?? 0);
    $totalBalance = $totalIncome - $totalExpenses;

    $currentMonthStmt = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income,
            COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expenses
         FROM transactions
         WHERE user_id = :user_id
           AND YEAR(transaction_date) = YEAR(CURDATE())
           AND MONTH(transaction_date) = MONTH(CURDATE())"
    );
    $currentMonthStmt->execute(['user_id' => $userId]);
    $currentMonth = $currentMonthStmt->fetch();

    $previousMonthStmt = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income,
            COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expenses
         FROM transactions
         WHERE user_id = :user_id
           AND YEAR(transaction_date) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))
           AND MONTH(transaction_date) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))"
    );
    $previousMonthStmt->execute(['user_id' => $userId]);
    $previousMonth = $previousMonthStmt->fetch();

    $currentIncome = (float) ($currentMonth['income'] ?? 0);
    $currentExpenses = (float) ($currentMonth['expenses'] ?? 0);
    $incomeChange = percentChange($currentIncome, (float) ($previousMonth['income'] ?? 0));
    $expenseChange = percentChange($currentExpenses, (float) ($previousMonth['expenses'] ?? 0));

    $monthlyStmt = $pdo->prepare(
        "SELECT
            DATE_FORMAT(transaction_date, '%Y-%m') AS ym,
            DATE_FORMAT(transaction_date, '%b') AS label,
            SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) AS income,
            SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) AS expenses
         FROM transactions
         WHERE user_id = :user_id
           AND transaction_date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')
         GROUP BY ym, label
         ORDER BY ym"
    );
    $monthlyStmt->execute(['user_id' => $userId]);
    $monthlyRows = $monthlyStmt->fetchAll();

    $categoryStmt = $pdo->prepare(
        "SELECT category, SUM(amount) AS total
         FROM transactions
         WHERE user_id = :user_id
           AND type = 'expense'
           AND YEAR(transaction_date) = YEAR(CURDATE())
           AND MONTH(transaction_date) = MONTH(CURDATE())
         GROUP BY category
         ORDER BY total DESC"
    );
    $categoryStmt->execute(['user_id' => $userId]);
    $categoryRows = $categoryStmt->fetchAll();

    $transactionStmt = $pdo->prepare(
        'SELECT id, transaction_date, description, category, account_name, type, amount
         FROM transactions
         WHERE user_id = :user_id
         ORDER BY transaction_date DESC, id DESC'
    );
    $transactionStmt->execute(['user_id' => $userId]);
    $transactions = $transactionStmt->fetchAll();
} catch (Throwable $exception) {
    error_log('Load Money Tracker failed: ' . $exception->getMessage());
    $moneyError = 'Your financial records cannot be loaded at the moment. Please run the final database migration or try again later.';
}

// Ensure all 6 months appear, including months with no transactions
$monthMap = [];
foreach ($monthlyRows as $row) {
    $monthMap[$row['ym']] = $row;
}
$monthLabels = [];
$monthIncome = [];
$monthExpenses = [];
for ($i = 5; $i >= 0; $i--) {
    $dt = new DateTime('first day of this month');
    if ($i > 0) $dt->modify("-$i months");
    $ym = $dt->format('Y-m');
    $monthLabels[] = $dt->format('M');
    $monthIncome[] = isset($monthMap[$ym]) ? (float)$monthMap[$ym]['income'] : 0;
    $monthExpenses[] = isset($monthMap[$ym]) ? (float)$monthMap[$ym]['expenses'] : 0;
}

$categoryLabels = array_column($categoryRows, 'category');
$categoryTotals = array_map('floatval', array_column($categoryRows, 'total'));
$flash = pull_flash();

require_once __DIR__ . '/app/views/layouts/header.php';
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
                    <h2><?= money($totalBalance) ?></h2>
                </div>
                <div class="summary-side blue">
                    <div class="summary-icon">▣</div>
                    <span class="trend up">▲ Net</span>
                </div>
            </article>

            <article class="summary-card">
                <div>
                    <p>Total Income (This Month)</p>
                    <h2><?= money($currentIncome) ?></h2>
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
                    <h2><?= money($currentExpenses) ?></h2>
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
                <h3>Recent Transactions</h3>
                <div class="toolbar-actions">
                    <select id="typeFilter" class="control">
                        <option value="all">All types</option>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                    <input id="searchInput" class="control search" type="search" placeholder="Search">
                    <button class="primary-btn" id="openAddModal">＋ Add Transaction</button>
                </div>
            </div>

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
                        <?php foreach ($transactions as $t): ?>
                            <tr data-type="<?= htmlspecialchars($t['type']) ?>">
                                <td><?= date('M d, Y', strtotime($t['transaction_date'])) ?></td>
                                <td><?= htmlspecialchars($t['description']) ?></td>
                                <td><?= htmlspecialchars($t['category']) ?></td>
                                <td><?= htmlspecialchars($t['account_name']) ?></td>
                                <td class="amount <?= $t['type'] === 'income' ? 'income' : 'expense' ?>">
                                    <?= $t['type'] === 'income' ? '+' : '-' ?><?= money((float)$t['amount']) ?>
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
                <div id="emptyState" class="empty-state">No transactions found.</div>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.dashboardData = <?= json_encode([
                                    'months' => $monthLabels,
                                    'income' => $monthIncome,
                                    'expenses' => $monthExpenses,
                                    'categories' => $categoryLabels,
                                    'categoryTotals' => $categoryTotals,
                                ], JSON_UNESCAPED_SLASHES) ?>;
    </script>
    <script src="public/js/Money_Tracker.js"></script>
    
<?php
require_once __DIR__ . '/app/views/layouts/footer.php';
?>
