<?php 
echo "<pre>";
print_r($_POST);
echo "</pre>";

$dsn="mysql:host=localhost;charset=utf8;dbname=member_center";
$pdo=new PDO($dsn,'root','');


$sql="INSERT INTO `users` (`id`,`name`,`account`,`password`,`nickname`,`birthday`) 
                    VALUES(NULL,'{$_POST['name']}','{$_POST['account']}','{$_POST['password']}','{$_POST['nickname']}','{$_POST['birthday']}')";
echo $pdo->exec($sql);

header("location:../login.php");
?>