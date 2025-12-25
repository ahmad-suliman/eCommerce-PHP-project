<?php
   session_start();
   // if user has login in our system 
   if (isset($_SESSION['user'])){
      include 'init.php';
      // check on GET request if has do to less the pages
      $do = isset($_GET['do'])?$_GET['do']:'manage';
      //manage page 
      if ($do== 'manage'){
      //var query that if the admin enter from peinding in dashbord to see user how is dont active aet and activet it or not
      $query ='';
      if (isset($_GET['page']) && $_GET['page']=='pending'){
         $query ='AND regstat = 0';
      }
      // get data from table
      $stamt = $con->prepare("SELECT * FROM users WHERE gruopId != 1 $query");
         $stamt->execute();
         $rows = $stamt->fetchAll();
         if(!empty($rows)){
?>
<h4 class="title">MAGAGE MEMBER</h4>
   <main class="container">
   <div class="table-responsive">
    <table class=" main-table table table-bordered text-center ">
      <tr>
         <td>ID</td>
         <td>Avatar</td>
         <td>USER NAME</td>
         <td>FULL NAME</td>
         <td>Date Regestred</td>
         <td>MANAGE USER</td>
      </tr>
      
  
    <?php
    // loop in the rows cuming from database and show them in table to look good
    foreach($rows as $row ){
      echo '<tr>
         <td>'.$row['userId'].'</td>';
      if(!empty($row['avatar'])){ 
      echo '<td><img src="upload/avatar/'.$row['avatar'].'"></td>';
      }else{
         echo '<td>There Is No Avatar To Show</td>';
      }
      echo '<td>'.$row['userName'].'</td>
         <td>'.$row['fullName'].'</td>
          <td>'.$row['Date'].'</td>
         <td>
         <a class="btn btn-success" href="members.php?do=edit&id='.$row['userId'].'">Edit</a>
         <a class="btn btn-danger conform" href="members.php?do=delete&id='.$row['userId'].'">Delete</a>';
         if ($row['regstat'] == 0){
            echo  '<a class="btn btn-info active" href="members.php?do=activete&id='.$row['userId'].'">Activete</a>';
         }
         echo '</td></tr>';
    }
    ?> 
      </table>
      </div>
    <?php
    }else{
      echo '<div class="alert alert-info container mt-5 text-center p-5 font">There Is No Members To Show </div>';
    }
    echo '<div class="container">';
      echo '<a class="btn btn-primary " href="?do=add"><i class="fa fa-plus fa-lg"></i> Add New Member</a> ';
    echo '</div>';
    //add members pasge 
}elseif ($do == 'add'){
   ?>
   <h4 class="title">ADD MEMBER</h4>
   <main class="container">
   <form method="post" class="form-horizontal" action="?do=insert" enctype="multipart/form-data">
      <label><b>UserName : </b></label>
      <input class="form-control w-50" type="text" name="username" autocomplet="off" required>
      <label><b>Password : </b></label>
      <input class="form-control w-50" type="password" name="password" required>
      <label><b>Full Name : </b></label>
      <input class="form-control w-50" type="text" name="fullname" required>
      <label><b>Email : </b></label>
      <input class="form-control w-50" type="email" name="email"  required>
      <label><b>Avatar : </b></label>
      <input class="form-control w-50" type="file" name="avatar"  required>
      <input class="btn btn-primary mt-4" type="submit" value="INSERT" >
   </form>
   </main>
      <?php
      //insert pasge 
   } elseif ($do == 'insert'){
   // if the request equal post we insert data
      if ($_SERVER['REQUEST_METHOD']== 'POST'){
        ?> <h4 class="title">INSERT DATA</h4>
            <div class="container">
        <?php 
         $username = $_POST['username'];
         $email    = $_POST['email'];
         $fullname = $_POST['fullname'];
         $password = $_POST['password'];
         $hashpass = sha1($_POST['password']);

         $avatar      = $_FILES['avatar'];
         $avatar_name = $_FILES['avatar']['name'];
         $avatar_size = $_FILES['avatar']['size'];
         $avatar_type = $_FILES['avatar']['type'];
         $avatar_tmp  = $_FILES['avatar']['tmp_name'];
         $avatar_extention = array("jpg","jpeg","png","gif");
        $formerror = array();
        if (empty($username)){
            $formerror[] = "you can't leave <strong>username</strong> emty";
        }
        if (empty($email)){
            $formerror[] = "you can't leave <strong>email</strong> emty";
        }
        if (empty($password)){
            $formerror[] = "you must enter a<strong> valid password</strong>";
        }
        if (empty($fullname)){
            $formerror[] = "you can't leave <strong>full name</strong> emty";
        }
        if (empty($avatar)){
         $formerror[] = "You Can Not Leave The Image <strong>Empty</strong>";
        }
        if (! empty($avatar) &&  in_array($avatar_type,$avatar_extention)){
         $formerror[] = "Your Image is Not <strong>Allowed</strong>";
        }
        if ($avatar_size > 4194304){
         $formerror[] = "The Image Must Be Less Than <strong>4 MB</strong>";
        }
        foreach($formerror as $error){
         echo '<div class="alert alert-danger ">'.$error .'</div>';
        }
        if (empty($formerror)){
    
         $avatar_rename    = rand(0,999999) .'_'. $avatar_name;
         move_uploaded_file($avatar_tmp,"upload/avatar/". $avatar_rename);
         //insert the date that come from POST request
         $check = checkItem('userName','users',$username);
         if ($check == 0){
         $stat = $con->prepare("INSERT INTO users (userName,password,fullName,email,regstat,Date,avatar) VALUES (:username,:password,:fullname,:email,1,now(),:avatar)");
         $stat->execute(array("username"   =>$username,
                                       "password"  =>$hashpass,
                                       "fullname"  =>$fullname,
                                       "email"     =>$email,
                                       "avatar"    => $avatar_rename
                                    ));
         $theMsg = '<div class="alert alert-success ">'.  $stat->rowCount() . " ROW INSERTED</div>"; 
         redirect($theMsg,'back'); 
        }else{
         $theMsg='username already taken';
         redirect($theMsg,"back");
        }

      }
      }else {
         //  if user want to enter to the page directly we print an error 
         $theMsg ="you can't Enter in this page directly";
         redirect($theMsg,"index.php");
      }
      ?>
      </div>
      <?php
      //edit pasge
   }elseif ($do=='edit'){
   //get the userid from GET request and check it if numirc or not
   $userid =  isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']):0; 
   $stat = $con->prepare("SELECT * FROM users WHERE userId = :id");
   $stat->bindParam("id",$userid);
   // execute the query on data base
   $stat->execute();
   // get the dat after execute and make it in array
   $user =$stat->fetch();
   $count = $stat->rowCount();
   if ($count > 0){
   ?>
<h4 class="title">Edit Profile</h4>
<main class="container justify-center">
<form method="post" class="form-horizontal" action="?do=update">
   <input type="hidden" name="userid" value="<?php echo $userid ?>">
   <label for="username"><b>UserName : </b></label>
   <input class="form-control w-50" type="text" name="username" value="<?php echo $user['userName'] ?>" required>
   <label for="password"><b>Password : </b></label>
   <input type="hidden" name="oldpassword" value="<?php echo $user['password']?>">
   <input class="form-control w-50" type="password" name="newpassword">
   <label for="fullname"><b>Full Name : </b></label>
   <input class="form-control w-50" type="text" name="fullname" value="<?php echo $user['fullName'] ?>"  required>
   <label for="email"><b>Email : </b></label>
   <input class="form-control w-50" type="email" name="email" value="<?php echo $user['email'] ?>"  required>
   <input class="btn btn-primary mt-4" type="submit" value="SAVE" >
</form>
</main>
   <?php
   }else{
     $theMsg = 'There is No Such ID Like this';
     redirect($theMsg,'back');
   }
   //update page 
} elseif ($do == 'update'){
?>
<h4 class="title">UPDATE Member</h4>
<?php
// if the request equal post we update data
   if ($_SERVER['REQUEST_METHOD']== 'POST'){
      $id = $_POST['userid'];
      $username = $_POST['username'];
      $email = $_POST['email'];
      $fullname = $_POST['fullname'];
      $pass=empty($_POST['newpassword'])?$_POST['oldpassword']:$_POST['newpassword'];
      $formerror = array();
      if (empty($username)){
       $formerror[] = "you can't leave <strong>username</strong> emty";
      }
      if (empty($email)){
       $formerror[] = "you can't leave <strong>email</strong> emty";
      }
      if (empty($pass)){
       $formerror[] = "you must enter a<strong> valid password</strong>";
      }
      if (empty($fullname)){
       $formerror[] = "you can't leave <strong>full name</strong> emty";
      }
      foreach($formerror as $error){
       echo '<div class="alert alert-danger container">'.$error .'</div>';
      }
     if (empty($formerror)){
      $stmt = $con->prepare("SELECT * FROM users WHERE userName = ? AND userId != ?");
      $stmt->execute(array($username,$id));
      if ($stmt->rowCount() == 1){
         $theMsg =  '<div class="alert alert-danger">This UserName Alredy Taken</div>';
         redirect($theMsg,'back');
      }else{
      $stat = $con->prepare("UPDATE users
                                     SET
                                          userName = ? ,
                                          email = ? ,
                                          fullName =?,
                                          password=?
                                     WHERE 
                                          userId = ?");

      $stat->execute(array($username,$email,$fullname,$pass,$id));
      $theMsg ='<div class="alert alert-success">'. $stat->rowCount() . " Member Updated </div>";
      redirect($theMsg,'back');
      }
     }
   }else {
      //  if user want to enter to the page directly we print an error 
      $theMsg =  '<div class="alert alert-danger">you cant Enter in this page directly</div>';
      redirect($theMsg,'indexphp');
   }
   //delete page
}elseif ($do == 'delete'){
   ?>
   <h4 class="title">Delete Page</h4>
   <div class="container">
 <?php
   //get the userid from GET request and check it if numirc or not
  $userid =  isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']):0; 
  //delete the user that id equl id in get request
  $check = checkItem('userId','users',$userid);
  if($check > 0){
      $stamt = $con->prepare("DELETE FROM users WHERE userid = :id");
      $stamt->bindParam("id",$userid);
      $stamt->execute();
     $theMsg = '<div class="alert alert-success">'. $stamt->rowCount().' Member Deleted </div>';
     redirect($theMsg,'back');
      echo '</div>';
   }else {
      $theMsg = 'There is No Such ID Like this';
      redirect($theMsg,'back');
   }
}elseif ($do == 'activete'){ 
   ?>
   <h4 class="title">Activete Page</h4>
   <div class="container">
 <?php
   //get the userid from GET request and check it if numirc or not
  $userid =  isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']):0; 
  //update the user that id equl id in get request
  $check = checkItem('userId','users',$userid);
  if($check > 0){
      $stamt1 = $con->prepare("UPDATE users SET regstat = 1 WHERE userId = :id");
      $stamt1->bindParam("id",$userid);
      $stamt1->execute();
      $theMsg = '<div class="alert alert-success">'. $stamt1->rowCount().' Member Activeted';
      echo '</div>';
      redirect($theMsg,'back');
   }else {
      $theMsg = ' <div class="alert alert-danger"> there is no such id like that</div>';
      redirect($theMsg,'index.php');
   }
}
include 'logic/template/footer.php';
}else{
   header("location: index.php");
   exit();
}
?>