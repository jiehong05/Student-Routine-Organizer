<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/Diary.php';

final class DiaryController
{
    private const MOODS = ['Happy', 'Calm', 'Neutral', 'Sad', 'Stressed'];
    private const SORT_OPTIONS = ['newest', 'oldest', 'updated'];

    private Diary $diaryModel;

    public function __construct(?Diary $diaryModel = null)
    {
        $this->diaryModel = $diaryModel ?? new Diary();
    }

    public function index(int $userId): void
    {
        $searchTerm = trim((string) ($_GET['q'] ?? ''));
        $moodFilter = (string) ($_GET['mood'] ?? '');
        $sortOrder = $this->resolveSortOrder();
        $entries = [];
        $userMessage = '';

        if ($this->textLength($searchTerm) > 100) {
            $searchTerm = function_exists('mb_substr')
                ? mb_substr($searchTerm, 0, 100)
                : substr($searchTerm, 0, 100);
        }

        if (!in_array($moodFilter, self::MOODS, true)) {
            $moodFilter = '';
        }

        try {
            $entries = $this->diaryModel->findByUser(
                $userId,
                $searchTerm,
                $moodFilter,
                $sortOrder
            );
        } catch (Throwable $exception) {
            error_log('Load Diary entries failed: ' . $exception->getMessage());
            $userMessage = 'Your diary entries cannot be loaded at the moment. Please try again later.';
        }

        $this->render('index', [
            'pageTitle' => 'Diary Journal',
            'activePage' => 'diary',
            'pageClass' => 'diary-page',
            'entries' => $entries,
            'searchTerm' => $searchTerm,
            'moodFilter' => $moodFilter,
            'sortOrder' => $sortOrder,
            'moods' => self::MOODS,
            'flash' => pull_flash(),
            'userMessage' => $userMessage,
        ]);
    }

    public function create(int $userId): void
    {
        $values = [
            'title' => '',
            'content' => '',
            'mood' => 'Neutral',
            'entry_date' => date('Y-m-d'),
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$values, $errors] = $this->validateEntry($_POST);

            if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
                $errors['general'] = 'The form session expired. Please refresh and submit again.';
            }

            if ($errors === []) {
                try {
                    $this->diaryModel->create($userId, $values);
                    set_flash('success', 'Diary entry created successfully.');
                    redirect('diary.php');
                } catch (Throwable $exception) {
                    error_log('Create Diary entry failed: ' . $exception->getMessage());
                    $errors['general'] = 'The diary entry could not be saved. Please try again later.';
                }
            }
        }

        $this->renderForm(
            'Create Diary Entry',
            'Save Entry',
            'diary.php?action=create',
            $values,
            $errors
        );
    }

    public function edit(int $entryId, int $userId): void
    {
        $entry = $this->loadOwnedEntry($entryId, $userId);

        if ($entry === null) {
            return;
        }

        $values = [
            'title' => $entry['title'],
            'content' => $entry['content'],
            'mood' => $entry['mood'],
            'entry_date' => $entry['entry_date'],
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$values, $errors] = $this->validateEntry($_POST);

            if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
                $errors['general'] = 'The form session expired. Please refresh and submit again.';
            }

            if ($errors === []) {
                try {
                    $this->diaryModel->update($entryId, $userId, $values);
                    set_flash('success', 'Diary entry updated successfully.');
                    redirect('diary.php');
                } catch (Throwable $exception) {
                    error_log('Update Diary entry failed: ' . $exception->getMessage());
                    $errors['general'] = 'The diary entry could not be updated. Please try again later.';
                }
            }
        }

        $this->renderForm(
            'Edit Diary Entry',
            'Update Entry',
            'diary.php?action=edit&id=' . $entryId,
            $values,
            $errors
        );
    }

    public function delete(int $entryId, int $userId): void
    {
        $entry = $this->loadOwnedEntry($entryId, $userId);

        if ($entry === null) {
            return;
        }

        $userMessage = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
                $userMessage = 'The confirmation session expired. Please refresh and try again.';
            } else {
                try {
                    $deleted = $this->diaryModel->delete($entryId, $userId);
                    set_flash(
                        $deleted ? 'success' : 'danger',
                        $deleted ? 'Diary entry deleted successfully.' : 'The diary entry no longer exists.'
                    );
                    redirect('diary.php');
                } catch (Throwable $exception) {
                    error_log('Delete Diary entry failed: ' . $exception->getMessage());
                    $userMessage = 'The diary entry could not be deleted. Please try again later.';
                }
            }
        }

        $this->render('delete', [
            'pageTitle' => 'Delete Diary Entry',
            'activePage' => 'diary',
            'pageClass' => 'diary-page',
            'entry' => $entry,
            'csrfToken' => csrf_token(),
            'userMessage' => $userMessage,
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);

        $this->render('error', [
            'pageTitle' => 'Diary Page Not Found',
            'activePage' => 'diary',
            'pageClass' => 'diary-page',
            'userMessage' => 'The requested Diary page does not exist.',
        ]);
    }

    private function renderForm(
        string $heading,
        string $submitLabel,
        string $formAction,
        array $values,
        array $errors
    ): void {
        $this->render('form', [
            'pageTitle' => $heading,
            'activePage' => 'diary',
            'pageClass' => 'diary-page',
            'heading' => $heading,
            'submitLabel' => $submitLabel,
            'formAction' => $formAction,
            'values' => $values,
            'errors' => $errors,
            'moods' => self::MOODS,
            'csrfToken' => csrf_token(),
        ]);
    }

    private function loadOwnedEntry(int $entryId, int $userId): ?array
    {
        if ($entryId < 1) {
            set_flash('danger', 'The requested diary entry is invalid.');
            redirect('diary.php');
        }

        try {
            $entry = $this->diaryModel->findOwnedById($entryId, $userId);
        } catch (Throwable $exception) {
            error_log('Load owned Diary entry failed: ' . $exception->getMessage());
            set_flash('danger', 'The diary entry cannot be loaded at the moment.');
            redirect('diary.php');
        }

        if ($entry === null) {
            set_flash('danger', 'The diary entry was not found or does not belong to your account.');
            redirect('diary.php');
        }

        return $entry;
    }

    private function validateEntry(array $input): array
    {
        $values = [
            'title' => trim((string) ($input['title'] ?? '')),
            'content' => trim((string) ($input['content'] ?? '')),
            'mood' => (string) ($input['mood'] ?? ''),
            'entry_date' => (string) ($input['entry_date'] ?? ''),
        ];
        $errors = [];
        $titleLength = $this->textLength($values['title']);
        $contentLength = $this->textLength($values['content']);

        if ($titleLength < 3 || $titleLength > 150) {
            $errors['title'] = 'Title must contain between 3 and 150 characters.';
        }

        if ($contentLength < 10 || $contentLength > 5000) {
            $errors['content'] = 'Content must contain between 10 and 5000 characters.';
        }

        if (!in_array($values['mood'], self::MOODS, true)) {
            $errors['mood'] = 'Please choose a valid mood.';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $values['entry_date']);

        if ($date === false || $date->format('Y-m-d') !== $values['entry_date']) {
            $errors['entry_date'] = 'Please enter a valid entry date.';
        } elseif ($values['entry_date'] > date('Y-m-d')) {
            $errors['entry_date'] = 'Entry date cannot be in the future.';
        }

        return [$values, $errors];
    }

    private function resolveSortOrder(): string
    {
        $requestedSort = (string) ($_GET['sort'] ?? '');

        if (in_array($requestedSort, self::SORT_OPTIONS, true)) {
            setcookie('diary_sort', $requestedSort, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            return $requestedSort;
        }

        $savedSort = (string) ($_COOKIE['diary_sort'] ?? 'newest');

        return in_array($savedSort, self::SORT_OPTIONS, true) ? $savedSort : 'newest';
    }

    private function textLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    private function render(string $view, array $data): void
    {
        extract($data, EXTR_SKIP);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/diary/' . $view . '.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
