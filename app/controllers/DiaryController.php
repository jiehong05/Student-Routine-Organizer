<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../models/Diary.php';
require_once dirname(__DIR__, 2) . '/encryption.php';

final class DiaryController
{
    private const MOODS = ['Happy', 'Calm', 'Neutral', 'Sad', 'Stressed'];
    private const SORT_OPTIONS = ['newest', 'oldest', 'updated'];
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'pdf'];
    private const RECORDS_PER_PAGE = 4;
    private const MAX_FILE_SIZE = 5 * 1024 * 1024;

    private Diary $diaryModel;

    public function __construct(?Diary $diaryModel = null)
    {
        $this->diaryModel = $diaryModel ?? new Diary();
    }

    public function index(int $userId): void
    {
        $flash = pull_flash();
        $showDestressPrompt = pull_open_modal() === 'diaryDestressModal';

        try {
            $summary = $this->summaryData($userId);
        } catch (Throwable $exception) {
            $this->log('DIARY_DASHBOARD', $exception);
            $summary = [
                'totalEntries' => 0,
                'moodCounts' => array_fill(0, count(self::MOODS), 0),
                'latest' => null,
            ];
            $flash = [
                'type' => 'danger',
                'message' => 'The Diary summary cannot be loaded at the moment.',
            ];
        }

        $this->render('index', [
            'pageTitle' => 'Diary Journal',
            'activePage' => 'diary',
            'pageClass' => 'diary-page',
            'additionalScripts' => [
                'https://code.jquery.com/jquery-3.7.1.min.js',
                'public/js/diary.js?v=diary-ajax-2',
            ],
            'csrfToken' => csrf_token(),
            'flash' => $flash,
            'moods' => self::MOODS,
            'sortOrder' => $this->savedSortOrder(),
            'totalEntries' => $summary['totalEntries'],
            'moodCounts' => $summary['moodCounts'],
            'latestEntry' => $summary['latest'],
            'showDestressPrompt' => $showDestressPrompt,
        ]);
    }

    public function create(int $userId): void
    {
        $values = $this->defaultValues();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$values, $errors] = $this->validateEntry($_POST);
            $uploadedFile = $_FILES['file'] ?? null;
            $errors += $this->validateUpload($uploadedFile);

            if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
                $errors['general'] = 'The form session expired. Please refresh and try again.';
            }

            if ($errors === []) {
                $attachmentName = null;

                try {
                    $attachmentName = $this->saveUpload($uploadedFile);
                    $this->diaryModel->create(
                        $userId,
                        $this->prepareForStorage($values, $attachmentName)
                    );
                    if (in_array($values['mood'], ['Sad', 'Stressed'], true)) {
                        set_open_modal('diaryDestressModal');
                    }
                    set_flash('success', 'Diary entry created successfully.');
                    redirect('diary.php');
                } catch (Throwable $exception) {
                    $this->removeAttachment($attachmentName, true);
                    $this->log('DIARY_CREATE', $exception);
                    $errors['general'] = 'The diary entry could not be saved. Please try again.';
                }
            }
        }

        $this->renderForm('create', $values, $errors);
    }

    public function edit(int $entryId, int $userId): void
    {
        $entry = $this->loadOwnedEntry($entryId, $userId);
        $oldAttachment = $entry['attachment'];
        $values = $this->entryValues($entry);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$values, $errors] = $this->validateEntry($_POST);
            $uploadedFile = $_FILES['file'] ?? null;
            $errors += $this->validateUpload($uploadedFile);

            if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
                $errors['general'] = 'The form session expired. Please refresh and try again.';
            }

            if ($errors === []) {
                $newAttachment = null;

                try {
                    $newAttachment = $this->saveUpload($uploadedFile);
                    $attachmentName = $newAttachment ?? $oldAttachment;
                    $this->diaryModel->update(
                        $entryId,
                        $userId,
                        $this->prepareForStorage($values, $attachmentName)
                    );

                    if ($newAttachment !== null) {
                        $this->removeAttachment($oldAttachment, true);
                    }

                    if (in_array($values['mood'], ['Sad', 'Stressed'], true)) {
                        set_open_modal('diaryDestressModal');
                    }
                    set_flash('success', 'Diary entry updated successfully.');
                    redirect('diary.php');
                } catch (Throwable $exception) {
                    $this->removeAttachment($newAttachment, true);
                    $this->log('DIARY_EDIT', $exception);
                    $errors['general'] = 'The diary entry could not be updated. Please try again.';
                }
            }
        }

        $this->renderForm('edit', $values, $errors, $entryId, $oldAttachment);
    }

    public function view(int $entryId, int $userId): void
    {
        $entry = $this->loadOwnedEntry($entryId, $userId);
        $attachment = basename((string) ($entry['attachment'] ?? ''));

        $this->render('view', [
            'pageTitle' => 'Read Diary Entry',
            'activePage' => 'diary',
            'pageClass' => 'diary-page',
            'entry' => $entry,
            'attachment' => $attachment,
            'extension' => strtolower(pathinfo($attachment, PATHINFO_EXTENSION)),
        ]);
    }

    public function ajax(int $userId, string $action): never
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($action === 'delete') {
                $this->deleteAjax($userId);
            }

            if (!in_array($action, ['fetch_entries', 'live_search'], true)) {
                $this->json(['success' => false, 'message' => 'Invalid Diary action.'], 400);
            }

            $this->fetchAjax($userId);
        } catch (Throwable $exception) {
            $this->log('DIARY_AJAX', $exception);
            $this->json([
                'success' => false,
                'message' => 'The Diary request could not be completed.',
            ], 500);
        }
    }

    private function fetchAjax(int $userId): never
    {
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        $page = $page === false || $page < 1 ? 1 : $page;
        $search = $this->limitText(trim((string) ($_GET['search'] ?? '')), 100);
        $moodFilter = (string) ($_GET['mood_filter'] ?? '');
        $sortOrder = (string) ($_GET['sort_order'] ?? 'newest');

        if (!in_array($moodFilter, self::MOODS, true)) {
            $moodFilter = '';
        }

        if (!in_array($sortOrder, self::SORT_OPTIONS, true)) {
            $sortOrder = 'newest';
        }

        $offset = ($page - 1) * self::RECORDS_PER_PAGE;
        $result = $this->diaryModel->findPage(
            $userId,
            $search,
            $moodFilter,
            $sortOrder,
            self::RECORDS_PER_PAGE,
            $offset
        );
        $totalPages = max(1, (int) ceil($result['total'] / self::RECORDS_PER_PAGE));
        $page = min($page, $totalPages);

        if ($offset !== ($page - 1) * self::RECORDS_PER_PAGE) {
            $offset = ($page - 1) * self::RECORDS_PER_PAGE;
            $result = $this->diaryModel->findPage(
                $userId,
                $search,
                $moodFilter,
                $sortOrder,
                self::RECORDS_PER_PAGE,
                $offset
            );
        }

        $entries = [];
        $cardColors = ['diary-card-blue', 'diary-card-yellow', 'diary-card-pink', 'diary-card-mint'];

        foreach ($result['entries'] as $index => $entry) {
            try {
                $entry = $this->decryptEntry($entry);
            } catch (Throwable $exception) {
                $this->log('DIARY_DECRYPT', $exception);
                $entry['content'] = '[Private content could not be decrypted.]';
            }

            $attachment = basename((string) ($entry['attachment'] ?? ''));
            $entry['attachment'] = $attachment;
            $entry['extension'] = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));
            $entry['preview'] = $this->preview($entry['content']);
            $entry['card_class'] = $cardColors[$index % count($cardColors)];
            $entries[] = $entry;
        }

        $html = $this->renderPartial('entries', ['entries' => $entries]);
        $totalRecords = (int) $result['total'];

        $this->json([
            'success' => true,
            'html' => $html,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_records' => $totalRecords,
            'first_record' => $totalRecords === 0 ? 0 : $offset + 1,
            'last_record' => min($offset + self::RECORDS_PER_PAGE, $totalRecords),
        ]);
    }

    private function deleteAjax(int $userId): never
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request method.'], 405);
        }

        if (!valid_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
            $this->json(['success' => false, 'message' => 'The form session expired.'], 419);
        }

        $entryId = filter_var($_POST['entry_id'] ?? null, FILTER_VALIDATE_INT);

        if ($entryId === false || $entryId === null || $entryId < 1) {
            $this->json(['success' => false, 'message' => 'Invalid diary entry.'], 422);
        }

        $entry = $this->diaryModel->findOwnedById($entryId, $userId);

        if ($entry === null) {
            $this->json(['success' => false, 'message' => 'Diary entry not found.'], 404);
        }

        $this->removeAttachment($entry['attachment'], false);
        $deleted = $this->diaryModel->delete($entryId, $userId);

        $this->json([
            'success' => $deleted,
            'message' => $deleted
                ? 'Diary entry deleted successfully.'
                : 'Diary entry could not be deleted.',
            'summary' => $this->summaryData($userId),
        ], $deleted ? 200 : 404);
    }

    private function summaryData(int $userId): array
    {
        $summary = $this->diaryModel->summary($userId);
        $moodCounts = array_fill_keys(self::MOODS, 0);

        foreach ($summary['moods'] as $row) {
            if (isset($moodCounts[$row['mood']])) {
                $moodCounts[$row['mood']] = (int) $row['mood_count'];
            }
        }

        $latest = $summary['latest'];

        if ($latest !== null) {
            $latest = $this->decryptEntry($latest);
            $latest = [
                'id' => (int) $latest['id'],
                'title' => $latest['title'],
                'meta' => date('d M Y', strtotime($latest['entry_date'])) . ' · ' . $latest['mood'],
                'preview' => $this->preview($latest['content'], 110),
            ];
        }

        return [
            'totalEntries' => (int) $summary['total'],
            'moodCounts' => array_values($moodCounts),
            'latest' => $latest,
        ];
    }

    private function renderForm(
        string $mode,
        array $values,
        array $errors,
        int $entryId = 0,
        ?string $oldAttachment = null
    ): void {
        $editing = $mode === 'edit';

        $this->render('form', [
            'pageTitle' => $editing ? 'Edit Diary Entry' : 'Create Diary Entry',
            'activePage' => 'diary',
            'pageClass' => 'diary-page',
            'heading' => $editing ? 'Edit Diary Entry' : 'Create Diary Entry',
            'description' => $editing
                ? 'Update the reflection, attachment or privacy setting.'
                : 'Add a reflection, optional attachment and privacy setting.',
            'headingIcon' => $editing ? 'journal-check' : 'journal-plus',
            'formAction' => $editing
                ? 'edit_diary.php?id=' . $entryId
                : 'create_diary.php',
            'submitLabel' => $editing ? 'Update Entry' : 'Save Entry',
            'entryId' => $entryId,
            'oldAttachment' => $oldAttachment,
            'values' => $values,
            'errors' => $errors,
            'moods' => self::MOODS,
            'csrfToken' => csrf_token(),
        ]);
    }

    private function loadOwnedEntry(int $entryId, int $userId): array
    {
        if ($entryId < 1) {
            set_flash('danger', 'Invalid diary entry.');
            redirect('diary.php');
        }

        try {
            $entry = $this->diaryModel->findOwnedById($entryId, $userId);

            if ($entry === null) {
                set_flash('danger', 'Diary entry not found.');
                redirect('diary.php');
            }

            return $this->decryptEntry($entry);
        } catch (Throwable $exception) {
            $this->log('DIARY_LOAD', $exception);
            set_flash('danger', 'The diary entry could not be loaded.');
            redirect('diary.php');
        }
    }

    private function decryptEntry(array $entry): array
    {
        if ((int) ($entry['is_private'] ?? 0) === 1) {
            $entry['content'] = decryptData(
                (string) $entry['content'],
                getDiaryEncryptionKey()
            );
        }

        return $entry;
    }

    private function defaultValues(): array
    {
        return [
            'title' => '',
            'content' => '',
            'mood' => 'Neutral',
            'entry_date' => date('Y-m-d'),
            'is_private' => 0,
        ];
    }

    private function entryValues(array $entry): array
    {
        return [
            'title' => $entry['title'],
            'content' => $entry['content'],
            'mood' => $entry['mood'],
            'entry_date' => $entry['entry_date'],
            'is_private' => (int) $entry['is_private'],
        ];
    }

    private function validateEntry(array $input): array
    {
        $values = [
            'title' => trim((string) ($input['title'] ?? '')),
            'content' => trim((string) ($input['content'] ?? '')),
            'mood' => (string) ($input['mood'] ?? ''),
            'entry_date' => (string) ($input['entry_date'] ?? ''),
            'is_private' => isset($input['is_private']) ? 1 : 0,
        ];
        $errors = [];
        $titleLength = $this->textLength($values['title']);
        $contentLength = $this->textLength($values['content']);

        if ($titleLength === 0 || $titleLength > 150) {
            $errors['title'] = 'Title is required and cannot exceed 150 characters.';
        }

        if ($contentLength < 10 || $contentLength > 5000) {
            $errors['content'] = 'Content must contain 10 to 5000 characters.';
        }

        if (!in_array($values['mood'], self::MOODS, true)) {
            $errors['mood'] = 'Please choose a valid mood.';
        }

        $entryDate = DateTimeImmutable::createFromFormat('!Y-m-d', $values['entry_date']);

        if ($entryDate === false || $entryDate->format('Y-m-d') !== $values['entry_date']) {
            $errors['entry_date'] = 'Please enter a valid entry date.';
        } elseif ($values['entry_date'] > date('Y-m-d')) {
            $errors['entry_date'] = 'Entry date cannot be in the future.';
        }

        return [$values, $errors];
    }

    private function validateUpload(mixed $uploadedFile): array
    {
        if (!is_array($uploadedFile)
            || (int) ($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
        ) {
            return [];
        }

        if ((int) ($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['file' => 'The attachment could not be uploaded.'];
        }

        $extension = strtolower(pathinfo((string) ($uploadedFile['name'] ?? ''), PATHINFO_EXTENSION));

        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return ['file' => 'Only JPG, JPEG, PNG and PDF files are allowed.'];
        }

        if ((int) ($uploadedFile['size'] ?? 0) > self::MAX_FILE_SIZE) {
            return ['file' => 'The attachment must not exceed 5 MB.'];
        }

        return [];
    }

    private function saveUpload(mixed $uploadedFile): ?string
    {
        if (!is_array($uploadedFile)
            || (int) ($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $safeOriginalName = preg_replace(
            '/[^A-Za-z0-9._-]/',
            '_',
            basename((string) $uploadedFile['name'])
        );
        $attachmentName = time() . '_' . $safeOriginalName;
        $uploadDirectory = dirname(__DIR__, 2) . '/uploads';

        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true)) {
            throw new RuntimeException('Unable to create the Diary upload folder.');
        }

        if (!is_uploaded_file((string) $uploadedFile['tmp_name'])
            || !move_uploaded_file(
                (string) $uploadedFile['tmp_name'],
                $uploadDirectory . '/' . $attachmentName
            )
        ) {
            throw new RuntimeException('Unable to save the uploaded Diary file.');
        }

        return $attachmentName;
    }

    private function removeAttachment(?string $attachment, bool $logOnly): void
    {
        $attachment = basename((string) $attachment);

        if ($attachment === '') {
            return;
        }

        $path = dirname(__DIR__, 2) . '/uploads/' . $attachment;

        if (is_file($path) && !unlink($path)) {
            if ($logOnly) {
                $this->diaryModel->logError(
                    'DIARY_OLD_FILE',
                    'Unable to remove Diary attachment: ' . $attachment
                );
                return;
            }

            throw new RuntimeException('Unable to remove the Diary attachment.');
        }
    }

    private function prepareForStorage(array $values, ?string $attachment): array
    {
        $values['content'] = $values['is_private'] === 1
            ? encryptData($values['content'], getDiaryEncryptionKey())
            : $values['content'];
        $values['attachment'] = $attachment;

        return $values;
    }

    private function savedSortOrder(): string
    {
        $sortOrder = (string) ($_COOKIE['diary_sort'] ?? 'newest');

        return in_array($sortOrder, self::SORT_OPTIONS, true) ? $sortOrder : 'newest';
    }

    private function preview(string $content, int $length = 180): string
    {
        $content = preg_replace('/\s+/u', ' ', trim($content)) ?? trim($content);

        if (function_exists('mb_strimwidth')) {
            return mb_strimwidth($content, 0, $length, '...');
        }

        return strlen($content) > $length
            ? substr($content, 0, $length - 3) . '...'
            : $content;
    }

    private function limitText(string $value, int $length): string
    {
        return function_exists('mb_substr')
            ? mb_substr($value, 0, $length)
            : substr($value, 0, $length);
    }

    private function textLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    private function log(string $code, Throwable $exception): void
    {
        $this->diaryModel->logError($code, $exception->getMessage());
    }

    private function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function render(string $view, array $data): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/diary/' . $view . '.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    private function renderPartial(string $view, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require __DIR__ . '/../views/diary/' . $view . '.php';

        return (string) ob_get_clean();
    }
}
