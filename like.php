<?php
include "db.php";

$user = 1; // temporary
$liked_user = $_POST['liked_user'];

$sql = "INSERT INTO likes (user_id, liked_user_id)
VALUES ('$user','$liked_user')";

$conn->query($sql);

echo "Liked!";
?>