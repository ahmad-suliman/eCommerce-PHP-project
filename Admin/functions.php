<?php

/*pageTitle function  v 1.0
** this function set page title from pageTitle varibale
*/
function pageTiltle($pageTitle){
    return $pageTitle;
}

/* getAllFrom function v 1.0
** this function is a flexibel function you can use in all places
*/
function getAllFrom($faield , $table , $where = NULL , $and = NULL , $order , $ordering = 'ASC'){
    global $con;
    $stmt = $con->prepare("SELECT $faield FROM $table  $where $and ORDER BY $order $ordering");
    $stmt->execute();
    $items = $stmt->fetchAll();
    return $items;
}
/* check item function v 1.0
** check item that accept paramertar[$select,$from,$value]
** $select =contain the selected item from data 
** $from = contain the table name we need to select data
** $value = contain the value of the condition to excute on data
*/
function checkItem($select,$from ,$value){
global $con;
$stamt = $con->prepare("SELECT * FROM $from WHERE $select = :value");
$stamt->bindParam("value",$value);
$stamt->execute();
$count = $stamt->rowCount();

return $count;
}

/*
**count item function v 1.0
**count the items from table in database
**have 2 parmetar $Faield , $table
*/

function countItem($Faield,$table){
    global $con;
    $stmt1 = $con->prepare("SELECT COUNT($Faield) FROM $table");
    $stmt1->execute();
    return $stmt1->fetchColumn();
}

/* get latest item function v 1.0
**show us the last item we need like [user,comment,item]
**$select = faild to select 
** $table = the table we want to select from
**$order = the faild we want to order by  || DESC
**$limit = the limit of data we want to show up ||  5 be default
*/

function getLatest($select, $table, $order, $limit= 5){
    global $con;
    $stmt = $con->prepare("SELECT $select FROM $table ORDER BY $order DESC LIMIT $limit");
    $stmt->execute();
    $rows = $stmt->fetchAll();
    return $rows;
}

/* redirect fuction v 1.0
** that will redirect it to the prives or home page 
*/

function redirect($theMsg,$link,$time = 3){
    echo $theMsg ;
    if (isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] != ''){
        $link = $_SERVER['HTTP_REFERER'];
    }else{
        $link = 'index.php';
    }
    echo '<div class="alert alert-info">You will redirect to the '.$link. 'After '. $time . ' Second</div>';

    header("refresh: $time ;url= $link");
    exit();
}

/*get cat function v 1.0
**to select every row in categories table
*/
function getcat(){
    global $con;
    $stmt = $con->prepare("SELECT * FROM categories");
    $stmt->execute();
    $cats = $stmt->fetchAll();
    return $cats;
}

/*getItem function v 1.0 >> v 2.0 >> v 3.0
**this function to get item form DB
**where the item has the same id in cat
**the v 2.0 iswe add where paramrter that 
**will change the condition like we needed
** in v 3.0 we update the fuction that we add approve parm if
** equal to 1 we add somw condition 
*/

function getItem($where,$value,$approve = NULL){
    global $con;
    if ($approve == 1){
        $sql ="AND approve = 1";
    }else{
        $sql = NULL;
    }
    $stmt = $con->prepare("SELECT * FROM items WHERE $where = ?  $sql ORDER BY id DESC");
    $stmt->execute(array($value));
    $items = $stmt->fetchAll();
    return $items;
}

/*getCatName v 1.0
**the function will get the name of the category to
**put it in page
*/
function getCAtName($value){
    global $con;
    $stmt = $con->prepare("SELECT name FROM categories WHERE id =?");
    $stmt->execute(array($value));
    $cat=$stmt->fetchColumn();
    return $cat;

}

/*checkUserStatus function v 1.0
**the function will check on regstat in users table
**if the column is equal to zero that mein the user is not active
*/
function checkUserStatus($value){
    global $con;
    $stmtx = $con->prepare("SELECT userName , regstat FROM users WHERE userName = ? AND regstat = 0");
    $stmtx->execute(array($value));
    $status = $stmtx->rowCount();
    return $status;
}
?>