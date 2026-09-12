<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["updatenumber"]) && !empty($_POST["updatetitle"]) && !empty($_POST["updatecontent"])) 
{
$updatenumber = filter_var(trim($_POST["updatenumber"]),FILTER_VALIDATE_INT);
if($updatenumber === false)
{
header("Location:dashboard.php?updatestatus=invalidinput");
exit();
}
$updatetitle = trim($_POST["updatetitle"]);
$updatecontent = trim($_POST["updatecontent"]);
$updateimageurl = "";
if (isset($_FILES["updateimage"]) && $_FILES["updateimage"]["error"] === UPLOAD_ERR_OK) 
{
$targetdir = "../misc/uploads/";
$fileExtension = pathinfo($_FILES["updateimage"]["name"], PATHINFO_EXTENSION);
$newFileName = $updatenumber . "." . $fileExtension;
$targetfile = $targetdir . $newFileName;
if (move_uploaded_file($_FILES["updateimage"]["tmp_name"],$targetfile)) 
{
$updateimageurl = $targetfile;
} 
}
else
{
$path = "../misc/uploads/";
$file = glob($path . $updatenumber . ".*");
if (file_exists($file[0])) 
{
unlink($file[0]);
}
}
include "adminconnect.php";
$conn->select_db($db);
$sql="UPDATE $tb SET title=?,content=?,image_url=?,post_datetime=NOW() WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi",$updatetitle,$updatecontent,$updateimageurl,$updatenumber);
$stmt->execute();
if ($stmt->affected_rows > 0)
{
header("Location:dashboard.php?updatestatus=updated");
} 
else 
{
header("Location:dashboard.php?updatestatus=notupdated");
}
$conn->close();
}
else 
{
header("Location:dashboard.php?updatestatus=invalidinput");
}
?>