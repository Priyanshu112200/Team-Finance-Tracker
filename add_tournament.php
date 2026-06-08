<?php
session_start();
require_once "../Includes/db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$date = $_POST['tournament_date'] ?? '';
$month_key = date('Y-m', strtotime($date));
$name = $_POST['tournament_name'] ?? '';
$prize = $_POST['prize'] ?? 0;
$entry_fee = $_POST['entry_fee'] ?? 0;

if (!$date || !$name) {
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

$stmt = $conn->prepare("
INSERT INTO tournaments
(user_id, tournament_date, tournament_name, prize, entry_fee, month_key)
VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "issiis",
    $user_id,
    $date,
    $name,
    $prize,
    $entry_fee,
    $month_key
);

if($stmt->execute()){
    echo json_encode(["success"=>true]);
}else{
    echo json_encode(["error"=>$stmt->error]);
}
?>