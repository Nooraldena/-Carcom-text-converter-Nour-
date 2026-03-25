<?php

include "../config/db.php";

$id = $_POST['id'];

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$notes = $_POST['notes'];

$conn->query("
UPDATE users SET
name='$name',
phone='$phone',
address='$address',
notes='$notes'
WHERE id='$id'
");

echo "updated";

?>