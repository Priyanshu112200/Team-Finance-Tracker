<?php
session_start();
require_once "../Includes/db.php";

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    exit;
}

$id = $_POST['id'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
DELETE FROM tournaments
WHERE id=? AND user_id=?
");

$stmt->bind_param("ii",$id,$user_id);

echo json_encode([
    "success"=>$stmt->execute()
]);
?>