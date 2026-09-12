<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["username"]) && !empty($_POST["password"])) 
{
include "credentials.php";
$valid_username = $username;
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
$input_username = $_POST["username"];
$input_password = $_POST["password"];
if ($input_username === $valid_username && password_verify($input_password, $hashed_password)) 
{
$_SESSION["loggedin"] = true;
header("Location:dashboard.php");
exit();
} 
else 
{
header("Location:home.php?error=true");
exit();
}
}
?>
