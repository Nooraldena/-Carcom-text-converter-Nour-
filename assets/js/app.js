function showTab(tab){

document.querySelectorAll(".tab").forEach(t=>{
t.style.display="none";
});

document.getElementById(tab).style.display="block";

}

function addUser(){

$.ajax({

url:"api/add_user.php",
type:"POST",

data:{
name:$("#name").val(),
phone:$("#phone").val(),
address:$("#address").val(),
notes:$("#notes").val()
},

success:function(res){

$("#userMsg").html(res);

}

});

}

function loadUsers(page=1){

$.ajax({

url:"api/get_users.php",
type:"GET",

data:{page:page},

success:function(res){

$("#usersContainer").html(res);

}

});

}

function addSubscription(){

$.ajax({

url:"api/add_subscription.php",
type:"POST",

data:{
user_id:$("#user_id").val(),
type:$("#type").val(),
start:$("#start").val(),
end:$("#end").val(),
status:$("#status").val(),
notes:$("#subNotes").val()
},

success:function(res){

alert(res);

}

});

}