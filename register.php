<?php

session_start();

require_once "db.php";

$team_name = trim($_POST['team_name']);
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$mobile = trim($_POST['mobile']);
$password = trim($_POST['password']);

$check = $conn->prepare(
"SELECT id FROM users WHERE email=?"
);

$check->bind_param("s",$email);
$check->execute();
$check->store_result();

if($check->num_rows > 0){
    die("EMAIL_ALREADY_EXISTS");
}

$password_hash =
password_hash(
$password,
PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
"INSERT INTO users
(team_name,username,email,mobile,password_hash)
VALUES
(?,?,?,?,?)"
);

$stmt->bind_param(
"sssss",
$team_name,
$username,
$email,
$mobile,
$password_hash
);

if($stmt->execute()){

    $_SESSION['user_id'] =
    $stmt->insert_id;

    $_SESSION['team_name'] =
    $team_name;

    $_SESSION['email'] = $email;

    echo "SUCCESS";

}else{

    echo "REGISTRATION_FAILED";

}