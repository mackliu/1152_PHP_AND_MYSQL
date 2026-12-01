<?php 

$dsn="mysql:host=localhost;charset=utf8;dbname=member_center";
$pdo=new PDO($dsn,'root','');

$sql="SELECT count(*) FROM `users` WHERE `account`='{$_POST['account']}' AND `password`='{$_POST['password']}'";
$chk=$pdo->query($sql)->fetchColumn();

if($chk){
    session_start();
    $_SESSION['login_account']=$_POST['account'];
    $_SESSION['login_status']=1;
    header("location:../member_center.php");
}else{
    header("location:../login.php?msg=0");
}

?>