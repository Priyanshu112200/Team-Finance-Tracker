<?php
session_start();
require_once "../Includes/db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Invalid request method"]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$date = $_POST['scrim_date'] ?? null;
$type = $_POST['scrim_type'] ?? null;
$finish = $_POST['finish'] ?? 0;
$entry_fee = $_POST['entry_fee'] ?? 0;

if (!$date || !$type) {
    echo json_encode([
        "error" => "Missing fields",
        "debug" => $_POST
    ]);
    exit;
}

$month_key = date('Y-m', strtotime($date));

$stmt = $conn->prepare("
INSERT INTO scrims
(user_id, scrim_date, scrim_type, finish, entry_fee, month_key)
VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "issiis",
    $user_id,
    $date,
    $type,
    $finish,
    $entry_fee,
    $month_key
);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>