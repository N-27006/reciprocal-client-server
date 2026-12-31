<?php
// Server: receives the number, validates, calculates, saves and replies
header("Content-Type: application/json");
require __DIR__ . "/db.php";

function reply($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

try {
    // GET request: send the last 10 calculations (history)
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        $result = $conn->query(
            "SELECT input_number, reciprocal, created_at
             FROM calculations ORDER BY id DESC LIMIT 10"
        );
        reply($result->fetch_all(MYSQLI_ASSOC));
    }

    // POST request: calculate a new reciprocal
    $value = trim($_POST["number"] ?? "");

    if (!is_numeric($value)) {
        reply(["error" => "Please enter a valid number"], 400);
    }
    if ((float)$value == 0) {
        reply(["error" => "Zero has no reciprocal (cannot divide by zero)"], 400);
    }

    // The table keeps 6 decimal places, so round before calculating
    $number = round((float)$value, 6);

    if ($number == 0 || abs($number) >= 1000000000) {
        reply(["error" => "Use a number between 0.000001 and 999999999 (plus or minus)"], 400);
    }

    $reciprocal = round(1 / $number, 10);

    // Prepared statement: protects against SQL injection
    $stmt = $conn->prepare(
        "INSERT INTO calculations (input_number, reciprocal) VALUES (?, ?)"
    );
    $stmt->bind_param("dd", $number, $reciprocal);
    $stmt->execute();

    reply(["number" => $number, "reciprocal" => $reciprocal]);
} catch (mysqli_sql_exception $e) {
    reply(["error" => "Database error"], 500);
}