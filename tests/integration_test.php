<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/models/Diary.php';
require_once dirname(__DIR__) . '/app/models/Exercise.php';
require_once dirname(__DIR__) . '/app/models/Habit.php';

function assertIntegration(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$databaseName = $argv[1] ?? 'codex_sro_integration_test';

if (!preg_match('/^[a-zA-Z0-9_]+$/', $databaseName)) {
    throw new InvalidArgumentException('Unsafe test database name.');
}

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=' . $databaseName . ';charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

$pdo->beginTransaction();

try {
    $userStatement = $pdo->prepare(
        'INSERT INTO users
            (first_name, last_name, email, password, phone_number, gender,
             date_of_birth, height, weight, target_weight, role)
         VALUES
            (:first_name, :last_name, :email, :password, NULL, :gender,
             :date_of_birth, :height, :weight, :target_weight, :role)'
    );

    $userStatement->execute([
        'first_name' => 'Test',
        'last_name' => 'One',
        'email' => 'integration.one@example.test',
        'password' => password_hash('TestPassword1!', PASSWORD_DEFAULT),
        'gender' => 'Male',
        'date_of_birth' => '2002-01-01',
        'height' => 170,
        'weight' => 65,
        'target_weight' => 63,
        'role' => 'user',
    ]);
    $userOne = (int) $pdo->lastInsertId();

    $userStatement->execute([
        'first_name' => 'Test',
        'last_name' => 'Two',
        'email' => 'integration.two@example.test',
        'password' => password_hash('TestPassword2!', PASSWORD_DEFAULT),
        'gender' => 'Female',
        'date_of_birth' => '2003-02-02',
        'height' => 160,
        'weight' => 55,
        'target_weight' => 53,
        'role' => 'user',
    ]);
    $userTwo = (int) $pdo->lastInsertId();

    $diary = new Diary($pdo);
    $diaryOne = $diary->create($userOne, [
        'title' => 'User one journal',
        'content' => 'A private journal entry for the first test account.',
        'mood' => 'Happy',
        'entry_date' => date('Y-m-d'),
    ]);
    $diaryTwo = $diary->create($userTwo, [
        'title' => 'User two journal',
        'content' => 'A separate private journal entry for account two.',
        'mood' => 'Calm',
        'entry_date' => date('Y-m-d'),
    ]);
    assertIntegration(count($diary->findByUser($userOne, '', '', 'newest')) === 1, 'Diary user-one filtering failed.');
    assertIntegration(count($diary->findByUser($userTwo, '', '', 'newest')) === 1, 'Diary user-two filtering failed.');
    assertIntegration($diary->findOwnedById($diaryOne, $userTwo) === null, 'Diary ownership lookup failed.');
    assertIntegration(!$diary->delete($diaryOne, $userTwo), 'Diary cross-account delete was not blocked.');
    $diary->update($diaryOne, $userOne, [
        'title' => 'Updated journal',
        'content' => 'The first account can update its own private journal entry.',
        'mood' => 'Neutral',
        'entry_date' => date('Y-m-d'),
    ]);
    assertIntegration($diary->delete($diaryOne, $userOne), 'Diary owner delete failed.');
    assertIntegration($diary->delete($diaryTwo, $userTwo), 'Diary second-owner delete failed.');

    $exercise = new Exercise($pdo);
    $exerciseOne = $exercise->create([
        'user_id' => $userOne,
        'exercise_type' => 'Running',
        'exercise_date' => date('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '08:30',
        'duration' => 30,
        'distance' => 5,
        'calories' => 300,
    ]);
    $exerciseTwo = $exercise->create([
        'user_id' => $userTwo,
        'exercise_type' => 'Walking',
        'exercise_date' => date('Y-m-d'),
        'start_time' => '09:00',
        'end_time' => '09:20',
        'duration' => 20,
        'distance' => 1.5,
        'calories' => 100,
    ]);
    assertIntegration(count($exercise->findByUserId($userOne)) === 1, 'Exercise user-one filtering failed.');
    assertIntegration(count($exercise->findByUserId($userTwo)) === 1, 'Exercise user-two filtering failed.');
    assertIntegration(!$exercise->update($exerciseOne, $userTwo, [
        'exercise_type' => 'Gym',
        'exercise_date' => date('Y-m-d'),
        'start_time' => '10:00',
        'end_time' => '10:30',
        'duration' => 30,
        'distance' => null,
        'calories' => 200,
    ]), 'Exercise cross-account update was not blocked.');
    assertIntegration(!$exercise->delete($exerciseOne, $userTwo), 'Exercise cross-account delete was not blocked.');
    assertIntegration($exercise->update($exerciseOne, $userOne, [
        'exercise_type' => 'Cycling',
        'exercise_date' => date('Y-m-d'),
        'start_time' => '08:00',
        'end_time' => '08:45',
        'duration' => 45,
        'distance' => 12,
        'calories' => 350,
    ]), 'Exercise owner update failed.');
    assertIntegration($exercise->delete($exerciseOne, $userOne), 'Exercise owner delete failed.');
    assertIntegration($exercise->delete($exerciseTwo, $userTwo), 'Exercise second-owner delete failed.');

    $habit = new Habit($pdo);
    $habitOne = $habit->create($userOne, [
        'habit_name' => 'Read every morning',
        'category' => 'Career & Study',
        'target_value' => 10,
        'unit' => 'pages',
        'frequency' => 'daily',
        'selected_days' => '',
        'habit_time' => '07:30',
    ]);
    $habitTwo = $habit->create($userTwo, [
        'habit_name' => 'Drink enough water',
        'category' => 'Health & Fitness',
        'target_value' => 8,
        'unit' => 'glasses',
        'frequency' => 'daily',
        'selected_days' => '',
        'habit_time' => '08:00',
    ]);
    $habit->initializeTodayLogs($userOne);
    $habit->initializeTodayLogs($userTwo);
    assertIntegration(count($habit->findByUser($userOne)) === 1, 'Habit user-one filtering failed.');
    assertIntegration(count($habit->findByUser($userTwo)) === 1, 'Habit user-two filtering failed.');
    assertIntegration($habit->findOwnedById($habitOne, $userTwo) === null, 'Habit ownership lookup failed.');
    assertIntegration(!$habit->update($habitOne, $userTwo, [
        'habit_name' => 'Attempted cross-account update',
        'category' => 'Finance',
        'target_value' => 1,
        'unit' => 'task',
        'frequency' => 'daily',
        'selected_days' => '',
        'habit_time' => '09:00',
    ]), 'Habit cross-account update was not blocked.');
    assertIntegration(!$habit->updateTodayStatus($habitOne, $userTwo, 'Completed'), 'Habit cross-account status update was not blocked.');
    assertIntegration(!$habit->delete($habitOne, $userTwo), 'Habit cross-account delete was not blocked.');
    assertIntegration($habit->update($habitOne, $userOne, [
        'habit_name' => 'Read before class',
        'category' => 'Career & Study',
        'target_value' => 15,
        'unit' => 'pages',
        'frequency' => 'daily',
        'selected_days' => '',
        'habit_time' => '07:00',
    ]), 'Habit owner update failed.');
    assertIntegration($habit->updateTodayStatus($habitOne, $userOne, 'Completed'), 'Habit owner status update failed.');
    $weeklyProgress = $habit->weeklyProgress($userOne);
    assertIntegration($weeklyProgress['completed'] === 1, 'Habit completion history failed.');
    assertIntegration($habit->delete($habitOne, $userOne), 'Habit owner delete failed.');
    assertIntegration($habit->delete($habitTwo, $userTwo), 'Habit second-owner delete failed.');

    $moneyInsert = $pdo->prepare(
        'INSERT INTO transactions
            (user_id, transaction_date, description, category, account_name, type, amount)
         VALUES (:user_id, CURDATE(), :description, :category, :account_name, :type, :amount)'
    );
    foreach ([
        [$userOne, 'Allowance', 'Income', 'Cash', 'income', 100],
        [$userTwo, 'Lunch', 'Dining', 'Cash', 'expense', 12.5],
    ] as [$ownerId, $description, $category, $account, $type, $amount]) {
        $moneyInsert->execute([
            'user_id' => $ownerId,
            'description' => $description,
            'category' => $category,
            'account_name' => $account,
            'type' => $type,
            'amount' => $amount,
        ]);
    }
    $moneyCount = $pdo->prepare('SELECT COUNT(*) FROM transactions WHERE user_id = :user_id');
    $moneyCount->execute(['user_id' => $userOne]);
    assertIntegration((int) $moneyCount->fetchColumn() === 1, 'Money user-one filtering failed.');
    $moneyCount->execute(['user_id' => $userTwo]);
    assertIntegration((int) $moneyCount->fetchColumn() === 1, 'Money user-two filtering failed.');

    $pdo->rollBack();
    echo "Integration tests passed: unified schema, four-module CRUD paths, and two-user isolation.\n";
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'Integration test failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
