<?php
date_default_timezone_set('Asia/Kuala_Lumpur');
class Habit
{
    private mysqli $con;

    public function __construct(mysqli $con)
    {
        $this->con = $con;
    }


    // ========================================
    // GET HABITS
    // ========================================

    public function getHabit(): array
    {
        if (!$this->con) {
            die("Database connection is missing.");
        }

        $query = "
            SELECT 
                h.id,
                h.habit_name,
                h.category,
                h.target_value,
                h.unit,
                h.frequency,
                h.selected_days,
                TIME_FORMAT(h.reminder_time, '%H:%i') AS habit_time,
                hl.status
            FROM habits h
            LEFT JOIN habit_log hl
                ON h.id = hl.habit_id
                AND hl.log_date = CURDATE()
            ORDER BY h.created_at DESC
        ";

        $result = mysqli_query(
            $this->con,
            $query
        );

        if (!$result) {
            die(
                "Database query failed: " .
                mysqli_error($this->con)
            );
        }

        return mysqli_fetch_all(
            $result,
            MYSQLI_ASSOC
        );
    }


    // ========================================
    // CREATE HABIT
    // ========================================

    public function createHabit(
        string $habitName,
        string $category,
        int $targetValue,
        string $unit,
        string $frequency,
        ?array $days,
        string $habitTime
    ): bool {

        // Convert selected days array into string
        $daysValue = !empty($days)
            ? implode(",", $days)
            : "";


        // ========================================
        // START TRANSACTION
        // ========================================

        $this->con->begin_transaction();

        try {

            // ========================================
            // INSERT HABIT
            // ========================================

            $sql = "
                INSERT INTO habits
                (
                    habit_name,
                    category,
                    target_value,
                    unit,
                    frequency,
                    selected_days,
                    reminder_time
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ";

            $stmt = $this->con->prepare($sql);

            if (!$stmt) {
                throw new Exception(
                    "Prepare failed: " .
                    $this->con->error
                );
            }

            $stmt->bind_param(
                "ssissss",
                $habitName,
                $category,
                $targetValue,
                $unit,
                $frequency,
                $daysValue,
                $habitTime
            );

            if (!$stmt->execute()) {
                throw new Exception(
                    "Failed to create habit: " .
                    $stmt->error
                );
            }


            // ========================================
            // GET NEW HABIT ID
            // ========================================

            $habitId = $this->con->insert_id;


            // ========================================
            // CREATE INITIAL HABIT LOG
            // ========================================

            if (!$this->createInitialHabitLog($habitId)) {

                throw new Exception(
                    "Failed to create initial habit log."
                );
            }


            // ========================================
            // COMMIT
            // ========================================

            $this->con->commit();

            return true;

        } catch (Exception $e) {

            // Undo both inserts
            $this->con->rollback();

            die(
                "Create habit failed: " .
                $e->getMessage()
            );
        }
    }


    // ========================================
    // CREATE INITIAL HABIT LOG
    // ========================================

    private function createInitialHabitLog(
        int $habitId
    ): bool {

        $status = "In Progress";

        $logDate = date("Y-m-d");


        $sql = "
            INSERT INTO habit_log
            (
                habit_id,
                log_date,
                status
            )
            VALUES (?, ?, ?)
        ";

        $stmt = $this->con->prepare($sql);

        if (!$stmt) {
            die(
                "Prepare failed: " .
                $this->con->error
            );
        }

        $stmt->bind_param(
            "iss",
            $habitId,
            $logDate,
            $status
        );

        return $stmt->execute();
    }


    // ========================================
    // UPDATE HABIT
    // ========================================

    public function updateHabit(
        int $habitId,
        string $habitName,
        string $category,
        int $targetValue,
        string $unit,
        string $frequency,
        array $days,
        string $habitTime
    ): bool {

        if (!$this->con) {
            die(
                "Database connection is missing."
            );
        }


        // Convert selected days array to string

        $selectedDays = !empty($days)
            ? implode(",", $days)
            : "";


        // ========================================
        // UPDATE HABIT
        // ========================================

        $query = "
            UPDATE habits
            SET
                habit_name = ?,
                category = ?,
                target_value = ?,
                unit = ?,
                frequency = ?,
                selected_days = ?,
                reminder_time = ?
            WHERE id = ?
        ";


        $stmt = mysqli_prepare(
            $this->con,
            $query
        );

        if (!$stmt) {
            die(
                "Prepare failed: " .
                mysqli_error($this->con)
            );
        }


        mysqli_stmt_bind_param(
            $stmt,
            "ssissssi",
            $habitName,
            $category,
            $targetValue,
            $unit,
            $frequency,
            $selectedDays,
            $habitTime,
            $habitId
        );


        return mysqli_stmt_execute($stmt);
    }


    // ========================================
    // DELETE HABIT
    // ========================================

    public function deleteHabit(
        int $habitId
    ): bool {

        if (!$this->con) {
            die(
                "Database connection is missing."
            );
        }


        // ========================================
        // DELETE LOG FIRST
        // ========================================

        $logQuery = "
            DELETE FROM habit_log
            WHERE habit_id = ?
        ";

        $logStmt = mysqli_prepare(
            $this->con,
            $logQuery
        );

        if (!$logStmt) {
            die(
                "Prepare failed: " .
                mysqli_error($this->con)
            );
        }

        mysqli_stmt_bind_param(
            $logStmt,
            "i",
            $habitId
        );

        if (!mysqli_stmt_execute($logStmt)) {
            return false;
        }


        // ========================================
        // DELETE HABIT
        // ========================================

        $query = "
            DELETE FROM habits
            WHERE id = ?
        ";

        $stmt = mysqli_prepare(
            $this->con,
            $query
        );

        if (!$stmt) {
            die(
                "Prepare failed: " .
                mysqli_error($this->con)
            );
        }

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $habitId
        );

        return mysqli_stmt_execute($stmt);
    }


    // ========================================
    // UPDATE HABIT STATUS
    // ========================================

    public function updateStatus(
        int $habitId,
        string $status
    ): bool {

        $sql = "
        UPDATE habit_log
        SET
            status = ?,
            log_date = CURDATE()
        WHERE habit_id = ?
    ";

        $stmt = $this->con->prepare($sql);

        if (!$stmt) {
            die(
                "Prepare failed: " .
                $this->con->error
            );
        }

        $stmt->bind_param(
            "si",
            $status,
            $habitId
        );

        return $stmt->execute();
    }

    public function initializeTodayLogs(): bool
    {
        $today = date("Y-m-d");
        $day = strtolower(date("D"));

        $sql = "
        INSERT INTO habit_log
        (
            habit_id,
            log_date,
            status
        )
        SELECT
            h.id,
            ?,
            'In Progress'

        FROM habits h

        LEFT JOIN habit_log hl
            ON h.id = hl.habit_id
            AND hl.log_date = ?

        WHERE hl.id IS NULL

        AND
        (
            h.frequency = 'daily'

            OR

            (
                h.frequency = 'weekdays'
                AND DAYOFWEEK(?) BETWEEN 2 AND 6
            )

            OR

            (
                h.frequency = 'weekends'
                AND DAYOFWEEK(?) IN (1, 7)
            )

            OR

            (
                h.frequency = 'specific_days'
                AND FIND_IN_SET(
                    LOWER(DATE_FORMAT(?, '%a')),
                    LOWER(h.selected_days)
                )
            )
        )
    ";

        $stmt = $this->con->prepare($sql);

        if (!$stmt) {
            die(
                "Prepare failed: " .
                $this->con->error
            );
        }

        $stmt->bind_param(
            "sssss",
            $today,
            $today,
            $today,
            $today,
            $today
        );

        return $stmt->execute();
    }
}

