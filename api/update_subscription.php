<?php

include "../config/db.php";

$id = $_POST['id'];
$type = $_POST['type'];
$start = $_POST['start'];
$end = $_POST['end'];
$status = $_POST['status'];
$notes = $_POST['notes'];

$startDate = new DateTime($start);
$endDate = new DateTime($end);
$today = new DateTime();

$days_left = $today->diff($endDate)->format("%r%a");

$sql = "UPDATE subscriptions SET

subscription_type='$type',
start_date='$start',
end_date='$end',
days_left='$days_left',
status='$status',
notes='$notes'

WHERE id='$id'";

if($conn->query($sql)){

echo "تم التعديل";

}else{

echo "خطأ";

}

?>