<?php

include "../config/db.php";

$user_id = $_GET['user_id'];

$sql = "SELECT * FROM subscriptions WHERE user_id='$user_id' ORDER BY id DESC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

echo "

<div class='subCard'>

<b>نوع الاشتراك:</b> ".$row['subscription_type']."<br>

<b>بداية:</b> ".$row['start_date']."<br>

<b>نهاية:</b> ".$row['end_date']."<br>

<b>باقي أيام:</b> ".$row['days_left']."<br>

<b>الحالة:</b> ".$row['status']."<br>

<b>ملاحظات:</b> ".$row['notes']."<br><br>

<button onclick='editSub(".$row['id'].",\"".$row['subscription_type']."\",\"".$row['start_date']."\",\"".$row['end_date']."\",\"".$row['status']."\",\"".$row['notes']."\")'>
تعديل
</button>

<button onclick='deleteSub(".$row['id'].")'>
حذف
</button>

</div>

";

}

?>