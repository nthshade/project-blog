<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["title"]) && !empty($_POST["content"])) 
{
$title = trim($_POST["title"]);
$content = trim($_POST["content"]);
include "counter.php";
$imageurl = "";
if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) 
{
$targetdir = "../misc/uploads/";
$fileExtension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
$newFileName = $counter . "." . $fileExtension;
$targetfile = $targetdir . $newFileName;
if (move_uploaded_file($_FILES["image"]["tmp_name"],$targetfile)) 
{
$imageurl = $targetfile;
} 
}
include "adminconnect.php";
$conn->select_db($db);
$sql = "INSERT INTO $tb (title,content,image_url,post_datetime) VALUES (?,?,?,NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss",$title,$content,$imageurl);
$stmt->execute();
if ($stmt->affected_rows > 0)
{
header("Location:dashboard.php?createstatus=created");
} 
else 
{
header("Location:dashboard.php?createstatus=notcreated");
}
$conn->close();
} 
else 
{
header("Location:dashboard.php?createstatus=invalidinput");
}
?>
