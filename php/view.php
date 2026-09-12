<?php
session_start();
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) 
{
header("Location:dashboard.php");
exit();
}
$host = "localhost";
$user = "user";
$pass = "";
$db = "blog_db";
$tb = "blog_posts";
try
{
$conn = new mysqli($host,$user,$pass,$db);
$sql = "SELECT id,title,content,image_url,post_datetime FROM $tb";
$result = $conn->query($sql);
$errorMessage = isset($_GET["error"]) && $_GET["error"] == "true";
}
catch (mysqli_sql_exception $e)
{
header("Location:home.php");
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>project-blog | view</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-dark">
<div class="container-fluid align-items-center sticky-top bg-secondary navbar">
<div class="col-6 text-left text-light">
<h1 class="h2"><a href="../index.php" style="color:inherit;text-decoration:none;">project-blog</a></h1>
</div>
<div class="col-6 text-right">
<a href="home.php" class="btn btn-dark" role="button">&larr; Back to Home</a>
</div>
</div>
<div class="container">
<?php
include "userconnect.php";
$sql = "SELECT id,title,content,image_url,post_datetime FROM $tb";
$result = $conn->query($sql);
if (isset($_POST["row_id"])) 
{
$row_id = $_POST["row_id"];
$query = "SELECT * FROM $tb WHERE id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $row_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc())
{
$image_url = !empty($row["image_url"]) ? $row["image_url"] : "../misc/placeholder.jpg";
echo "<div class='container-fluid mt-5 mb-5'>";
echo "<div class='card bg-transparent border-light'>";
echo "<img src='" . htmlspecialchars($image_url) . "' class='card-img-top' style='width:100%;height:auto;object-fit:cover;' alt='" . htmlspecialchars($row["image_url"]) . "'>";
echo "<div class='card-body text-light'>";
echo "<h3 class='card-title'>" . htmlspecialchars($row["title"]) . "</h3>";
echo "<p class='card-text'>" . nl2br(htmlspecialchars($row["content"])) . "</p>";
echo "<div><p class='card-text text-secondary'>" . htmlspecialchars($row["id"]) . " &vert; " . htmlspecialchars($row["post_datetime"]) . "</p></div>";
echo "</div>";
echo "</div>";
echo "</div>";
}
}
else 
{
header("Location:home.php");
}
?>
</div>
</body>
</html>