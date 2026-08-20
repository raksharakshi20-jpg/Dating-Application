<?php
// Replace 'YOUR_PASSWORD_HERE' with the password you just typed
 $conn = new mysqli("localhost","root","rak@26","soulsync");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>