<?php

include "../config/db.php";

$user_id = $_POST['user_id'];
$type = $_POST['type'];
$start = $_POST['start'];
$end = $_POST['end'];
$status = $_POST['status'];
$notes = $_POST['notes'];

$startDate = new DateTime($start);
$endDate = new DateTime($end);
$today = new DateTime();

$days_left = $today->diff($endDate)->format("%r%a");

$sql = "INSERT INTO subscriptions 
(user_id,subscription_type,start_date,end_date,days_left,status,notes)
VALUES
('$user_id','$type','$start','$end','$days_left','$status','$notes')";

if($conn->query($sql)){

echo "تم إضافة الاشتراك";

}else{

echo "خطأ";

}
?>