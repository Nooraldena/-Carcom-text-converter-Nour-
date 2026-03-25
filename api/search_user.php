<?php

include "../config/db.php";

$search = $_GET['search'];

$sql = "SELECT * FROM users 
WHERE name LIKE '%$search%' 
OR phone LIKE '%$search%'
LIMIT 10";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

echo "

<div onclick='selectUser(".$row['id'].",\"".$row['name']."\")'>

".$row['name']." - ".$row['phone']."

</div>

";

}

?>