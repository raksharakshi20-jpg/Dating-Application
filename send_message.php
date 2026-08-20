<?php
include "db.php";

$message = $_POST['message'];

$sql = "INSERT INTO chat (message) VALUES ('$message')";
$conn->query($sql);

echo "sent";
?>