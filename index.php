<style>
    .category-count{
        border-collapse: collapse;
        border:3px double blue;
    }
    .category-count td{
        padding:3px 10px;
        text-align: center;
        border:1px solid #aaa;
    }
    .category-count tr:hover{
        background-color: lightgreen;
    }
</style>
<?php 
$dsn="mysql:host=localhost;charset=utf8;dbname=money";
$pdo=new PDO($dsn,'root','');

$sql="SELECT 
	`stories`.`id`, 
    stories.name as '店名',
    count(`transactions`.`id`) as '筆數'
FROM 
	`transactions`,
	`stories` 
where 
	`transactions`.`store` = `stories`.`id`
GROUP by 
	`transactions`.`store`    
";

$rows=$pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
/* echo "<pre>";
print_r($rows);
echo "</pre>"; */
echo "<table class='category-count'>";
echo "<tr>";
echo "<td>id</td>";
echo "<td>店名</td>";
echo "<td>筆數</td>";
echo "</tr>";

foreach($rows as $row){
    echo "<tr>";
    foreach($row as $idx => $data){
        echo "<td>";
        if($idx=='筆數'){
            echo sprintf("%03d",$data);
        }else{
            echo $data;
        }
        echo "</td>";
    }
    echo "</tr>";
}
echo "</table>";


$row=$pdo->query("select * from transactions where id=10")->fetchColumn(0);
echo $row;
/* echo "<pre>";
print_r($row);
echo "</pre>"; */