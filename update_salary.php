<?php
session_start();
require_once "../Includes/db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error"=>"Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$month_key = $_POST['month_key'] ?? date('Y-m');

$player_name = $_POST['player_name'] ?? '';
$paid = $_POST['paid'] ?? 0;

if(!$player_name){
    echo json_encode(["error"=>"Missing player"]);
    exit;
}

$stmt = $conn->prepare("
SELECT id
FROM salaries
WHERE user_id=?
AND player_name=?
AND month_key=?
");

$stmt->bind_param(
    "iss",
    $user_id,
    $player_name,
    $month_key
);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows){

    $row = $result->fetch_assoc();

    $stmt = $conn->prepare("
    UPDATE salaries
    SET paid=?
    WHERE id=?
    ");

    $stmt->bind_param("ii",$paid,$row['id']);

}else{

    $stmt = $conn->prepare("
    INSERT INTO salaries
(user_id,player_name,paid,month_key)
VALUES(?,?,?,?)
    ");

    $stmt->bind_param(
    "isis",
    $user_id,
    $player_name,
    $paid,
    $month_key
);
}

if($stmt->execute()){
    echo json_encode(["success"=>true]);
}else{
    echo json_encode(["error"=>$stmt->error]);
}
?>