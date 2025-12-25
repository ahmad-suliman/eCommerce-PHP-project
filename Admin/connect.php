<?php
//This File To Connect The DataBase With The Application Using PDO
$dsn = 'mysql: host=localhost; dbname=shop';
$user = 'root';
$password ='';
try{
    $con =new PDO($dsn,$user,$password);
}
catch(PDOException $e){
   echo 'there is errror' . $e->getMessage();
}
