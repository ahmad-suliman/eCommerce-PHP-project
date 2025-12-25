<?php
//connect with database
include 'connect.php'; 
 include 'logic/template/heder.php';
 include 'functions.php';
//if the page has var nonavbar that mine have not include the navbar
 if (!isset($nonavbar)){include 'logic/template/navbar.php';}
 ?>