<?php
include "credentials.php";
$host = $user_hostname;
$user = $user_username;
$pass = $user_password;
$db = $database;
$tb = $table;
$conn = new mysqli($host,$user,$pass,$db);
if ($conn->connect_error) 
{
die("Connection failed: " . $conn->connect_error);
}
?>