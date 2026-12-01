<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>會員登入</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
    <a href="index.php" class="logo">會員系統</a>
    <div class="links">
        <a href="reg.php">註冊</a>
        <a href="login.php" class="primary">登入</a>
    </div>
</nav>

<div class="card">
    <h2>會員登入</h2>
    <?php
    if(isset($_GET['msg']) && $_GET['msg']==0){
        echo "<div class='msg'>帳號或密碼錯誤</div>";
    }
    ?>
    <form action="api/chk_password.php" method="post">
        <div class="row">
            <label for="account">帳號</label>
            <input type="text" name="account" id="account" required>
        </div>
        <div class="row">
            <label for="password">密碼</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="btns">
            <input type="submit" value="登入" class="btn">
            <input type="reset" value="重置" class="btn gray">
        </div>
    </form>
    <p class="tip">還沒有帳號？<a href="reg.php">立即註冊</a></p>
</div>
</body>
</html>
