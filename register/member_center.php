<?php 
session_start();
if(!isset($_SESSION['login_status']) || $_SESSION['login_status']!=1){
    echo "<span style='color:red'>非法登入者</span>";
    header("location:login.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>會員中心</title>
</head>
<body>
<h2>歡迎<?= $_SESSION['login_account']; ?>登入使用</h2>    
</body>
</html>