<?php
$host="localhost";
$user="root";
$pass="";
$db="security_db";
$conn=mysqli_connect($host,$user,$pass,$db);
if($conn->connect_error){
    die("Database Connection failed".$conn->connect_error);
}
?>