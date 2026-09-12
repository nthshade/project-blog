<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["deletenumber"])) 
{
$deletenumber = filter_var(trim($_POST["deletenumber"]),FILTER_VALIDATE_INT);
if($deletenumber === false)
{
header("Location:dashboard.php?deletestatus=invalidinput");
exit();
}
$path = "../misc/uploads/";
$file = glob($path . $deletenumber . ".*");
if (file_exists($file[0])) 
{
unlink($file[0]);
}
include "adminconnect.php";
$conn->select_db($db);
$sql = "DELETE FROM $tb WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $deletenumber);
$stmt->execute();
if ($stmt->affected_rows > 0) 
{
header("Location:dashboard.php?deletestatus=deleted");
} 
else 
{
header("Location:dashboard.php?deletestatus=notdeleted");
}
conn->close();
}
else
{
header("Location:dashboard.php?deletestatus=invalidinput");
}
?>
