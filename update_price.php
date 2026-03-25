<?php

$conn = new mysqli("localhost","root","","subscriptions_app");

$id = $_POST['id'];
$price = $_POST['price'];

$conn->query("
UPDATE subscriptions
SET price='$price'
WHERE id='$id'
");