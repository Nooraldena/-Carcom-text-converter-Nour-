<?php
include "../config/db.php";

$page = isset($_GET['page'])?(int)$_GET['page']:1;
$search = isset($_GET['search'])?$_GET['search']:"";
$limit = 6;
$offset = ($page-1)*$limit;

$where = "";
if($search!=""){
    $s = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$s%' OR phone LIKE '%$s%'";
}

$sql = "SELECT * FROM users $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    $user_id = $row['id'];
    // تحقق الاشتراك القريب
    $sub = $conn->query("SELECT end_date FROM subscriptions WHERE user_id='$user_id' AND status!='منتهي' ORDER BY end_date ASC LIMIT 1");
    $color="#2c3e50";
    if($sub->num_rows>0){
        $s = $sub->fetch_assoc();
        $days = (strtotime($s['end_date']) - time())/86400;
        if($days<=7){ $color="red"; }
    }

    echo "
    <div class='userCard' style='border-top:4px solid $color'>
        <h3>".htmlspecialchars($row['name'])."</h3>
        טלפון: ".htmlspecialchars($row['phone'])."<br>
        כתובת: ".htmlspecialchars($row['address'])."<br>
        הערות: ".htmlspecialchars($row['notes'])."<br><br>

        <button onclick='showSubscriptions($user_id)'>צפייה במנויים</button>

        <button class='editBtn'
            data-id='".htmlspecialchars($user_id,ENT_QUOTES)."'
            data-name='".htmlspecialchars($row['name'],ENT_QUOTES)."'
            data-phone='".htmlspecialchars($row['phone'],ENT_QUOTES)."'
            data-address='".htmlspecialchars($row['address'],ENT_QUOTES)."'
            data-notes='".htmlspecialchars($row['notes'],ENT_QUOTES)."'
        >עריכה</button>

        <button onclick='deleteUser($user_id)'>מחיקה</button>
    </div>";
}

// Pagination
$total = $conn->query("SELECT COUNT(*) as total FROM users $where")->fetch_assoc()['total'];
$pages = ceil($total/$limit);

echo "<div style='margin-top:20px;text-align:center'>";
echo $page>1 ? "<button onclick='loadUsers(1,\"$search\")'>&lt;&lt;</button>" : "<button disabled>&lt;&lt;</button>";
echo $page>1 ? "<button onclick='loadUsers(".($page-1).",\"$search\")'>&lt;</button>" : "<button disabled>&lt;</button>";
echo "<span style='margin:0 10px;font-weight:bold'>صفحة $page من $pages</span>";
echo $page<$pages ? "<button onclick='loadUsers(".($page+1).",\"$search\")'>&gt;</button>" : "<button disabled>&gt;</button>";
echo $page<$pages ? "<button onclick='loadUsers($pages,\"$search\")'>&gt;&gt;</button>" : "<button disabled>&gt;&gt;</button>";
echo "</div>";
?>

