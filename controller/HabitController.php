<?php

class HabitController
{
    private Habit $habitModel;

    public function __construct(Habit $habitModel)
    {
        $this->habitModel = $habitModel;
    }


    // ========================================
    // HANDLE REQUEST
    // ========================================

    public function handleRequest(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        $actionType = $_POST["action_type"] ?? "";

        if ($actionType === "create") {

            $this->createHabit();

        } elseif ($actionType === "update_status") {

            $this->updateStatus();

        } elseif ($actionType === "update") {

            $this->updateHabit();

        } elseif ($actionType === "delete") {

            $this->deleteHabit();
        }
    }


    // ========================================
    // JSON RESPONSE
    // ========================================

    private function sendJsonResponse(
        bool $success,
        string $message
    ): void {

        header("Content-Type: application/json");

        echo json_encode([
            "success" => $success,
            "message" => $message
        ]);

        exit;
    }


    // ========================================
    // GET HABITS
    // ========================================

    public function getHabits(): array
    {
        return $this->habitModel->getHabit();
    }


    // ========================================
    // CREATE HABIT
    // ========================================

    private function createHabit(): void
    {
        // ========================================
        // GET DATA FROM FORM
        // ========================================

        $habitName = trim(
            $_POST["habit_name"] ?? ""
        );

        $category = trim(
            $_POST["category"] ?? ""
        );

        $targetValue = (int) (
            $_POST["target_value"] ?? 0
        );

        $unit = trim(
            $_POST["unit"] ?? ""
        );

        $frequency = trim(
            $_POST["frequency"] ?? ""
        );

        $days = $_POST["days"] ?? [];

        $habitTime = $_POST["habit_time"] ?? "";


        // ========================================
        // BASIC VALIDATION
        // ========================================

        if (
            empty($habitName) ||
            empty($category) ||
            $targetValue <= 0 ||
            empty($unit) ||
            empty($frequency) ||
            empty($habitTime)
        ) {
            die("Please fill in all required fields.");
        }


        // ========================================
        // SPECIFIC DAYS VALIDATION
        // ========================================

        if (
            $frequency === "specific_days" &&
            empty($days)
        ) {
            die("Please select at least one day.");
        }


        // ========================================
        // CREATE HABIT
        // ========================================

        $success = $this->habitModel->createHabit(
            $habitName,
            $category,
            $targetValue,
            $unit,
            $frequency,
            $days,
            $habitTime
        );


        // ========================================
        // RESULT
        // ========================================

        if ($success) {

            header(
                "Location: /ss_project/view/habit.php#habit-section"
            );

            exit;

        } else {

            die("Failed to create habit.");
        }
    }


    // ========================================
    // UPDATE HABIT
    // ========================================

    private function updateHabit(): void
    {
        // ========================================
        // GET DATA FROM FORM
        // ========================================

        $habitId = (int) (
            $_POST["habit_id"] ?? 0
        );

        $habitName = trim(
            $_POST["habit_name"] ?? ""
        );

        $category = trim(
            $_POST["category"] ?? ""
        );

        $targetValue = (int) (
            $_POST["target_value"] ?? 0
        );

        $unit = trim(
            $_POST["unit"] ?? ""
        );

        $frequency = trim(
            $_POST["frequency"] ?? ""
        );

        $days = $_POST["days"] ?? [];

        $habitTime = $_POST["habit_time"] ?? "";


        // ========================================
        // BASIC VALIDATION
        // ========================================

        if (
            $habitId <= 0 ||
            empty($habitName) ||
            empty($category) ||
            $targetValue <= 0 ||
            empty($unit) ||
            empty($frequency) ||
            empty($habitTime)
        ) {
            die("Please fill in all required fields.");
        }


        // ========================================
        // SPECIFIC DAYS VALIDATION
        // ========================================

        if (
            $frequency === "specific_days" &&
            empty($days)
        ) {
            die("Please select at least one day.");
        }


        // ========================================
        // UPDATE DATABASE
        // ========================================

        $success = $this->habitModel->updateHabit(
            $habitId,
            $habitName,
            $category,
            $targetValue,
            $unit,
            $frequency,
            $days,
            $habitTime
        );


        // ========================================
        // RESULT
        // ========================================

        if ($success) {

            header(
                "Location: /ss_project/view/habit.php#habit-section"
            );

            exit;

        } else {

            die("Failed to update habit.");
        }
    }


    // ========================================
    // DELETE HABIT
    // ========================================

    private function deleteHabit(): void
    {
        $habitId = (int) (
            $_POST["habit_id"] ?? 0
        );

        if ($habitId <= 0) {

            $this->sendJsonResponse(
                false,
                "Invalid habit ID."
            );

            return;
        }


        $success =
            $this->habitModel->deleteHabit(
                $habitId
            );


        if ($success) {

            $this->sendJsonResponse(
                true,
                "Habit deleted successfully."
            );

        } else {

            $this->sendJsonResponse(
                false,
                "Failed to delete habit."
            );
        }
    }


    // ========================================
    // UPDATE HABIT STATUS
    // ========================================

    private function updateStatus(): void
    {
        $habitId = (int) (
            $_POST["habit_id"] ?? 0
        );

        $status = $_POST["status"] ?? "";


        // ========================================
        // VALIDATE HABIT ID
        // ========================================

        if ($habitId <= 0) {

            $this->sendJsonResponse(
                false,
                "Invalid habit ID."
            );

            return;
        }


        // ========================================
        // VALIDATE STATUS
        // ========================================

        $allowedStatuses = [
            "In Progress",
            "Completed",
            "Failed"
        ];

        if (
            !in_array(
                $status,
                $allowedStatuses,
                true
            )
        ) {

            $this->sendJsonResponse(
                false,
                "Invalid status."
            );

            return;
        }


        // ========================================
        // UPDATE STATUS
        // ========================================

        $success =
            $this->habitModel->updateStatus(
                $habitId,
                $status
            );


        // ========================================
        // RESPONSE
        // ========================================

        $this->sendJsonResponse(
            $success,
            $success
            ? "Habit status updated successfully."
            : "Failed to update habit status."
        );
    }

    public function initializeTodayLogs(): void
    {
        $this->habitModel->initializeTodayLogs();
    }
}