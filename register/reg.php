<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>會員註冊</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
    <a href="index.php" class="logo">會員系統</a>
    <div class="links">
        <a href="reg.php" class="primary">註冊</a>
        <a href="login.php">登入</a>
    </div>
</nav>

<div class="card">
    <h2>會員註冊</h2>
    <form action="api/reg.php" method="post">
        <div class="row">
            <label for="name">姓名</label>
            <input type="text" name="name" id="name" required>
        </div>
        <div class="row">
            <label for="account">帳號</label>
            <input type="text" name="account" id="account" required>
        </div>
        <div class="row">
            <label for="password">密碼</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="row">
            <label for="nickname">暱稱</label>
            <input type="text" name="nickname" id="nickname">
        </div>
        <div class="row">
            <label for="birthday">生日</label>
            <input type="date" name="birthday" id="birthday">
        </div>
        <div class="btns">
            <input type="submit" value="註冊" class="btn">
            <input type="reset" value="重置" class="btn gray">
        </div>
    </form>
    <p class="tip">已經有帳號了？<a href="login.php">前往登入</a></p>
</div>
</body>
</html>
