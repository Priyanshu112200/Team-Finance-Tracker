<?php
session_start();
require_once "../Includes/db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$month_key = $_GET['month'] ?? date('Y-m');

$scrims = [];
$tournaments = [];
$expenses = [];
$salaries = [];

/* SCRIMS */
$res = $conn->query("
SELECT *
FROM scrims
WHERE user_id = $user_id
AND month_key = '$month_key'
ORDER BY scrim_date DESC
");

while ($row = $res->fetch_assoc()) {
    $scrims[] = $row;
}

/* TOURNAMENTS */
$res = $conn->query("
SELECT *
FROM tournaments
WHERE user_id = $user_id
AND month_key = '$month_key'
ORDER BY tournament_date DESC
");

while ($row = $res->fetch_assoc()) {
    $tournaments[] = $row;
}

/* EXPENSES */
$res = $conn->query("
SELECT *
FROM expenses
WHERE user_id = $user_id
AND month_key = '$month_key'
ORDER BY expense_date DESC
");

while ($row = $res->fetch_assoc()) {
    $expenses[] = $row;
}

/* SALARIES */
$res = $conn->query("
SELECT *
FROM salaries
WHERE user_id = $user_id
AND month_key = '$month_key'
");

while ($row = $res->fetch_assoc()) {
    $salaries[] = $row;
}

echo json_encode([
    "scrims" => $scrims,
    "tournaments" => $tournaments,
    "expenses" => $expenses,
    "salaries" => $salaries
]);