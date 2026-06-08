<?php
session_start();
require_once "../Includes/db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$date = $_POST['expense_date'] ?? '';
$month_key = date('Y-m', strtotime($date));
$name = $_POST['expense_name'] ?? '';
$amount = $_POST['amount'] ?? 0;

if (!$date || !$name) {
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

$stmt = $conn->prepare("
INSERT INTO expenses
(user_id, expense_date, expense_name, amount, month_key)
VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "issis",
    $user_id,
    $date,
    $name,
    $amount,
    $month_key
);

if($stmt->execute()){
    echo json_encode(["success"=>true]);
}else{
    echo json_encode(["error"=>$stmt->error]);
}
?>