<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>

<meta charset="UTF-8">
<title>Subscription Manager</title>
<link rel="stylesheet" href="./assets/css/style.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>


<!-- DASHBOARD -->

<div class="dashboard">

    <div class="stat">
    المستخدمين<br>
    <span id="totalUsers">0</span>
    </div>
    <div class="stat">
    الاشتراكات<br>
    <span id="totalSubs">0</span>
    </div>
    <div class="stat">
    تنتهي قريباً<br>
    <span id="expiring">0</span>
    </div>
    <div class="stat">
    💰₪ المبلغ الكلي<br>
    <span id="totalMoney">0</span> 
    </div>
    <div class="stat" id="ReloadDataBtn" onclick="ReloadDataBTN()" style="cursor:pointer;">
        🔄 רענן<br>
        <span id="expiring"></span>
    </div>
</div>
<script>



</script>


<!-- MENU -->

<div class="menu">

    <button onclick="showTab('addUser')">הוספת משתמש</button>
    <button onclick="showTab('addSub')">הוספת מנוי</button>
    <button onclick="showTab('viewUsers')">צפייה במשתמשים</button>
    <button onclick="showTab('viewReports')">דוח</button>

</div>

<div id="viewReports" class="tab">

<style>

body{
font-family:Segoe UI;
background:#eef1f5;
}

.container{
width:1200px;
margin:auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.search-box{
display:flex;
gap:10px;
margin-bottom:15px;
}

input,select{
padding:8px;
border:1px solid #ccc;
border-radius:5px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#34495e;
color:white;
padding:10px;
}

td{
padding:8px;
border-bottom:1px solid #eee;
text-align:center;
}

.price-input{
width:80px;
text-align:center;
}

.pagination{
margin-top:20px;
display:flex;
justify-content:center;
gap:5px;
}

.pagination button{
padding:6px 12px;
border:none;
background:#3498db;
color:white;
border-radius:5px;
cursor:pointer;
}

.total-paid{
font-weight:bold;
color:#27ae60;
}

</style>


<div class="container">

<h2>ניהול מנויים</h2>

<div class="search-box">

<input type="text" id="search" placeholder="חיפוש לפי שם">

<select id="type">
<option value="">כל הסוגים</option>
<option value="سنه">מנוי שנה</option>
<option value="اشتراك ريسيفر">ريسيفר</option>
<option value="5 سنين">5 سنين</option>
<option value="تجريبي">تجريبي</option>
</select>

<select id="status">
<option value="">כל הסטטוסים</option>
<option value="فعال">פעיל</option>
<option value="ملغي">מבוטל</option>
<option value="منتهي">נגמר</option>
</select>

<select id="sort">
<option value="DESC">חדש לישן</option>
<option value="ASC">ישן לחדש</option>
</select>

</div>

<div id="reportsTable"></div>

</div>


<script>

let page = 1;

function loadReports(){

let search = document.getElementById("search").value;
let type = document.getElementById("type").value;
let status = document.getElementById("status").value;
let sort = document.getElementById("sort").value;

fetch(`fetch_reports.php?page=${page}&search=${search}&type=${type}&status=${status}&sort=${sort}`)
.then(res=>res.text())
.then(data=>{
document.getElementById("reportsTable").innerHTML=data;
});

}

function changePage(p){
page=p;
loadReports();
}

function updatePrice(id,value){

fetch("update_price.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:`id=${id}&price=${value}`
})
.then(res=>res.text())
.then(()=>{
loadReports();
});

}

document.getElementById("search").addEventListener("input",()=>{page=1;loadReports();});
document.getElementById("type").addEventListener("change",()=>{page=1;loadReports();});
document.getElementById("status").addEventListener("change",()=>{page=1;loadReports();});
document.getElementById("sort").addEventListener("change",()=>{page=1;loadReports();});

loadReports();

</script>

</div>

<!-- ADD USER -->
<div id="addUser" class="tab">
    <h2>إضافة مستخدم</h2>
    <input type="text" id="name" placeholder="الاسم">
    <input type="text" id="phone" placeholder="رقم الهاتف">
    <input type="text" id="address" placeholder="العنوان">
    <textarea id="notes" placeholder="ملاحظات"></textarea>
    <br>
    <button onclick="addUser()">إضافة</button>
    <div id="userMsg"></div>

</div>



<!-- ADD SUBSCRIPTION -->

<div id="addSub" class="tab">
    <h2>إضافة اشتراك</h2>
    <div style="position:relative">
        <input type="text" id="searchUser" placeholder="ابحث عن مستخدم">
        <input type="hidden" id="user_id">
        <div id="userResults"></div>
    </div>
    <br>
    <select id="type">
        <option value="تجريبي">تجريبي</option>
        <option value="سنه">سنه</option>
        <option value="5 سنين">5 سنين</option>
        <option value="اشتراك ريسيفر">اشتراك ريسيفر</option>
    </select>
    <br>
    بداية الاشتراك<br>
    <input type="date" id="start">
    <br>
    نهاية الاشتراك<br>
    <input type="date" id="end">
    <br>

    <select id="status">
        <option value="فعال">فعال</option>
        <option value="منتهي">منتهي</option>
        <option value="ملغي">ملغي</option>
    </select>
    <br>
    <textarea id="subNotes" placeholder="ملاحظات"></textarea>
    <br>
    <button onclick="addSubscription()">إضافة الاشتراك</button>
</div>



<!-- VIEW USERS -->

<div id="viewUsers" class="tab">
    <h2>المستخدمين</h2>
    <input type="text" id="search" placeholder="بحث اسم او هاتف">
    <br><br>
    <div id="usersContainer"></div>
    <div id="pagination"></div>
</div>

<!-- Modal Edit User -->
<div id="editUserModal" class="modal">
    <div class="modal-content">
    <span class="close" onclick="closeEditModal()">X</span>
    <h3>تعديل المستخدم</h3>
    <input type="hidden" id="editUserId">
    <input type="text" id="editUserName" placeholder="الاسم"><br>
    <input type="text" id="editUserPhone" placeholder="رقم الهاتف"><br>
    <input type="text" id="editUserAddress" placeholder="العنوان"><br>
    <textarea id="editUserNotes" placeholder="ملاحظات"></textarea><br>
    <button onclick="updateUser()">تحديث</button>
    </div>
</div>

<!-- MODAL -->

<div id="subscriptionModal" class="modal">

    <div class="modal-content">

        <span class="close" onclick="closeModal()">X</span>

        <h3>اشتراكات المستخدم</h3>

        <div id="modalSubs"></div>
        <hr>

        <h3>تعديل الاشتراك</h3>

        <input type="hidden" id="edit_id">

        <select id="edit_type">
        <option value="تجريبي">تجريبي</option>
        <option value="سنه">سنه</option>
        <option value="5 سنين">5 سنين</option>
        <option value="اشتراك ريسيفر">اشتراك ريسيفر</option>
        </select>

        <br>

        بداية الاشتراك<br>
        <input type="date" id="edit_start">

        <br>

        نهاية الاشتراك<br>
        <input type="date" id="edit_end">

        <br>

        <select id="edit_status">
        <option value="فعال">فعال</option>
        <option value="منتهي">منتهي</option>
        <option value="ملغي">ملغي</option>
        </select>

        <br>

        <textarea id="edit_notes"></textarea>

        <br><br>

        <button onclick="updateSubscription()">حفظ التعديل</button>


    </div>

</div>



<script>

    document.addEventListener("DOMContentLoaded", function () {

    const fields = document.querySelectorAll("body form input, body form textarea");

    fields.forEach(function(field){
        field.setAttribute("autocomplete","off");
    });

    });


    /* ================== Tabs ================== */
    /* ================== Tabs ================== */
    function showTab(tab) {
        $(".tab").hide();
        $("#" + tab).show();

        // حفظ التاب المختار
        localStorage.setItem("activeTab", tab);
    }

    /* عند فتح الصفحة */
    $(document).ready(function () {
        let savedTab = localStorage.getItem("activeTab");

        if (savedTab) {
            showTab(savedTab);
        } else {
            showTab("viewUsers"); // التاب الافتراضي
        }
    });

    /* ================== إضافة مستخدم ================== */
    function addUser() {
        $.ajax({
            url: "api/add_user.php",
            type: "POST",
            data: {
                name: $("#name").val(),
                phone: $("#phone").val(),
                address: $("#address").val(),
                notes: $("#notes").val()
            },
            success: function(res) {
                $("#userMsg").html(res);
                loadUsers();
                loadStats();
            }
        });
    }

    /* ================== Autocomplete المستخدم للاشتراك ================== */
    $("#searchUser").keyup(function() {
        let value = $(this).val();
        if (value.length < 1) {
            $("#userResults").hide();
            return;
        }
        $.ajax({
            url: "api/search_user.php",
            data: { search: value },
            success: function(res) {
                $("#userResults").show().html(res);
            }
        });
    });

    function selectUser(id, name) {
        $("#user_id").val(id);
        $("#searchUser").val(name);
        $("#userResults").hide();
    }

    /* ================== إضافة اشتراك ================== */
    function addSubscription() {
        $.ajax({
            url: "api/add_subscription.php",
            type: "POST",
            data: {
                user_id: $("#user_id").val(),
                type: $("#type").val(),
                start: $("#start").val(),
                end: $("#end").val(),
                status: $("#status").val(),
                notes: $("#subNotes").val()
            },
            success: function(res) {
                alert(res);
                loadStats();
            }
        });
    }

    /* ================== عرض المستخدمين مع Pagination ================== */
    function loadUsers(page = 1, searchQuery = "") {
        $.ajax({
            url: "api/get_users.php",
            data: { page: page, search: searchQuery },
            success: function(res) {
                $("#usersContainer").html(res);
            }
        });
    }

    /* ================== بحث المستخدمين ================== */
    $("#search").on("keyup", function() {
        let query = $(this).val();
        loadUsers(1, query); // دائما من الصفحة 1 عند البحث
    });

    /* ================== عرض الاشتراكات ================== */
    function showSubscriptions(user_id) {
        $.ajax({
            url: "api/get_user_subscriptions.php",
            data: { user_id: user_id },
            success: function(res) {
                $("#modalSubs").html(res);
                $("#subscriptionModal").show();
            }
        });
    }

    function closeModal() {
        $("#subscriptionModal").hide();
    }

    /* ================== تعديل الاشتراك ================== */
    function editSub(id, type, start, end, status, notes) {
        $("#edit_id").val(id);
        $("#edit_type").val(type);
        $("#edit_start").val(start);
        $("#edit_end").val(end);
        $("#edit_status").val(status);
        $("#edit_notes").val(notes);
    }

    function updateSubscription() {
        $.ajax({
            url: "api/update_subscription.php",
            type: "POST",
            data: {
                id: $("#edit_id").val(),
                type: $("#edit_type").val(),
                start: $("#edit_start").val(),
                end: $("#edit_end").val(),
                status: $("#edit_status").val(),
                notes: $("#edit_notes").val()
            },
            success: function(res) {
                alert(res);
                $("#modalSubs").load(location.href + " #modalSubs>*", "");
            }
        });
    }

    /* ================== حذف الاشتراك ================== */
    function deleteSub(id) {
        if (!confirm("حذف الاشتراك؟")) return;
        $.post("api/delete_subscription.php", { id: id }, function() {
            $("#modalSubs").load(location.href + " #modalSubs>*", "");
            loadStats();
        });
    }

    /* ================== حذف المستخدم ================== */
    function deleteUser(id) {
        if (!confirm("حذف المستخدم؟")) return;
        $.post("api/delete_user.php", { id: id }, function() {
            loadUsers();
            loadStats();
        });
    }

    /* ================== تعديل المستخدم ================== */
    function editUser(id, name, phone, address, notes) {
        let newName = prompt("שם", name);
        let newPhone = prompt("טלפון", phone);
        let newAddress = prompt("כתובת", address);
        let newNotes = prompt("הערות", notes);

        $.post("api/update_user.php", {
            id: id,
            name: newName,
            phone: newPhone,
            address: newAddress,
            notes: newNotes
        }, function() {
            loadUsers();
        });
    }

    /* ================== Dashboard ================== */
    function loadStats() {
        $.get("api/dashboard_stats.php", function(data) {
            let d = JSON.parse(data);
            $("#totalUsers").text(d.users);
            $("#totalSubs").text(d.subs);
            $("#expiring").text(d.exp);
        });
    }

    /* ================== Initial Load ================== */
    $(document).ready(function() {
        loadUsers();
        loadStats();
    });


    /* فتح modal */
    function editUser(id,name,phone,address,notes){
        $("#editUserId").val(id);
        $("#editUserName").val(name);
        $("#editUserPhone").val(phone);
        $("#editUserAddress").val(address);
        $("#editUserNotes").val(notes);
        $("#editUserModal").show();
    }

    /* غلق modal */
    function closeEditModal(){
        $("#editUserModal").hide();
    }

    /* تحديث المستخدم */
    function updateUser(){
        $.ajax({
            url:"api/update_user.php",
            type:"POST",
            data:{
                id: $("#editUserId").val(),
                name: $("#editUserName").val(),
                phone: $("#editUserPhone").val(),
                address: $("#editUserAddress").val(),
                notes: $("#editUserNotes").val()
            },
            success:function(res){
                alert(res);
                closeEditModal();
                loadUsers();
                loadStats();
            }
        });
    }

    /* عند الضغط على زر editBtn */
    $(document).on("click",".editBtn",function(){
        let id = $(this).data("id");
        let name = $(this).data("name");
        let phone = $(this).data("phone");
        let address = $(this).data("address");
        let notes = $(this).data("notes");

        $("#editUserId").val(id);
        $("#editUserName").val(name);
        $("#editUserPhone").val(phone);
        $("#editUserAddress").val(address);
        $("#editUserNotes").val(notes);

        $("#editUserModal").show();
    });


 



function loadStats() {
    $.get("api/dashboard_stats.php", function(data) {
        // data כבר אובייקט!
        $("#totalUsers").text(data.users);
        $("#totalSubs").text(data.subs);
        $("#expiring").text(data.expiring); // שים לב לשם
        $("#totalMoney").text(data.money);

    });
}


function ReloadDataBTN(){
    // استدعاء دالة تحديث البيانات
    loadStats();
    // تأثير بصري للزر (دوران 360 درجة)
    const btn = document.getElementById("ReloadDataBtn");
    btn.style.transform = "rotate(360deg)";

    // إعادة الوضع الطبيعي بعد 500 مللي ثانية
    setTimeout(() => {
        btn.style.transform = "rotate(0deg)";
    }, 500);
}

setInterval(()=>{
loadStats();
},4000);
</script>


</body>
</html>

