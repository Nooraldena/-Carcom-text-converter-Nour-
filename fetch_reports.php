<?php

$conn = new mysqli("localhost","root","","subscriptions_app");

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';
$status = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'DESC';
$page = (int)($_GET['page'] ?? 1);

$limit = 5;
$offset = ($page-1)*$limit;

$where="WHERE 1=1";

if($search!=''){
    $where.=" AND users.name LIKE '%$search%'";
}

if($type!=''){
    $where.=" AND subscriptions.subscription_type='$type'";
}

if($status!=''){
    $where.=" AND subscriptions.status='$status'";
}

// احصاء العدد الإجمالي للصفوف
$count=$conn->query("
SELECT COUNT(*) total
FROM subscriptions
JOIN users ON users.id=subscriptions.user_id
$where
")->fetch_assoc()['total'];

$totalPages=ceil($count/$limit);

// جلب البيانات للصفحة الحالية
$query="
SELECT subscriptions.*,users.name
FROM subscriptions
JOIN users ON users.id=subscriptions.user_id
$where
ORDER BY subscriptions.created_at $sort
LIMIT $limit OFFSET $offset
";

$result=$conn->query($query);

// جدول
echo "<table border='1' cellpadding='5' cellspacing='0'>";

echo "
<tr>
<th>ID</th>
<th>שם</th>
<th>סוג</th>
<th>התחלה</th>
<th>סיום</th>
<th>ימים</th>
<th>מחיר</th>
<th>שולם</th>
</tr>
";

$totalPaidAll = 0; // متغير لحساب مجموع الكل

while($row=$result->fetch_assoc()){

    $user=$row['user_id'];

    $totalPaid=$conn->query("
    SELECT SUM(price) total
    FROM subscriptions
    WHERE user_id='$user'
    ")->fetch_assoc()['total'];

    $totalPaidAll += $totalPaid;

    echo "
    <tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['subscription_type']}</td>
    <td>{$row['start_date']}</td>
    <td>{$row['end_date']}</td>
    <td>{$row['days_left']}</td>
    <td>
        <input 
        type='number'
        class='price-input'
        value='{$row['price']}'
        onchange='updatePrice({$row['id']},this.value)'
        >
    </td>
    <td class='total-paid'>{$totalPaid} ₪</td>
    </tr>
    ";
}

// صف لإظهار المجموع الكلي تحت "שולם"
echo "
<tr>
    <td colspan='7' style='text-align:right; font-weight:bold;'>סה\"כ שולם:</td>
    <td style='font-weight:bold;'>{$totalPaidAll} ₪</td>
</tr>
";

echo "</table>";

// عرض Pagination
echo "<div class='pagination' style='margin-top:10px;'>";

// أزرار للصفحة السابقة
if($page>1){
    echo "<button onclick='changePage(1)'>«</button>";
    echo "<button onclick='changePage(".($page-1).")'>‹</button>";
}

// أزرار أرقام الصفحات
for($i=1; $i<=$totalPages; $i++){
    $style = ($i == $page) ? "font-weight:bold;" : "";
    echo "<button style='$style' onclick='changePage($i)'>$i</button>";
}

// أزرار للصفحة التالية
if($page<$totalPages){
    echo "<button onclick='changePage(".($page+1).")'>›</button>";
    echo "<button onclick='changePage($totalPages)'>»</button>";
}

echo "</div>";
?>