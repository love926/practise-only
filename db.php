<?php

$host = "mysql-container";
$user = "root";
$password = "root";
$database = "devops";

$conn = new mysqli($host,$user,$password,$database);

if($conn->connect_error){
die("Connection failed: " . $conn->connect_error);
}

?>

