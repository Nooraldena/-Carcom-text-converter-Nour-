<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "subscriptions_app";

$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    die("Connection failed");
}
?>