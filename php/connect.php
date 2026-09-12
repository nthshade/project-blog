<?php
include "credentials.php";
$host = "localhost";
$user = "root";
$pass = "";
$db = $database;
$tb = $table;
$conn = new mysqli($host,$user,$pass);
if ($conn->connect_error) 
{
die("Connection failed: " . $conn->connect_error);
}
?>