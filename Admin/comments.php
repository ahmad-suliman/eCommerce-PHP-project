<?php
session_start();
if (isset($_SESSION['user'])){
 include 'init.php';
 $do = isset($_GET['do'])? $_GET['do'] : 'manage';
 include 'logic/template/footer.php';
 //manage page
 if($do == 'manage'){
    $stmt = $con->prepare("SELECT comments.* , items.name AS itemName,users.userName  FROM comments
                                    INNER JOIN items ON items.id = comments.item_id
                                    INNER JOIN users ON users.userId = comments.user_Id");
    $stmt->execute();
    $comments = $stmt->fetchAll();
    if(!empty($comments)){
    ?>
    <h1 class="title">Manage Comments</h1>
    <div class="container">
        <table class="main-table table table-bordered text-center">
            <tr>
                <td>ID</td>
                <td>Comment</td>
                <td>Comment Date</td>
                <td>Item</td>
                <td>Member</td>
                <td>Maanage Comment</td>
           </tr>
           <?php
                foreach ($comments as $comment){
                    echo '<tr>';
                        echo '<td>'. $comment['c_id'] .'</td>';
                        echo '<td>'. $comment['comment'] .'</td>';
                        echo '<td>'. $comment['date_comment'] .'</td>';
                        echo '<td>'. $comment['itemName'] .'</td>';
                        echo '<td>'. $comment['userName'] .'</td>';
                        echo '<td>
                                <a class="btn btn-success" href="comments.php?do=edit&comid='.$comment['c_id'].'"> Edit</a>
                                <a class="btn btn-danger conform" href="comments.php?do=delete&comid='.$comment['c_id'].'">Delete</a>';
                                if ($comment['status'] == 0){
                                    echo '<a class="btn btn-info active" href="comments.php?do=approve&comid='.$comment['c_id'].'">Approve</a>';
                                }
                              echo '</td>';

                    echo '</tr>';
                }
           ?>
        </table> 
    </div>
    <?php
    }else{
        echo '<div class="alert alert-info container mt-5 text-center p-5 font">There Is No Comments To Show </div>';
    }
 }elseif ($do == 'edit'){
    $comid = isset($_GET['comid']) && is_numeric($_GET['comid']) ? intVal($_GET['comid']):0;
    $stmt = $con->prepare("SELECT * FROM comments WHERE c_id= ?");
    $stmt->execute(array($comid));
    $rowComment = $stmt->fetch();
    if($stmt->rowCount() > 0){
        echo '<h1 class="title">Edit Comment</h1>';
        echo '<div class="container">';
        ?>
        <form action="?do=update" method="post">
            <input type="hidden" name="comid" value="<?php echo $rowComment['c_id'];?>">
            <label ><b>Comment :</b></label>
            <textarea class="form-control w-50" type="text" name="comment" ><?php echo $rowComment['comment'];?></textarea>
            <input class="btn btn-primary mt-3" type="submit" value="Save">
        </form>
        <?php
        echo '<div>';
    }else{
        echo '<div class="container mt-5">';
            $theMsg = '<div class="alert alert-danger">There Is No Such ID</div>';
            redirect($theMsg,'index.php');
        echo '</div>';
    }
 }elseif($do == 'update'){
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $comid   = $_POST['comid'];
        $comment = $_POST['comment'];
        $stmt = $con->prepare("UPDATE comments SET comment =:comment WHERE c_id = :id");
        $stmt->bindParam('comment',$comment);
        $stmt->bindParam('id',$comid);
        $stmt->execute();
        echo '<div class="container mt-5">';
            $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' Comment Updated</div>';
            redirect($theMsg,'back');
        echo '</div>';
    }else{
        echo '<div class="container mt-5">';
            $theMsg = '<div class="alert alert-danger">You Can\'t Enter To The Page Directly</div>';
            redirect($theMsg,'index.php');
        echo '</div>';
    }
 }elseif ($do == 'delete'){
    echo '<h1 class="title">Delete Comment</h1>';
    //check if the id that come from GET request is exist and numeric
    $comid =isset($_GET['comid']) && is_numeric($_GET['comid']) ? intVal($_GET['comid']) : 0 ;
    //check if there is comment has the same id in GET request 
    $check = checkItem('c_id','comments',$comid);
    if ($check > 0){
        $stmt2 = $con->prepare("DELETE FROM comments WHERE c_id = :id");
        $stmt2->bindParam('id',$comid);
        $stmt2->execute();
        echo '<div class="container mt-5">';
            $theMsg = '<div class="alert alert-success">'.$stmt2->rowCount().' Comment Deleted</div>';
            redirect($theMsg,'back');
        echo '</div>';
    }else {
        echo '<div class="container mt-5">';
        $theMsg = '<div class="alert alert-danger">There Is No Such ID</div>';
        redirect($theMsg,'index.php');
        echo '</div>';
    }
 }elseif ($do == 'approve'){
    echo '<h1 class="title">Approve Comment</h1>';
    //check if the id that come from GET request is exist and numeric
    $comid =isset($_GET['comid']) && is_numeric($_GET['comid']) ? intVal($_GET['comid']) : 0 ;
    //check if there is comment has the same id in GET request 
    $checkComment = checkItem('c_id','comments',$comid);
    if ($checkComment > 0){
        $stmt = $con->prepare("UPDATE comments SET status = 1 WHERE c_id =:id");
        $stmt->bindParam('id',$comid);
        $stmt->execute();
        echo '<div class="container mt-5">';
            $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' Comment Approved</div>';
            redirect($theMsg,'back');
        echo '</div>';
    }else {
    echo '<div class="container mt-5">';
        $theMsg = '<div class="alert alert-danger">There Is No Such ID</div>';
        redirect($theMsg,'index.php');
    echo '</div>';
    }
}
}else{
    header("location: index.php");
    exit();
}
?>