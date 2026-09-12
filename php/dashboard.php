<?php
session_start();
if ($_SESSION["loggedin"] !== true) 
{
header("Location:home.php");
exit();
}
$post = $_SESSION["post"] ?? null;
unset($_SESSION["post"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>project-blog | dashboard</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-dark">
<div class="container-fluid align-items-center sticky-top bg-secondary navbar mb-5">
<div class="col-6 text-left text-light">
<h1 class="h2"><a href="../index.php" style="color:inherit;text-decoration:none;">project-blog</a></h1>
</div>
<div class="col-6 text-right">
<form action="logout.php" method="POST">
<button type="submit" class="btn btn-dark">Log out</button>
</form>
</div>
</div>
<?php 
include "userconnect.php";
include "alert.php"; 
?>
<div class="container-fluid mb-4">
<div class="jumbotron">
<h2 class="h3 mb-3">Admin Dashboard</h2>
<?php
include "credentials.php";
echo "<p><strong>Username: </strong>$username<br><strong>Password: </strong>$password</p>";
$sql = "SELECT COUNT(*) AS total_rows FROM $tb";
$result = $conn->query($sql);
if ($result) 
{
$row = $result->fetch_assoc();
$totalRows = $row["total_rows"];
echo "<p><strong>Total Posts: </strong>" . $totalRows . "</p>";
} 
else 
{
echo "<p><strong>Total Posts: <strong>" . $conn->error . "</p>";
}
$conn->close();
?>
</div>
</div>
<div class="container-fluid">
<div class="d-flex flex-column justify-content-center align-items-center" id="accordion">
<div class="container-fluid py-4 border border-light rounded">
<div class="container-fluid d-flex align-items-center">
<div class="col-6 text-left text-light">
<h2 class="h3">Create a Post</h2>
</div>
<div class="col-6 text-right"> 
<button type="button" class="btn btn-primary" onclick="expand('create');">Click Here&#33;</button>
</div>
</div>
<div id="create" class="container-fluid collapse mt-4" data-parent="#accordion">
<div class="container-fluid">
<form action="create.php" method="POST" enctype="multipart/form-data">
<div class="form-group">
<label for="title" class="text-light">Title</label>
<input type="text" class="form-control" placeholder="Enter title..." name="title" id="title" required>
</div>
<div class="form-group">
<label for="content" class="text-light">Content</label>
<textarea class="form-control" placeholder="Compose..." rows="5" name="content" id="content" required></textarea>
</div>
<div class="form-group">
<div class="custom-file">
<label class="custom-file-label" for="image">Choose image (optional)</label>
<input type="file" class="custom-file-input" name="image" id="image">
</div>
</div>
<div class="form-group d-flex">
<button type="submit" class="btn btn-primary w-50 mr-1">Create</button>
<button type="reset" class="btn btn-outline-light w-50 ml-1">Clear</button>
</div>
</form>
</div>
</div>
</div>
<div class="container-fluid py-4 border border-light rounded">
<div class="container-fluid d-flex align-items-center">
<div class="col-6 text-left text-light">
<h2 class="h3">Delete a Post</h2>
</div>
<div class="col-6 text-right"> 
<button type="button" class="btn btn-primary" onclick="expand('delete');">Click Here&#33;</button>
</div>
</div>
<div id="delete" class="container-fluid collapse mt-4" data-parent="#accordion">
<div class="container-fluid">
<form action="delete.php" method="POST">
<div class="form-group">
<label for="deletenumber" class="text-light">Delete Post</label>
<input type="text" class="form-control" placeholder="Enter Post ID to delete" name="deletenumber" id="deletenumber" required>
</div>
<div class="form-group d-flex">
<button type="submit" class="btn btn-primary w-50 mr-1">Delete</button>
<button type="reset" class="btn btn-outline-light w-50 ml-1">Clear</button>
</div>
</form>
</div>
</div>
</div>
<div class="container-fluid  py-4 border border-light rounded">
<div class="container-fluid d-flex align-items-center">
<div class="col-6 text-left text-light">
<h2 class="h3">Search/Update a Post</h2>
</div>
<div class="col-6 text-right"> 
<button type="button" class="btn btn-primary" onclick="expand('searchupdate');">Click Here&#33;</button>
</div>
</div>
<div id="searchupdate" class="container-fluid collapse mt-4" data-parent="#accordion">
<div class="container-fluid">
<form action="search.php" method="POST">
<div class="form-group">
<label for="searchnumber" class="text-light">Search Post</label>
<input type="text" class="form-control" placeholder="Enter Post ID to search" name="searchnumber" id="searchnumber" required>
</div>
<div class="form-group d-flex">
<button type="submit" class="btn btn-primary w-50 mr-1 ">Search</button>
<button type="reset" class="btn btn-outline-light w-50 ml-1" onclick="$('#update').collapse('hide');">Clear</button>
</div>
</form>
</div>
<div id="update" class="container-fluid collapse" data-parent="#searchupdate">
<form action="update.php" method="POST" enctype="multipart/form-data">
<div class="form-group">
<label for="updatenumber" class="text-light">Update Post</label>
<input type="text" class="form-control" placeholder="Enter Post ID to update" name="updatenumber" id="updatenumber" value="<?=htmlspecialchars($post["id"] ?? "")?>" required readonly>
</div>
<div class="form-group">
<label for="updatetitle" class="text-light">Title</label>
<input type="text" class="form-control" placeholder="Enter title..." name="updatetitle" id="updatetitle" value="<?=htmlspecialchars($post["title"] ?? "")?>" required>
</div>
<div class="form-group">
<label for="updatecontent" class="text-light">Content</label>
<textarea class="form-control" placeholder="Compose..." rows="5" name="updatecontent" id="updatecontent" required><?=htmlspecialchars($post["content"] ?? "")?></textarea>
</div>
<div class="form-group">
<div class="custom-file">
<label class="custom-file-label" for="updateimage">Choose image (optional)</label>
<input type="file" class="custom-file-input" name="updateimage" id="updateimage">
</div>
</div>
<div class="form-group d-flex">
<button type="submit" class="btn btn-primary w-50 mr-1">Update</button>
<button type="reset" class="btn btn-outline-light w-50 ml-1" onclick="$(this).closest('form').find('input[name=\'updatetitle\'],textarea').val('');return false;">Clear</button>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
<script src="../js/jquery.slim.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script>
$(".custom-file-input").on("change", function() {
var fileName = $(this).val().split("\\").pop();
$(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});
</script>
<script>
const params = new URLSearchParams(window.location.search);
const target = $("#"+params.get("load"));
const anothertarget = $("#"+params.get("alsoload"));
if (target && anothertarget)
{
anothertarget.one("shown.bs.collapse",function(){target[0].scrollIntoView({behavior:"smooth",block:"start"});});
target.collapse("show");
anothertarget.collapse("show");
}
function expand(elementid)
{
const element=$("#"+elementid);
if(element.hasClass("show"))
{
element.collapse("hide");
}
else
{
element.one("shown.bs.collapse",function(){element[0].scrollIntoView({behavior:"smooth",block:"start"});});
element.collapse("show");
}
}
</script>
</body>
</html>