<?php
session_start();
if (isset($_SESSION['user'])){
    include 'init.php';
    $do = isset($_GET['do'])?$_GET['do']:'manage';
    if($do == 'manage'){
        //var sort to sort the cat depent on GET request 
        $sort = 'ASC';
        $ordering = array('ASC','DESC');
        //check if the GET request is set and exist in the array we bassed the value to the var
        if (isset($_GET['sort']) && in_array($_GET['sort'],$ordering)){
            $sort = $_GET['sort'];
        }
        $stmt2 = $con->prepare("SELECT * FROM categories WHERE parent = 0  ORDER BY  ordering $sort");
        $stmt2->execute();
        $cats = $stmt2->fetchAll();
        if (!empty($cats)){
        ?>
        <h4 class="title">Manage Categories</h4>
        <div class="container categories">  
            <div class="card ">
                <div class="card-header">
                    Manage Categories
                    <div class="float-end ord">
                        Ordering: <a class="<?php if ($sort == 'ASC'){echo 'active';} ?>" href="?sort=ASC"> ASC</a> |
                         <a class="<?php if ($sort == 'DESC'){echo 'active';} ?>" href="?sort=DESC">DESC</a>
                    </div>
                </div>
                    <div class="card-body">
                        <?php
                            foreach ($cats as $cat){
                                echo '<div class="cat">';
                                    echo '<h3>' . $cat['name'] . '</h3>';
                                        echo'<div class="float-end  button-abs">';
                                            echo '<a class="btn btn-xs btn-primary " href="?do=edit&catid='.$cat['id'].'">Edit</a>';
                                            echo '<a class="btn btn-xs btn-danger conform" href="?do=delete&catid='.$cat['id'].'">Delete</a>';
                                        echo '</div>';
                                        if ($cat['discrebtion'] == ''){echo '<p>this categore has no discrebtion</p>';}else{echo '<p>' . $cat['discrebtion'] . '</p>';}
                                        if($cat['visible'] == 1){echo '<span class="visibilty">Hidden</span>';}
                                        if($cat['allow_comment'] == 1){echo '<span class="commenting">comment blocked</span>';}
                                        if($cat['allow_ads'] == 1 ){echo '<span class="advertis">ads blocked</span>';}
                                        $childCat = getAllFrom('*' ,'categories' , 'where parent ='. $cat['id'] ,'' ,'id');
                                        if (!empty($childCat)){
                                        echo '<h5>Child Category</h5>';
                                        echo '<ul class="list-unstyled child-list">';
                                            foreach ($childCat as $c){
                                                echo '<li><a href="?do=edit&catid='.$c['id'].'">'.$c['name'].'</a></li>';
                                            }
                                        echo '</ul>';
                                    }
                                echo '</div>';
                                echo '<hr>';
                            }
                        ?>
                    </div>
            </div>
            <a class="btn btn-primary new-btn" href="?do=add"><i class="fa fa-plus fa-lg"></i> Add New Categories</a>
</div>
        <?php
        }else{
            echo '<div class="alert alert-info container mt-5 text-center p-5 font">There Is No Items To Show </div>';
            echo '<div class="container">';
        echo '<a class="btn btn-sm btn-primary" href="?do=add"><i class="fa fa-plus fa-lg"></i> Add New Categories</a>';
        echo '</div>';
        }  
    }elseif ($do == 'add'){
        ?>
         <h4 class="title">ADD Categories Page</h4>
   <main class="container">
   <form method="post" class="form-horizontal" action="?do=insert">
      <label><b>Name : </b></label>
      <input class="form-control w-50" type="text" name="name" autocomplet="off" required>
      <label><b>discrebtion: </b></label>
      <input class="form-control w-50" type="text" name="discrebtion">
       <lable><b>Ordering :</b></lable>
       <input class="form-control w-50" type="text" name="ordering">
       <label><b>Parent Category : </b></label>
            <select class="form-control w-50" name="typeCat">
    <!-- if admin keep the value 0 that main the category is parent cat -->
                <option value="0" >Main</option>
                <?php
                    $cats = getAllFrom('*' , 'categories' , 'where parent = 0', '','id');
                    foreach ($cats as $cat){
                        echo '<option value='.$cat['id'].'>'.$cat['name'].'</option>';
                    }
                ?>
            </select>
            <lable class="radio-inline control-label mt-3"><b>Visibilty :</b></lable>
                <div>
                    <input type="radio" name="visibilty" value="0" id="vis-yes" checked>
                    <label for="vis-yes">Yes</label>
                </div>
                <div>
                 <input type="radio" name="visibilty" value="1" id="vis-no">
                 <label for="vis-no">No</label>
                </div>
                <lable class="radio-inline control-label mt-3"><b>Allow-Comment :</b></lable>
         <div>
             <input type="radio" name="allow-comment" value="0" id="com-yes" checked>
             <label for="com-yes">Yes</label>
         </div>
         <div>
          <input type="radio" name="allow-comment" value="1" id="com-no">
          <label for="com-no">No</label>
         </div>
         <lable class="radio-inline control-label mt-3"><b>Allow-Ads :</b></lable>
         <div>
             <input type="radio" name="advertisment" value="0" id="ads-yes" checked>
             <label for="ads-yes">Yes</label>
         </div>
         <div>
          <input type="radio" name="advertisment" value="1" id="ads-no">
          <label for="ads-no">No</label>
         </div>
      <input class="btn btn-primary mt-4" type="submit" value="INSERT" >
   </form>
 </main>
      <?php
    }elseif ($do == 'insert'){
        if ($_SERVER['REQUEST_METHOD']=='POST'){
        ?>
        <h4 class="title">Insert Page</h4>
        <div class="container">
        <?php
        $name           = $_POST['name'];
        $discrebtion    = $_POST['discrebtion'];
        $ordering       = $_POST['ordering'];
        $parent         = $_POST['typeCat'];
        $visibilty      = $_POST['visibilty'];
        $allow_comment  = $_POST['allow-comment'];
        $allow_ads      = $_POST['advertisment'];
        $check = checkItem('name', 'categories',$name);
        if ($check == 1){
            $theMsg = '<div class="alert alert-danger">Sorry This Categore Is Exist</div>';
            redirect($theMsg,'back');
        }else{
        if (!empty($name)){
            $stmt = $con->prepare("INSERT INTO categories 
                                                        (name,discrebtion,ordering,parent,visible,allow_comment,allow_ads) 
                                            VALUES 
                                                        (:n,:d,:o,:p,:v,:ac,:ad)");
            $stmt->execute(array(
                ':n'=>$name,
                ':d'=>$discrebtion,
                ':o'=>$ordering,
                ':p'=>$parent,
                ':v'=>$visibilty,
                ':ac'=>$allow_comment,
                ':ad'=>$allow_ads
            ));
            $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' Row Inserted</div>';
            redirect($theMsg,'back');
        }
        }
        }else{
            $theMsg = '<div class="alert alert-danger">You Can Not Enter To The Page Directly</div>';
            redirect($theMsg,'index.php');
            echo '</div>';
        }
    }elseif ($do == 'edit'){
    //check if the id from GET request is numeric and exist
        $catid = (isset($_GET['catid'])&&is_numeric($_GET['catid']))? intval($_GET['catid']) :0 ;
        //check if there categore in database has same id that come from GET request
        $stmt = $con->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute(array($catid));
        $cats = $stmt->fetch();
        $countId = $stmt->rowCount();
        //if there is cat countin id like that come in GET request we will add form to edit the content 
        if ($countId > 0){
           ?>
           <h1 class="title">Edit Categories</h1>
           <div class="container">
           <form action="?do=update" method="post">
                <input type="hidden" name="catid" value="<?php echo $catid ?>">
                <lable> <b>Name : </b> </lable>
                <input type="text" name="name" class="form-control w-50"  value="<?php echo $cats['name'] ?>" required>
                <lable> <b>Description : </b> </lable>
                <input type="text" name="discription" class="form-control w-50"  value="<?php echo $cats['discrebtion'] ?>">
                <lable> <b>Ordering : </b> </lable>
                <input type="text" name="ordering" class="form-control w-50"  value="<?php echo $cats['ordering'] ?>">
                <label><b>Parent : </b></label>
                <select class="form-control w-50 " name="parent">
                    <option value="0" >None</option>
                    <?php 
                    $child = getAllFrom('*', 'categories' , 'where parent = 0' ,'' ,'id');
                    foreach ($child as $c){
                        echo '<option value='. $c['id']  ;
                        if ($c['id'] == $cats['parent']){ echo ' selected' ;}
                        echo '>'.$c['name'] .'</option>';
                    }
                    ?>
                </select>
                <lable class="radio-inline control-label mt-3"><b>Visibilty :</b></lable>
                    <div>
                        <input type="radio" name="visibilty" value="0" id="vis-yes" <?php if ($cats['visible'] == 0){echo 'checked';}?>>
                        <label for="vis-yes">Yes</label>
                    </div>
                    <div>
                    <input type="radio" name="visibilty" value="1" id="vis-no" <?php if ($cats['visible'] == 1){echo 'checked';}?>>
                    <label for="vis-no">No</label>
                    </div>
                    <lable class="radio-inline control-label mt-3"><b>Allow-Comment :</b></lable>
                    <div>
                    <input type="radio" name="allow_comment" value="0" id="com-yes" <?php if ($cats['allow_comment'] == 0){echo 'checked';}?>>
                    <label for="com-yes">Yes</label>
                </div>
                <div>
                <input type="radio" name="allow_comment" value="1" id="com-no" <?php if ($cats['allow_comment'] == 1){echo 'checked';}?>>
                <label for="com-no">No</label>
                </div>
                <lable class="radio-inline control-label mt-3"><b>Allow-Ads :</b></lable>
                <div>
                    <input type="radio" name="advertisment" value="0" id="ads-yes" <?php if ($cats['allow_ads'] == 0){echo 'checked';}?>>
                    <label for="ads-yes">Yes</label>
                </div>
                <div>
                <input type="radio" name="advertisment" value="1" id="ads-no" <?php if ($cats['allow_ads'] == 1){echo 'checked';}?>>
                <label for="ads-no">No</label>
                </div>
                <input type="submit" class="btn btn-info mt-4" value="Update">
            </form>
           </div>
           <?php
        }else{
            //else we will prisent error and redirect to the login page
            $theMsg = '<div class="alert alert-danger">There Is No Such ID Like That</div>';
            redirect($theMsg,'index.php');
        }
    }elseif ($do == 'update'){
        echo '<h1 class="title">Update Categories</h1>';
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            $id              = $_POST['catid'];
            $name            = $_POST['name'];
            $dec             = $_POST['discription'];
            $ordering        = $_POST['ordering'];
            $parent          = $_POST['parent'];
            $visibilty       = $_POST['visibilty'];
            $allow_comment   = $_POST['allow_comment'];
            $allow_ads       = $_POST['advertisment'];
            if (!empty($name)){
                $stmt = $con->prepare("UPDATE categories 
                                                SET
                                                    name = :name, 
                                                    discrebtion = :description , 
                                                    visible = :visi ,
                                                    ordering = :ord,
                                                    parent  = :parent,
                                                    allow_comment = :comment , 
                                                    allow_ads = :ads 
                                                WHERE id = :id");
                $stmt->execute(array(
                    "name" => $name,
                    'description' => $dec,
                    'ord' => $ordering,
                    'parent' => $parent ,
                    'visi' => $visibilty ,
                    'comment' =>$allow_comment,
                    'ads' => $allow_ads,
                    'id' =>$id
                ));
            }
            $theMsg = '<div class="alert alert-success">'.$stmt->rowCount().' ROW Updeted</div>';
            redirect($theMsg,'back');
        }else{
            $theMsg = '<div class="alert alert-danger">You Can Not Enter To The Page Directly</div>';
            redirect($theMsg,'index.php');
        }
    }elseif($do == 'delete'){
        ?>
        <h4 class="title">Delete Categories</h4>
        <div class="container">
      <?php
        //get the catid from GET request and check it if numirc or not
       $catid =  isset($_GET['catid']) && is_numeric($_GET['catid']) ? intval($_GET['catid']):0; 
       //delete the user that id equl id in get request
       $check = checkItem('id','categories',$catid);
       if($check > 0){
           $stamt = $con->prepare("DELETE FROM categories WHERE id = :id");
           $stamt->bindParam("id",$catid);
           $stamt->execute();
          $theMsg = '<div class="alert alert-success">'. $stamt->rowCount().' ROW DELETED </div>';
          redirect($theMsg,'back');
           echo '</div>';
        }else {
           $theMsg = 'There is No Such ID Like this';
           redirect($theMsg,'back');
        }
    }
    include 'logic/template/footer.php';
}else{
   header("location: index.php");
   exit();
}
?>