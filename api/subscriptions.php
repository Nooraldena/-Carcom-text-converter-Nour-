<?php
$conn = new mysqli("localhost","root","","subscriptions_app");

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';
$sort = $_GET['sort'] ?? 'DESC';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page-1) * $limit;

$where = "WHERE 1=1";

if($search != ''){
    $where .= " AND users.name LIKE '%$search%'";
}

if($type != ''){
    $where .= " AND subscriptions.subscription_type='$type'";
}

/* عدد النتائج */
$countQuery = "
SELECT COUNT(*) as total
FROM subscriptions
JOIN users ON users.id = subscriptions.user_id
$where
";

$countResult = $conn->query($countQuery);
$total = $countResult->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

/* جلب البيانات */

$query = "
SELECT subscriptions.*, users.name
FROM subscriptions
JOIN users ON users.id = subscriptions.user_id
$where
ORDER BY subscriptions.created_at $sort
LIMIT $limit OFFSET $offset
";

$result = $conn->query($query);


/* عدد اشتراك سنة */

$yearQuery = "
SELECT COUNT(*) as total_year
FROM subscriptions
WHERE subscription_type='سنه'
";

$yearResult = $conn->query($yearQuery);
$totalYear = $yearResult->fetch_assoc()['total_year'];

?>
<!DOCTYPE html>
<html lang="he" dir="rtl">

<head>

<meta charset="UTF-8">

<style>

body{
font-family: "Segoe UI", Tahoma;
background:#eef1f5;
margin:0;
padding:0;
}

.container{
width:1200px;
margin:40px auto;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

h2{
margin-top:0;
color:#2c3e50;
}

.stats{
display:flex;
gap:20px;
margin-bottom:25px;
}

.stat-box{
background:linear-gradient(135deg,#27ae60,#2ecc71);
color:white;
padding:20px;
border-radius:10px;
width:220px;
font-size:18px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.search-box{
display:flex;
gap:10px;
margin-bottom:20px;
}

input,select{
padding:8px 10px;
border-radius:6px;
border:1px solid #ccc;
font-size:14px;
}

button{
background:#3498db;
border:none;
color:white;
padding:9px 18px;
border-radius:6px;
cursor:pointer;
font-size:14px;
}

button:hover{
background:#2980b9;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

th{
background:#34495e;
color:white;
padding:12px;
font-size:14px;
}

td{
padding:10px;
border-bottom:1px solid #eee;
}

tr:hover{
background:#f5f8fc;
}

.status-active{
color:green;
font-weight:bold;
}

.status-cancel{
color:red;
font-weight:bold;
}

.pagination{
margin-top:20px;
}

.pagination a{
padding:8px 14px;
background:#3498db;
color:white;
text-decoration:none;
border-radius:6px;
margin-left:5px;
font-size:14px;
}

.pagination a:hover{
background:#2980b9;
}

</style>

</head>

<body>

<div class="container">

<h2>ניהול מנויים</h2>

<div class="stats">

<div class="stat-box">
סה״כ מנויי שנה<br>
<b style="font-size:26px"><?php echo $totalYear; ?></b>
</div>

</div>

<form method="GET" class="search-box">

<input type="text" name="search" placeholder="חיפוש לפי שם משתמש"
value="<?php echo $search ?>">

<select name="type">
<option value="">כל סוגי המנויים</option>
<option value="سنه">מנוי שנה</option>
<option value="اشتراك ريسيفر">اشتراك ريسيفر</option>
</select>

<select name="sort">
<option value="DESC">חדש לישן</option>
<option value="ASC">ישן לחדש</option>
</select>

<button type="submit">סינון</button>

</form>

<table>

<tr>
<th>ID</th>
<th>שם משתמש</th>
<th>סוג מנוי</th>
<th>תאריך התחלה</th>
<th>תאריך סיום</th>
<th>ימים נשארו</th>
<th>סטטוס</th>
<th>נוצר בתאריך</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['subscription_type']; ?></td>

<td><?php echo $row['start_date']; ?></td>

<td><?php echo $row['end_date']; ?></td>

<td><?php echo $row['days_left']; ?></td>

<td>
<?php
if($row['status']=="ملغي"){
echo "<span class='status-cancel'>מבוטל</span>";
}else{
echo "<span class='status-active'>פעיל</span>";
}
?>
</td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

<div class="pagination">

<?php

for($i=1;$i<=$totalPages;$i++){

echo "<a href='?page=$i&search=$search&type=$type&sort=$sort'>$i</a>";

}

?>

</div>

</div>

</body>
</html>