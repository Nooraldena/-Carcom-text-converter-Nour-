<?php

include "../config/db.php";

$id = $_POST['id'];

$conn->query("DELETE FROM users WHERE id='$id'");

echo "deleted";

?>