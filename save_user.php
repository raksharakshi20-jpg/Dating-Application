<?php
include "db.php";

$name = $_POST['name'];
$age = $_POST['age'];
$email = $_POST['email'];
$gender = $_POST['gender'];

$sql = "INSERT INTO users (name, age, email, gender)
VALUES ('$name','$age','$email','$gender')";

if($conn->query($sql) === TRUE){
    header("Location: interests.html");
}else{
    echo "Error: " . $conn->error;
}
?>