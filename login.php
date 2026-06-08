<?php

session_start();
require_once "db.php";

$email = trim($_POST['email']);
$password = trim($_POST['password']);

$stmt = $conn->prepare(
"SELECT id, team_name, email, password_hash
FROM users
WHERE email=?"
);

$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 1){

    $user = $result->fetch_assoc();

    if(
        password_verify(
            $password,
            $user['password_hash']
        )
    ){

        $_SESSION['user_id'] =
        $user['id'];

        $_SESSION['team_name'] =
        $user['team_name'];

        $_SESSION['email'] =
        $user['email'];

        echo "SUCCESS";

    }else{

        echo "INVALID_PASSWORD";

    }

}else{

    echo "USER_NOT_FOUND";

}

?>