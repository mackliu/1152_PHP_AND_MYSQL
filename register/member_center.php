<?php 
session_start();
if(!isset($_SESSION['login_status']) || $_SESSION['login_status']!=1){
    header("location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>會員中心</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
    <a href="index.php" class="logo">會員系統</a>
    <div class="links">
        <a href="logout.php" class="primary">登出</a>
    </div>
</nav>

<div class="card welcome">
    <div class="avatar"><?= htmlspecialchars(mb_substr($_SESSION['login_account'], 0, 1)); ?></div>
    <h2>歡迎 <?= htmlspecialchars($_SESSION['login_account']); ?> 登入使用</h2>
    <p>這裡是您的會員中心</p>
    <a href="logout.php" class="btn gray">登出</a>
</div>
</body>
</html>
