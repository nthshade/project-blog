<?php
$pdo = new PDO("mysql:host=$host",$user,$pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$sql1 = $pdo->query("SELECT 1 FROM mysql.user WHERE User = '$admin_username' AND Host = '$admin_hostname'")->fetchColumn();
if (!$sql1)
{
$pdo->exec("CREATE USER '$admin_username'@'$admin_hostname' IDENTIFIED BY " . $pdo->quote($admin_password));
$pdo->exec("GRANT ALL PRIVILEGES ON *.* TO '$admin_username'@'$admin_hostname'");
}
$sql2 = $pdo->query("SELECT 1 FROM mysql.user WHERE User = '$user_username' AND Host = '$user_hostname'")->fetchColumn();
if (!$sql2)
{
$pdo->exec("CREATE USER '$user_username'@'$user_hostname' IDENTIFIED BY " . $pdo->quote($user_password));
$pdo->exec("GRANT SELECT ON *.* TO '$user_username'@'$user_hostname'");
}
if (!$sql1 && !$sql2)
{
echo "<div class='alert alert-success alert-dismissible fade show text-center'>User accounts have been created.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
else
{
echo "<div class='alert alert-info alert-dismissible fade show text-center'>User accounts already exist.<button type='button' class='close' data-dismiss='alert'>&times;</button></div>";
}
?>