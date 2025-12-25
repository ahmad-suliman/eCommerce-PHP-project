<?php
    session_start();
    if (isset($_SESSION['user'])){
        include 'init.php';
        $do = isset($_GET['do'])? $_GET['do'] : 'manage';
        if($do == 'manage'){
            $stamt = $con->prepare("SELECT items.* , categories.name AS catName ,users.userName FROM items
                                            INNER JOIN categories ON categories.id = items.cat_id
                                            INNER JOIN users ON users.userId = items.member_id");
        $stamt->execute();
        $rows = $stamt->fetchAll();
        if (!empty($rows)){
?>
<h4 class="title">MAGAGE Items</h4>
   <main class="container">
   <div class="table-responsive">
    <table class=" main-table table table-bordered text-center ">
      <tr>
         <td>ID</td>
         <td>Name</td>
         <td>Description</td>
         <td>Price</td>
         <td>Country Made</td>
         <td>Date</td>
         <td>Category</td>
         <td>Member</td>
         <td>MANAGE Item</td>
      </tr>
    <?php
    // loop in the rows cuming from database and show them in table to look good
    foreach($rows as $row ){
      echo '<tr>
         <td>'.$row['id'].'</td>
         <td>'.$row['name'].'</td>
         <td>'.$row['description'].'</td>
          <td>'.$row['price'].'</td>
           <td>'.$row['country_made'].'</td>
            <td>'.$row['add_date'].'</td>
            <td>'.$row['catName'].'</td>
            <td>'.$row['userName'].'</td>
         <td>
         <a class="btn btn-success" href="items.php?do=edit&id='.$row['id'].'">Edit</a>
         <a class="btn btn-danger conform" href="items.php?do=delete&id='.$row['id'].'">Delete</a>';
         if ($row['approve'] == 0){
            echo '<a class="btn btn-info active" href="items.php?do=approve&id='.$row['id'].'">Approve</a>';
         }
         echo '</td></tr>';
    }
    ?> 
    </table>
    </div>
    <?php
        }else{
            echo '<div class="alert alert-info container mt-5 text-center p-5 font">There Is No Items To Show </div>';
        }
        echo '<div class="container">';
             echo '<a class="btn btn-sm btn-primary" href="?do=add"><i class="fa fa-plus fa-lg"></i> Add New Items</a>';
        echo '</div>';
    }elseif ($do == 'add'){
        ?>
        <h1 class="title">Add Items</h1>
        <div class="container">
            <form action="?do=insert" method="post">
                <label><b>Name : </b></label>
                <input class="form-control w-50" type="text" name="name" required>
                <label><b>description : </b></label>
                <input class="form-control w-50" type="text" name="description" required>
                <label><b>Price : </b></label>
                <input class="form-control w-50" type="text" name="price" required>
                <label><b>Country : </b></label>
                <input class="form-control w-50" type="text" name="country" required>
                <label><b>Status : </b></label>
                <select name="status" class="form-control w-50">
                    <option value="0">...</option>
                    <option value="1">New</option>
                    <option value="2">Old</option>
                    <option value="3">Very Old</option>
                </select>
                <label><b>category : </b></label>
                <select name="category" class="form-control w-50">
                    <option value="0">...</option>
                    <?php 
                        $cats = getAllFrom('*' ,'categories' ,'where parent =0' ,'','id');
                        $child = getAllFrom('*' ,'categories' ,'' ,'','id');
                            foreach ($cats as $cat){
                                
                                echo '<option value="'.$cat['id']. '">'.$cat['name'].'</option>';
                                foreach ($child as $c){
                                    if ($cat['id'] == $c['parent']){
                                        echo '<option value="'.$c['id']. '">-- '.$c['name'].'</option>';
                                    }
                                }                                       
                            }
                    ?>
                </select>
                <label><b>Member : </b></label>
                <select name="member" class="form-control w-50">
                    <option value="0">...</option>
                    <?php 
                        $stmt = $con->prepare("SELECT * FROM users");
                        $stmt->execute();
                        $users = $stmt->fetchAll();
                        foreach ($users as $user){
                            echo '<option value="'.$user['userId'].'">'.$user['userName'].'</option>';
                        }
                    ?>
                </select>
                <input type="submit" class="btn btn-primary mt-4" value="INSERT">
            </form>
        </div>
    <?php
    }elseif ($do == 'insert'){
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            echo '<h1 class="title">Insert Items</h1>';
            echo '<div class="container">';
            $name       = $_POST['name'];
            $dec        = $_POST['description'];
            $price      = $_POST['price'];
            $country    = $_POST['country'];
            $status     = $_POST['status'];
            $user       = $_POST['member'];
            $cat        = $_POST['category'];   
            $formerror = array();
            if (empty($name)){
                $formerror[] = "you can't leave <strong>Name</strong> emty";
               }
               if (empty($dec)){
                $formerror[] = "you can't leave <strong>Description</strong> emty";
               }
               if (empty($price)){
                $formerror[] = "you can't  leave <strong> Price</strong> emty";
               }
               if (empty($country)){
                $formerror[] = "you can't leave <strong>Country</strong> emty";
               }
               if ($status == 0 ){
                $formerror[] = "you must to chooes <strong>Status</strong>";
               }
               if ($user == 0 ){
                $formerror[] = "you must to chooes <strong>Memner</strong>";
               }
               if ($cat == 0 ){
                $formerror[] = "you must to chooes <strong>Category</strong>";
               }
               foreach($formerror as $error){
                $theMsg = '<div class="alert alert-danger ">'.$error .'</div>';
                redirect($theMsg,'back');
               }
               if (empty($formerror)){
                $stmt = $con->prepare("INSERT INTO items
                                                    (name,description,price,country_made,status,add_date,cat_id,member_id) 
                                             VALUES (:name,:dec,:price,:country,:stat,now(),:cat,:member)");
                $stmt->execute(array(
                    'name'     => $name,
                    'dec'      => $dec,
                    'price'    => $price,
                    'country'  => $country,
                    'stat'     => $status,
                    'cat'      => $cat,
                    'member'   => $user  
                ));
                $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' ROW INSERTED</div>';
                redirect($theMsg,'back');
               }
               echo '</div>';
        }else {
            echo '<div class="container">';
            $theMsg = '<div class="alert alert-danger">You Can Not Enter To The Page Directly</div>';
            redirect($theMsg,'index.php');
            echo '</div>';
        }   
    }elseif ($do == 'edit'){
        $itemid = $_GET['id'] && is_numeric($_GET['id'])?intval($_GET['id']) : 0;
        $stmt =  $con->prepare("SELECT * FROM items WHERE id = ?");
        $stmt->execute(array($itemid));
        $items = $stmt->fetch();
        $check = $stmt->rowCount();
        if($check > 0){ ?>
            <h1 class="title">Edit Items</h1>
            <div class="container">
                <form action="?do=update" method="post">
                    <input type="hidden" name="itemid" value="<?php echo $itemid; ?>">
                    <label><b>Name : </b></label>
                    <input class="form-control w-50" type="text" name="name" value="<?php echo $items['name'] ?>">
                    <label><b>description : </b></label>
                    <input class="form-control w-50" type="text" name="description" value="<?php echo $items['description'] ?>" >
                    <label><b>Price : </b></label>
                    <input class="form-control w-50" type="text" name="price" value="<?php echo $items['price'] ?>">
                    <label><b>Country : </b></label>
                    <input class="form-control w-50" type="text" name="country" value="<?php echo $items['country_made'] ?>">
                    <label><b>Status : </b></label>
                    <select name="status" class="form-control w-50">
                        <!--check if the status coulmn equal to value set the faild selected -->
                        <option value="1" <?php if($items['status'] == 1){echo 'selected';} ?>>New</option>
                        <option value="2" <?php if($items['status'] == 2){echo 'selected';} ?>>Old</option>
                        <option value="3" <?php if($items['status'] == 3){echo 'selected';} ?>>Very Old</option>
                    </select>
                    <label><b>category : </b></label>
                    <select name="category" class="form-control w-50">
                        <?php 
                            $cats = getAllFrom('*','categories','','','id');
                            foreach ($cats as $cat){
                                //check if the value of faeild equal the foreign key in datacase set the name of cat that in the DB
                                echo '<option value="'.$cat['id'].'"';
                                if ($items['cat_id'] == $cat['id']){echo 'selected';}
                                echo '>'.$cat['name'].'</option>';
                            }
                        ?>
                    </select>
                    <label><b>Member : </b></label>
                    <select name="member" class="form-control w-50">
                        <?php 
                            $users = getAllFrom('*','users','','','userId');
                            foreach ($users as $user){
                                //check if the value of faeild equal the foreign key in datacase set the name of member that in the DB
                                echo '<option value="'.$user['userId'].'"';
                                if ($items['member_id'] == $user['userId']){echo 'selected';}
                                echo '>'.$user['userName'].'</option>';
                            }
                        ?>
                    </select>
                    <input type="submit" class="btn btn-primary mt-4" value="Update">
                </form>
                <?php 
                $stmt2 = $con->prepare("SELECT comments.* ,users.userName FROM comments
                                               INNER JOIN users 
                                               ON users.userId = comments.user_Id 
                                               WHERE item_id =?");
                $stmt2->execute(array($items['id']));
                $comments = $stmt2->fetchAll();
                if (!empty($comments)){?>
                <h1 class="title">Mange [<?php echo $items['name'] ;?>] Comments</h1>
                <table class="table main-table table-bordered text-center">
                    <tr>
                        <td>Comment</td>
                        <td>Member</td>
                        <td>Comment Date</td>
                        <td>Controle</td>
                    </tr>
                <?php
                    foreach ($comments as $comment){
                        echo '<tr>';
                            echo '<td>'.$comment['comment'] .'</td>';
                            echo '<td>'.$comment['userName'] .'</td>';
                            echo '<td>'.$comment['date_comment'] .'</td>';
                            echo '<td>';
                                echo '<a class="btn btn-success" href="comments.php?do=edit&comid='.$comment['c_id'].'">Edit</a>';
                                echo '<a class="btn btn-danger conform active" href="comments.php?do=delete&comid='.$comment['c_id'].'">Delte</a>';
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
                }
        }else{
            $theMsg = '<div class="alert alert-danger">There Is No Such ID</div>';
            redirect($theMsg,'index.php');
        }
    }elseif ($do == 'update'){
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            echo '<h1 class="title">Update Items</h1>';
            echo '<div class="container">';
            $id         = $_POST['itemid'];
            $name       = $_POST['name'];
            $dec        = $_POST['description'];
            $price      = $_POST['price'];
            $country    = $_POST['country'];
            $status     = $_POST['status'];
            $user       = $_POST['member'];
            $cat        = $_POST['category'];
            $formerror = array();
            if (empty($name)){
                $formerror[] = "you can't leave <strong>Name</strong> emty";
               }
               if (empty($dec)){
                $formerror[] = "you can't leave <strong>Description</strong> emty";
               }
               if (empty($price)){
                $formerror[] = "you can't  leave <strong> Price</strong> emty";
               }
               if (empty($country)){
                $formerror[] = "you can't leave <strong>Country</strong> emty";
               }
               if ($status == 0 ){
                $formerror[] = "you must to chooes <strong>Status</strong>";
               }
               if ($user == 0 ){
                $formerror[] = "you must to chooes <strong>Memner</strong>";
               }
               if ($cat == 0 ){
                $formerror[] = "you must to chooes <strong>Category</strong>";
               }
               foreach($formerror as $error){
                $theMsg = '<div class="alert alert-danger ">'.$error .'</div>';
                redirect($theMsg,'back');
               }
               if (empty($formerror)){
                $stmt = $con->prepare("UPDATE items SET name =? ,description =?,price=? ,country_made=?,status = ?,cat_id =? , member_id = ? WHERE id =?");
                $stmt->execute(array($name , $dec , $price,$country,$status , $cat , $user ,$id));
                $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' ROW Updated</div>';
                redirect($theMsg,'back');
               }
               echo '</div>';
        }else {
            echo '<div class="container">';
            $theMsg = '<div class="alert alert-danger">You Can Not Enter To The Page Directly</div>';
            redirect($theMsg,'index.php');
            echo '</div>';
        } 
    }elseif($do == 'delete'){
        echo '<h1 class="title">Delete Item</h1>';
        //check if the id comes from GET request numeric or not
        $itemid = $_GET['id'] && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;
        //check if there is item in DB has the same id in GET request 
        $checkItem = checkItem('id','items',$itemid);
        if ($checkItem > 0){
            $stmt = $con->prepare("DELETE FROM items WHERE id =:id");
            $stmt->bindParam('id',$itemid);
            $stmt->execute();
            $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' Row Deleted</div>';
            redirect($theMsg,'back');
        }else{
            $theMsg = '<div class="alert alert-danger">There Is Not Such ID</div>';
            redirect($theMsg,'index.php');
        }
    }elseif ($do == 'approve'){
        echo '<h1 class="title">Approve Item</h1>';
         //check if the id comes from GET request numeric or not
         $itemid = $_GET['id'] && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;
         $checkItem = checkItem('id','items',$itemid);
        if ($checkItem > 0){
            $stmt = $con->prepare("UPDATE items SET approve = 1 WHERE id = :id");
            $stmt->bindParam('id',$itemid);
            $stmt->execute();
            $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' Row Approved</div>';
            redirect($theMsg,'back');
        }else{
            $theMsg = '<div class="alert alert-danger">There Is Not Such ID</div>';
            redirect($theMsg,'back');
        }
    }
    include 'logic/template/footer.php';
    }else{
    header("location: index.php");
    exit();
    }
?>