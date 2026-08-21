<?php

declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_USER = 'root';
const DB_PASSWORD = '';
const DB_NAME = 'exercise_tracker_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('The database is unavailable. Please try again later.');
}

/** Store a safe technical error record without exposing it to the user. */
function logErrorToDB(string $code, string $message): void
{
    global $conn;

    error_log($code . ': ' . $message);

    if (!isset($conn) || !($conn instanceof mysqli)) {
        return;
    }

    try {
        $code = substr($code, 0, 50);
        $message = substr($message, 0, 65000);
        $statement = mysqli_prepare(
            $conn,
            'INSERT INTO error_logs (error_code, error_message, error_time)
             VALUES (?, ?, NOW())'
        );
        mysqli_stmt_bind_param($statement, 'ss', $code, $message);
        mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    } catch (Throwable $loggingError) {
        error_log('Error log insert failed: ' . $loggingError->getMessage());
    }
}
