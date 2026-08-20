<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Exercise.php';

final class ExerciseController
{
    private const EXERCISE_TYPES = [
        'Walking',
        'Running',
        'Cycling',
        'Swimming',
        'Gym',
        'Yoga',
        'Other',
    ];

    private Exercise $exerciseModel;

    public function __construct(?Exercise $exerciseModel = null)
    {
        $this->exerciseModel = $exerciseModel ?? new Exercise();
    }

    public function create(array $input, int $userId): array
    {
        $exercise = $this->sanitize($input);
        $errors = $this->validate($exercise);

        if ($errors !== []) {
            return $errors;
        }

        $this->exerciseModel->create($this->prepareForStorage($exercise, $userId));

        return [];
    }

    public function update(array $input, int $userId): array
    {
        $exerciseId = filter_var($input['exercise_id'] ?? null, FILTER_VALIDATE_INT);
        $exercise = $this->sanitize($input);
        $errors = $this->validate($exercise);

        if ($exerciseId === false || $exerciseId === null || $exerciseId < 1) {
            $errors['general'] = 'Invalid exercise record.';
        }

        if ($errors !== []) {
            return $errors;
        }

        $updated = $this->exerciseModel->update(
            $exerciseId,
            $userId,
            $this->prepareForStorage($exercise, $userId)
        );

        return $updated ? [] : ['general' => 'The exercise record was not found or does not belong to your account.'];
    }

    public function delete(int $exerciseId, int $userId): bool
    {
        if ($exerciseId < 1) {
            return false;
        }

        return $this->exerciseModel->delete($exerciseId, $userId);
    }

    private function prepareForStorage(array $exercise, int $userId): array
    {
        $startTime = DateTimeImmutable::createFromFormat('H:i', $exercise['start_time']);
        $endTime = DateTimeImmutable::createFromFormat('H:i', $exercise['end_time']);
        $duration = ($endTime->getTimestamp() - $startTime->getTimestamp()) / 60;

        return [
            'user_id' => $userId,
            'exercise_type' => $exercise['exercise_type'],
            'exercise_date' => $exercise['exercise_date'],
            'start_time' => $exercise['start_time'],
            'end_time' => $exercise['end_time'],
            'duration' => $duration,
            'distance' => $exercise['distance'] === '' ? null : (float) $exercise['distance'],
            'calories' => $exercise['calories'] === '' ? 0 : (int) $exercise['calories'],
        ];
    }

    public function recordsForUser(int $userId): array
    {
        return $this->exerciseModel->findByUserId($userId);
    }

    public function dashboardSummary(int $userId, string $today): array
    {
        return $this->exerciseModel->dashboardSummary($userId, $today);
    }

    public function weeklyDistance(int $userId, string $weekStart, string $weekEnd): array
    {
        return $this->exerciseModel->weeklyDistance($userId, $weekStart, $weekEnd);
    }

    public function recentActivities(int $userId): array
    {
        return $this->exerciseModel->recentActivities($userId);
    }

    public function exerciseTypes(): array
    {
        return self::EXERCISE_TYPES;
    }

    private function sanitize(array $input): array
    {
        return [
            'exercise_type' => trim((string) ($input['exercise_type'] ?? '')),
            'exercise_date' => trim((string) ($input['exercise_date'] ?? '')),
            'start_time' => trim((string) ($input['start_time'] ?? '')),
            'end_time' => trim((string) ($input['end_time'] ?? '')),
            'distance' => trim((string) ($input['distance'] ?? '')),
            'calories' => trim((string) ($input['calories'] ?? '')),
        ];
    }

    private function validate(array $exercise): array
    {
        $errors = [];

        if (!in_array($exercise['exercise_type'], self::EXERCISE_TYPES, true)) {
            $errors['exercise_type'] = 'Please select an exercise type.';
        }

        if (!$this->isValidDate($exercise['exercise_date'])) {
            $errors['exercise_date'] = 'Please enter a valid exercise date.';
        }

        if (!$this->isValidTime($exercise['start_time'])) {
            $errors['start_time'] = 'Please enter a valid start time.';
        }

        if (!$this->isValidTime($exercise['end_time'])) {
            $errors['end_time'] = 'Please enter a valid end time.';
        }

        if (!isset($errors['start_time'], $errors['end_time'])) {
            $startTime = DateTimeImmutable::createFromFormat('H:i', $exercise['start_time']);
            $endTime = DateTimeImmutable::createFromFormat('H:i', $exercise['end_time']);

            if ($endTime <= $startTime) {
                $errors['end_time'] = 'End time must be later than start time.';
            }
        }

        if ($exercise['distance'] !== '' && (!$this->isNumericValue($exercise['distance']) || (float) $exercise['distance'] < 0)) {
            $errors['distance'] = 'Distance must be a non-negative number.';
        }

        if ($exercise['calories'] !== '' && (!$this->isNumericValue($exercise['calories']) || (float) $exercise['calories'] < 0)) {
            $errors['calories'] = 'Calories must be a non-negative number.';
        }

        return $errors;
    }

    private function isValidDate(string $date): bool
    {
        $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $date);
        $dateErrors = DateTimeImmutable::getLastErrors();

        return $parsedDate !== false
            && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
            && $parsedDate->format('Y-m-d') === $date;
    }

    private function isValidTime(string $time): bool
    {
        $parsedTime = DateTimeImmutable::createFromFormat('H:i', $time);

        return $parsedTime !== false && $parsedTime->format('H:i') === $time;
    }

    private function isNumericValue(string $value): bool
    {
        return is_numeric($value) && is_finite((float) $value);
    }
}
