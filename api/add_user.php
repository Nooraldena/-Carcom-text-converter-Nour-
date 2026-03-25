<?php

include "../config/db.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$notes = $_POST['notes'];

$sql = "INSERT INTO users(name,phone,address,notes)
VALUES('$name','$phone','$address','$notes')";

if($conn->query($sql)){

echo "تم إضافة المستخدم";

}else{

echo "خطأ";

}