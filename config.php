<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "habits_db";

// Create connection
$con = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Check connection
if ($con->connect_error) {
    die("Database connection failed: " . $con->connect_error);
}

// Set UTF-8
$con->set_charset("utf8mb4");
?>