<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/Habit.php';

final class HabitController
{
    private const CATEGORIES = [
        'Health & Fitness',
        'Mind & Mental Health',
        'Finance',
        'Career & Study',
        'Household/Chores',
    ];
    private const FREQUENCIES = ['daily', 'weekdays', 'weekends', 'specific_days'];
    private const DAYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
    private const STATUSES = ['In Progress', 'Completed', 'Failed'];

    private Habit $habitModel;

    public function __construct(?Habit $habitModel = null)
    {
        $this->habitModel = $habitModel ?? new Habit();
    }

    public function index(int $userId): void
    {
        $habits = [];
        $weeklyProgress = ['total' => 0, 'completed' => 0];
        $userMessage = '';

        try {
            $this->habitModel->initializeTodayLogs($userId);
            $habits = $this->habitModel->findByUser($userId);
            $weeklyProgress = $this->habitModel->weeklyProgress($userId);
        } catch (Throwable $exception) {
            error_log('Load Habit Tracker failed: ' . $exception->getMessage());
            $userMessage = 'Your habits cannot be loaded at the moment. Please try again later.';
        }

        $this->render([
            'pageTitle' => 'Habit Tracker',
            'activePage' => 'habit',
            'pageClass' => 'habit-page',
            'additionalStyles' => ['public/css/habit.css?v=habit-integrated-1'],
            'additionalScripts' => ['public/js/habit.js?v=habit-integrated-1'],
            'habits' => $habits,
            'weeklyProgress' => $weeklyProgress,
            'categories' => self::CATEGORIES,
            'frequencies' => self::FREQUENCIES,
            'csrfToken' => csrf_token(),
            'flash' => pull_flash(),
            'userMessage' => $userMessage,
        ]);
    }

    public function handlePost(int $userId): void
    {
        $action = (string) ($_POST['action_type'] ?? '');
        $jsonAction = in_array($action, ['delete', 'update_status'], true);

        if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
            $message = 'The form session expired. Please refresh and try again.';
            $jsonAction ? $this->sendJson(false, $message, 419) : $this->redirectWithError($message);
        }

        try {
            switch ($action) {
                case 'create':
                    [$values, $errors] = $this->validateHabit($_POST);
                    if ($errors !== []) {
                        $this->redirectWithError(implode(' ', $errors));
                    }
                    $this->habitModel->create($userId, $values);
                    set_flash('success', 'Habit created successfully.');
                    redirect('habit.php#habit-section');
                    break;

                case 'update':
                    $habitId = $this->habitIdFromPost();
                    [$values, $errors] = $this->validateHabit($_POST);
                    if ($errors !== []) {
                        $this->redirectWithError(implode(' ', $errors));
                    }
                    $updated = $this->habitModel->update($habitId, $userId, $values);
                    set_flash(
                        $updated ? 'success' : 'danger',
                        $updated
                            ? 'Habit updated successfully.'
                            : 'The habit was not found or does not belong to your account.'
                    );
                    redirect('habit.php#all-habit-section');
                    break;

                case 'delete':
                    $deleted = $this->habitModel->delete($this->habitIdFromPost(), $userId);
                    $this->sendJson(
                        $deleted,
                        $deleted
                            ? 'Habit deleted successfully.'
                            : 'The habit was not found or does not belong to your account.',
                        $deleted ? 200 : 404
                    );
                    break;

                case 'update_status':
                    $status = (string) ($_POST['status'] ?? '');
                    if (!in_array($status, self::STATUSES, true)) {
                        $this->sendJson(false, 'Invalid habit status.', 422);
                    }
                    $updated = $this->habitModel->updateTodayStatus(
                        $this->habitIdFromPost(),
                        $userId,
                        $status
                    );
                    $this->sendJson(
                        $updated,
                        $updated
                            ? 'Habit status updated successfully.'
                            : 'The habit was not found or does not belong to your account.',
                        $updated ? 200 : 404
                    );
                    break;

                default:
                    $jsonAction
                        ? $this->sendJson(false, 'Invalid Habit Tracker action.', 400)
                        : $this->redirectWithError('Invalid Habit Tracker action.');
            }
        } catch (Throwable $exception) {
            error_log('Habit Tracker action failed: ' . $exception->getMessage());
            $message = 'The Habit Tracker could not complete that action. Please try again.';
            $jsonAction ? $this->sendJson(false, $message, 500) : $this->redirectWithError($message);
        }
    }

    private function validateHabit(array $input): array
    {
        $selectedDays = $input['days'] ?? [];
        if (!is_array($selectedDays)) {
            $selectedDays = [];
        }
        $selectedDays = array_values(array_intersect(self::DAYS, $selectedDays));

        $values = [
            'habit_name' => trim((string) ($input['habit_name'] ?? '')),
            'category' => trim((string) ($input['category'] ?? '')),
            'target_value' => (float) ($input['target_value'] ?? 0),
            'unit' => trim((string) ($input['unit'] ?? '')),
            'frequency' => (string) ($input['frequency'] ?? ''),
            'selected_days' => implode(',', $selectedDays),
            'habit_time' => (string) ($input['habit_time'] ?? ''),
        ];
        $errors = [];

        if ($this->textLength($values['habit_name']) < 3 || $this->textLength($values['habit_name']) > 120) {
            $errors[] = 'Habit name must contain between 3 and 120 characters.';
        }
        if (!in_array($values['category'], self::CATEGORIES, true)) {
            $errors[] = 'Please choose a valid category.';
        }
        if ($values['target_value'] <= 0 || $values['target_value'] > 999999.99) {
            $errors[] = 'Target value must be greater than zero.';
        }
        if ($this->textLength($values['unit']) < 1 || $this->textLength($values['unit']) > 50) {
            $errors[] = 'Unit must contain between 1 and 50 characters.';
        }
        if (!in_array($values['frequency'], self::FREQUENCIES, true)) {
            $errors[] = 'Please choose a valid frequency.';
        }
        if ($values['frequency'] === 'specific_days' && $selectedDays === []) {
            $errors[] = 'Please select at least one day.';
        }

        $time = DateTimeImmutable::createFromFormat('!H:i', $values['habit_time']);
        if ($time === false || $time->format('H:i') !== $values['habit_time']) {
            $errors[] = 'Please enter a valid reminder time.';
        }

        return [$values, $errors];
    }

    private function habitIdFromPost(): int
    {
        $habitId = filter_var($_POST['habit_id'] ?? null, FILTER_VALIDATE_INT);
        if ($habitId === false || $habitId === null || $habitId < 1) {
            throw new InvalidArgumentException('Invalid habit ID.');
        }

        return $habitId;
    }

    private function redirectWithError(string $message): never
    {
        set_flash('danger', $message);
        redirect('habit.php#habit-section');
    }

    private function sendJson(bool $success, string $message, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => $success, 'message' => $message]);
        exit;
    }

    private function textLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    private function render(array $data): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/habit/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
