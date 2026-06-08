<?php
session_start();
require_once "../Includes/db.php";

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(["error"=>"Unauthorized"]);
    exit;
}

$id = $_POST['id'] ?? 0;
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
DELETE FROM scrims
WHERE id=? AND user_id=?
");

$stmt->bind_param("ii",$id,$user_id);

if($stmt->execute()){
    echo json_encode(["success"=>true]);
}else{
    echo json_encode(["error"=>$stmt->error]);
}
?>