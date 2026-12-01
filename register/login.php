<?php
if(isset($_GET['msg']) && $_GET['msg']==0){
    echo "<span style='color:red'>帳號或密碼錯誤</span>";
}

?>
<form action="api/chk_password.php" method="post">
    <div class="login-form">
        <label for="">帳號：</label>
        <input type="text" name="account" id="">
    </div>
    <div class="login-form">
        <label for="">密碼：</label>
        <input type="password" name="password" id="">
    </div>
    <div class="login-form">
        <input type="submit" value="登入">
        <input type="reset" value="重置">         
    </div>
</form>