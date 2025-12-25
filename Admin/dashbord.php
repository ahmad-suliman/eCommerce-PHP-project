<?php
session_start();
if (isset($_SESSION['user'])){
include 'init.php';
$countUser=3;
$latestUser = getLatest('*','users','userId',$countUser);
$countItems = 3;
$latestItems = getLatest('*','items','id',limit: $countItems);
?>
<h1 class="title">Dashbord</h1>
<div class="container card-stat text-center">
    <div class="row">
        <div class="col-md-3">
            <div class="stat st-member">
                Total Member
                <span><a class="text-decoration-none" href="members.php"><?php  echo countItem('userId','users')?> </a></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat st-pending">
                Pending Member
                <span><a href="members.php?do=manage&page=pending"><?php echo checkItem('regstat','users',0);?></a></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat st-item">
                Total Items
                <span><a href="items.php?do=manage"><?php echo countItem('id','items');?></a></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat st-comment">
                Total Comments
                <span><a href="comments.php?do=manage"><?php echo countItem('c_id','comments');?></a></span>
            </div>
        </div>
    </div>
</div>
<div class="container latest">
    <div class="row">
        <div class="col-sm-6">
            <div class="card ">
                <div class="card-header"> Latest <?php echo $countUser;?> Regerstring User</div>
                    <div class="card-body">
                        <?php
                        echo '<ul class="list-unstyled latest-user">';
                        foreach ($latestUser  as $row){
                            echo '<li>'. $row['userName'] . '<a class="btn btn-success btn-edit float-end" href="members.php?do=edit&id='.$row['userId'].'">Edit</a></li>';
                        }
                        echo '</ul>';
                        ?>
                    </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card ">
                <div class="card-header">Latest Item Added</div>
                    <div class="card-body"> 
                        <?php
                        echo '<ul class="list-unstyled latest-user">';
                        if (!empty($latestItems)){
                          foreach ($latestItems as $row){
                            echo '<li>'. $row['name'] . '<a class="btn btn-success btn-edit float-end" href="items.php?do=edit&id='.$row['id'].'">Edit</a></li>';
                            }
                    }else{
                        echo '<li>There Is No Item To Show</li>';
                    }
                        echo '</ul>';
                        ?></div>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-sm-6">
            <div class="card ">
                <div class="card-header"> Latest Comments</div>
                    <div class="card-body">
                      <?php
                      $stmt = $con->prepare("SELECT comments.* , users.userName FROM comments
                                                     INNER JOIN users ON users.userId = comments.user_Id
                                                     ORDER BY c_id DESC
                                                     LIMIT 5");
                        $stmt->execute();
                        $latestComments = $stmt->fetchAll();
                        echo '<ul class="list-unstyled latest-comments">';
                        if(!empty($latestComments)){
                            foreach ($latestComments as $comment){
                                echo '<div class"comment">';
                                    echo '<span>'.$comment['userName'].'</span>';
                                    echo '<p>'.$comment['comment'].'</p>';
                                echo '</div>';
                            }
                        echo '</ul>';
                        }else{
                            echo '<li>There Is No Comments To Show</li>';
                        }
                      ?>    
                    </div>
            </div>
        </div>
    </div>
</div>
<?php
include 'logic/template/footer.php';
}
?>