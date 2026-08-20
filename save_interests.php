<?php
include "db.php";

$interests = $_POST['interests'];

foreach($interests as $interest){
    $sql = "INSERT INTO interests (interest) VALUES ('$interest')";
    $conn->query($sql);
}

header("Location: home.html");
?>