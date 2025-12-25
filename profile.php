<?php
$pageTitle = 'My Profile';
session_start();
include 'init.php';
if (isset($_SESSION['username'])){
    $getUserStmt = $con->prepare("SELECT * FROM users WHERE userName = ?");
    $getUserStmt->execute(array($_SESSION['username']));
    $info = $getUserStmt->fetch();
?>

<h1 class="title"> My Profile</h1>
<div class="information">
    <div class="container">
        <div class="card">
            <div class="card-header">My information | <a href="members.php?do=edit&id=<?php echo $info['userId'] ?>">Edit</a></div>
            <div class="card-body">
                Name : <?php echo $info['userName'] .'<br>'; ?>
                Full Name : <?php echo $info['fullName'] .'<br>'; ?>
                Email : <?php echo $info['email'].'<br>';  ?>
                Regester Date : <?php echo $info['Date'].'<br>';  ?>   
            </div>
        </div>
    </div>
</div>
<div class="latest-ads">
    <div class="container">
        <div class="card">
            <div class="card-header">Latest Ads  - <a href="newItem.php">Add New Item</a></div>
            <div class="card-body">  
                <?php
                $items = getItem('member_id',$info['userId']);
                if (!empty($items)){
                    echo '<div class="row">';
                foreach($items as $item){
                    echo '<div class="col-sm-6 col-md-3">';
                        echo '<div class="card mb-3">';
                            echo '<div class="thumbnail item-box">';
                            if ($item['approve'] == 0){echo '<p>Waiting For approve</p>';}
                                echo '<img class="card-img-top"  src="img/a.jpg" alt="this photo for item">';
                                echo '<span>$'.$item['price'].'</span>';
                                echo '<div class="card-body">';
                                    echo '<h3 class="card-title"><a href=items.php?itemId='.$item['id'].'>'.$item['name'].'</a></h3>';
                                    echo '<p class="card-text">'.$item['description'].'</p>';
                                    echo '<p class="date-item">'.$item['add_date'].'</p>';
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>'; 
                }
                    echo '</div>';
                echo '</div>';
            echo '</div>';
            echo '</div>';
            }else{
                echo 'There Is  No Item To Show';
            }
                ?>
            </div>
        </div>
</div>
</div>
<div class="latest-comments">
    <div class="container">
        <div class="card">
            <div class="card-header">Latest Comment</div>
            <div class="card-body">
               <?php
                $stmt = $con->prepare("SELECT * FROM comments WHERE user_Id = ?");
                $stmt->execute(array($info['userId']));
                $comments = $stmt->fetchAll();
                if (!empty($comments)){
                foreach($comments as $comment){
                    echo $comment['comment'] . '<br>';
                }
                }else{
                echo 'There Is No Comments To Show ';
                }
               ?>
            </div>
        </div>
    </div>
</div>
<?php 
}else{
    header("location: login.php");
    exit();
}
include 'logic\template\footer.php'; ?>