<?php

$conn = new mysqli("localhost","root","","subscriptions_app");

/* تأكد من الاتصال بقاعدة البيانات */
if ($conn->connect_error) {
    die(json_encode([
        "error" => "فشل الاتصال بقاعدة البيانات: " . $conn->connect_error
    ]));
}

/* عدد المستخدمين */
$q1 = $conn->query("SELECT COUNT(*) as total FROM users");
$users = $q1->fetch_assoc()['total'] ?? 0;

/* عدد الاشتراكات */
$q2 = $conn->query("SELECT COUNT(*) as total FROM subscriptions");
$subs = $q2->fetch_assoc()['total'] ?? 0;

/* الاشتراكات التي تنتهي قريباً (7 أيام) */
$q3 = $conn->query("
    SELECT COUNT(*) as total
    FROM subscriptions
    WHERE end_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    AND end_date >= CURDATE()
    AND status='فعال'
");
$expiring = $q3->fetch_assoc()['total'] ?? 0;

/* مجموع الأموال */
$q4 = $conn->query("SELECT SUM(price) as total_money FROM subscriptions");
$totalMoney = $q4->fetch_assoc()['total_money'] ?? 0;

/* ارسل JSON */
header('Content-Type: application/json');
echo json_encode([
    "users" => $users,
    "subs" => $subs,
    "expiring" => $expiring,
    "money" => $totalMoney
]);

?>