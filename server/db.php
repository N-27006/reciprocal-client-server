<?php
// Connects PHP (server) to MySQL (database)

$host     = "localhost";
$username = "root";          // XAMPP default user
$password = "";              // XAMPP default: no password
$database = "reciprocal_db";

try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Database connection failed: " . $e->getMessage());
}

// Test message: shows only when you open db.php directly in the browser
if (basename($_SERVER["SCRIPT_FILENAME"]) === "db.php") {
    try {
        $conn->query("SELECT id, input_number, reciprocal, created_at FROM calculations LIMIT 1");
        echo "Connected successfully. The calculations table is ready.";
    } catch (mysqli_sql_exception $e) {
        echo "Connected, but there is a table problem: " . $e->getMessage();
    }
}