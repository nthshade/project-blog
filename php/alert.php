<?php
$createstatus = $deletestatus = $searchstatus = $updatestatus = null;
if (isset($_GET["createstatus"])){$createstatus = $_GET["createstatus"];}
if (isset($_GET["deletestatus"])){$deletestatus = $_GET["deletestatus"];}
if (isset($_GET["searchstatus"])){$searchstatus = $_GET["searchstatus"];}
if (isset($_GET["updatestatus"])){$updatestatus = $_GET["updatestatus"];}
if ($createstatus === "created")
{
echo "<div class='alert alert-success alert-dismissible fade show text-center'><strong>Success!</strong> Post created successfully.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($createstatus === "notcreated")
{
echo "<div class='alert alert-info alert-dismissible fade show text-center'><strong>Error!</strong> Post not created.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($createstatus === "invalidinput")
{
echo "<div class='alert alert-danger alert-dismissible fade show text-center'><strong>Error!</strong> Invalid input.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($deletestatus === "deleted")
{
echo "<div class='alert alert-success alert-dismissible fade show text-center'><strong>Success!</strong> Post deleted successfully.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($deletestatus === "notdeleted")
{
echo "<div class='alert alert-info alert-dismissible fade show text-center'><strong>Error!</strong> Post doesn't exist.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($deletestatus === "invalidinput")
{
echo "<div class='alert alert-danger alert-dismissible fade show text-center'><strong>Error!</strong> Invalid input.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($searchstatus === "searched")
{
echo "<div class='alert alert-success alert-dismissible fade show text-center'><strong>Success!</strong> Post searched successfully.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($searchstatus === "notsearched")
{
echo "<div class='alert alert-info alert-dismissible fade show text-center'><strong>Error!</strong> Post doesn't exist.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($searchstatus === "invalidinput")
{
echo "<div class='alert alert-danger alert-dismissible fade show text-center'><strong>Error!</strong> Invalid input.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($updatestatus === "updated")
{
echo "<div class='alert alert-success alert-dismissible fade show text-center'><strong>Success!</strong> Post updated successfully.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($updatestatus === "notupdated")
{
echo "<div class='alert alert-info alert-dismissible fade show text-center'><strong>Error!</strong> Post not updated.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
if ($updatestatus === "invalidinput")
{
echo "<div class='alert alert-danger alert-dismissible fade show text-center'><strong>Error!</strong> Invalid input.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
?>