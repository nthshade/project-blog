<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["searchnumber"])) 
{
$searchnumber = filter_var(trim($_POST["searchnumber"]),FILTER_VALIDATE_INT);
if($searchnumber === false)
{
header("Location:dashboard.php?searchstatus=invalidinput");
exit();
}
session_start();
include "userconnect.php";
$sql = "SELECT id,title,content,image_url,post_datetime FROM $tb where id=?";
$stmt = $conn->prepare($sql);
if ($stmt) 
{
$stmt->bind_param("i",$searchnumber);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) 
{
$post = $result->fetch_assoc();
if ($post)
{
$_SESSION["post"] = $post;
header("Location:dashboard.php?searchstatus=searched&load=searchupdate&alsoload=update");
}
}
else
{
header("Location:dashboard.php?searchstatus=notsearched");
}
$stmt->close();
}
else 
{
echo "Error preparing statement: " . $conn->error;
}
$conn->close();
}
else
{
header("Location:dashboard.php?searchstatus=invalidinput");
}
?>