<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Exercise.php';

final class ShareController
{
    private Exercise $exerciseModel;

    public function __construct(?Exercise $exerciseModel = null)
    {
        $this->exerciseModel = $exerciseModel ?? new Exercise();
    }

    public function myActivities(int $userId): array
    {
        return $this->exerciseModel->findShareableByUserId($userId);
    }

    public function community(): array
    {
        return $this->exerciseModel->findShared();
    }

    public function share(int $exerciseId, int $userId): void
    {
        $this->updateStatus($exerciseId, $userId, true);
    }

    public function unshare(int $exerciseId, int $userId): void
    {
        $this->updateStatus($exerciseId, $userId, false);
    }

    private function updateStatus(int $exerciseId, int $userId, bool $isShared): void
    {
        if ($exerciseId < 1 || $userId < 1) {
            return;
        }

        $this->exerciseModel->updateSharingStatus($exerciseId, $userId, $isShared);
    }
}
