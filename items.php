<?php
session_start();
$pageTitle = 'items';
include 'init.php';
?>
<?php
//check for the item id from GET request is set and is numeric to passed to query 
$itemid = isset($_GET['itemId']) && is_numeric($_GET['itemId']) ? intval($_GET['itemId']) : 0;
$stmt = $con->prepare("SELECT items.* , 
                                                categories.name As category ,
                                                users.userName AS member
                                         FROM 
                                            items 
                                        INNER JOIN categories
                                            ON categories.id = items.cat_id
                                        INNER JOIN users
                                            ON users.userId = items.member_id
                                        WHERE 
                                                items.id =?
                                        AND 
                                                items.approve = 1");
$stmt->execute(array($itemid));
$items = $stmt->fetch();
if ($stmt->rowCount() > 0) {
?>
    <h1 class="title"><?php echo $items['name'] ?></h1>
    <div class="container">
        <div class="row list-items">
            <div class="col-md-3">
                <img src="<?php echo $items['image'] ?>" alt="this image for item">
            </div>
            <div class="col-md-9">
                <h3> <?php echo $items['name'] ?></h3>
                <p><span>Description </span>: <?php echo $items['description'] ?></p>
                <ul class="list-unstyled">
                    <li><span>Price </span>:$<?php echo $items['price'] ?></li>
                    <li><span>Country </span>: <?php echo $items['country_made'] ?></li>
                    <li><span>Added Date </span>:<?php echo $items['add_date'] ?></li>
                    <li><span>Member </span>: <?php echo $items['member'] ?></li>
                    <li><span>Category </span>: <a href="categories.php?pageId=<?php echo $items['cat_id'] ?>"><?php echo $items['category'] ?></a></li>
                    <?php
                    if (!empty($items['tags'])) {
                        $tag = explode(',', $items['tags']);
                    }
                    ?>
                    <li><span>Tags </span>:<?php
                                            if (!empty($tag)) {
                                                foreach ($tag  as $t) {
                                                    echo  '<a class="tag-link" href="tags.php?name=' . strtolower($t) . '">' . strtoupper($t) . '</a> ';
                                                }
                                            }

                                            ?> </li>
                </ul>
            </div>
        </div>
        <hr>
        <?php
        if (isset($_SESSION['username'])) {
        ?>
            <div class="row">
                <div class="col-md-9 offset-md-3">
                    <h2 class="text-center">Add Comment </h2>
                    <form action="<?php echo $_SERVER['PHP_SELF'] . '?itemId=' . $items['id'] ?>" method="POST">
                        <textarea name="comment" class="text-comment"></textarea>
                        <input class="btn btn-sm btn-primary" type="submit" value="Add Comment">
                    </form>
                <?php
                //CHECK IF USER COMES FROM POST  REQUEST
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    //get comment from request and filtered
                    $comment =  filter_var($_POST['comment'], FILTER_SANITIZE_STRING);
                    $itemid  = $items['id'];
                    $userCommented = $_SESSION['userId'];
                    //check if the comment is not empty
                    if (!empty($comment)) {
                        //if the comment is not empty then inserted to the DB
                        $stmt = $con->prepare("INSERT INTO comments 
                                                                            (comment,status,date_comment,item_id,user_Id) 
                                                                VALUES 
                                                                            (:comment,0,now(),:item,:user)");
                        $stmt->bindParam('comment', $comment);
                        $stmt->bindParam('item', $itemid);
                        $stmt->bindParam('user', $userCommented);
                        $stmt->execute();
                        if ($stmt) {
                            echo '<div class="alert alert-success mt-3">Comment Added</div>';
                        }
                    }
                }
            } else {
                echo '<a href=login.php>Login</a> Or <a href=login.php>Signup</a> Ao Add Comments';
            }
                ?>
                </div>
            </div>
            <hr>
            <?php
            $stmt = $con->prepare("SELECT comments.* , users.userName 
                                                FROM 
                                                    comments 
                                                INNER JOIN 
                                                    users
                                                ON
                                                    users.userId = comments.user_Id 
                                                WHERE 
                                                 
                                                    comments.item_id =?");
            $stmt->execute(array($items['id']));
            $comments = $stmt->fetchAll();

            foreach ($comments as $comment) { ?>
                <div class="row comment-box">
                    <div class="col-md-3 text-center">
                        <img class=" rounded-circle " src="img/a.jpg" alt="this photo for item">
                        <p><?php echo $comment['userName'] ?></p>
                    </div>
                    <div class="col-md-9 comment">
                        <p><?php echo $comment['comment'] ?></p>
                    </div>
                </div>
            <?php
            }
            ?>
    </div>
    </div>
<?php
} else {
    echo '<div class="alert alert-danger container mt-5">There IS No Such Id Or The Item Is Not Approved it</div> ';
}
?>
<?php include 'logic\template\footer.php'; ?>