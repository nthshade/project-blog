<?php
include "credentials.php";
$host = $admin_hostname;
$user = $admin_username;
$pass = $admin_password;
$db = $database;
$tb = $table;
$conn = new mysqli($host,$user,$pass);
if ($conn->connect_error) 
{
die("Connection failed: " . $conn->connect_error);
}
?>