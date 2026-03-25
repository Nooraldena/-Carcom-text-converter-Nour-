<?php

include "../config/db.php";

$id = $_POST['id'];

$sql = "DELETE FROM subscriptions WHERE id='$id'";

if($conn->query($sql)){

echo "تم حذف الاشتراك";

}else{

echo "خطأ";

}

?>