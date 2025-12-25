<?php
//connect with database
include 'Admin\connect.php'; 
$userSession ='';
if (isset($_SESSION['username'])){
    $userSession = $_SESSION['username'];
}

include 'Admin\functions.php';
 include 'logic\template\heder.php';





 ?>