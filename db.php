<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "team_finance_tracker";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $dbname
);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

?>