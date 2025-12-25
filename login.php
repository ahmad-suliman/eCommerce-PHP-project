<?php 
session_start();
if (isset($_SESSION['username'])){
    header("location: index.php");
    exit();
}
 $pageTitle = 'Login / Singup';
include 'init.php';
?>
<div class="container login-page">
    <h1 class="title ">
        <span class="click selected " data-class="login">Log In </span>|<span data-class="signup" class="click ">SignUp</span>
    </h1>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="login" >
            <input  class="form-control" 
                    type="text" name="userName" 
                    autocomplete="off" 
                    placeholder="User Name" 
                    required>
            <input  class="form-control" 
                    type="password" 
                    name="pass" 
                    autocomplete="new-password" 
                    placeholder="Your Password" 
                    required>
            <input class="btn btn-primary w-100" type="submit" value="Log In" name="login">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
         //we put this if here to check if we in login  page 
        if (isset($_POST['login'])){
         $userName = $_POST['userName'];
         $pass = $_POST['pass'];
         $hashpass = sha1($_POST['pass']);  
         $stmt = $con->prepare("SELECT userId ,userName , password FROM users WHERE userName =? AND  password =?");
         $stmt->execute(array($userName,$hashpass));
         $count = $stmt->rowCount();
         $user = $stmt->fetch();
         if($count > 0){
          $_SESSION['username'] = $userName;
          $_SESSION['userId'] =  $user['userId'];
          header("location: index.php");
         exit();
         }else{
            echo '<div class="alert alert-danger mt-5">There Is No User Name Like This</div>';
         }
        }
        //we put this if here to check if we in sign up page 
        if (isset($_POST['signup'])){
            //form error to put all the error in sign ip page in it
           $formError = array();
           $username    = $_POST['username'];
           $fullName    = filter_var($_POST['fullName'] , FILTER_SANITIZE_STRING);
           $password    = $_POST['password'];
           $password2   = $_POST['password2'];
           $email       = $_POST['email'];
           $avatar_name = $_FILES['avatar']['name'];
           //this varibale to check type of avatar is allowed or not
           $avatar_array_name = explode('.',$avatar_name);
           $avatar_type = strtolower(end($avatar_array_name));
           $avatar_size = $_FILES['avatar']['size'];
           $avatar_tmp  = $_FILES['avatar']['tmp_name'];
           $allowed_type = array('jpg','png','gif','jpeg');
            //check if the user name is not empty and not less than 5 char and filter it to remove all bad script
           if(isset($username)){
            if (empty($username)){
                $formError[] = 'You Cant Leave User Name Empty';
            }
            $filterUser = filter_var($username , FILTER_SANITIZE_STRING);
            if (strlen($filterUser) <= 5){
                $formError[] = 'User Name Must Be Largear Than 5 later';
            }
           }
           //check is the password is not empty and is matched with the confirm pass 
           if (isset($password) &&  isset($password2)){
            if (empty($password)){
                $formError[] = 'You Forget To Put Password';
            }
            if(sha1($password) !== sha1($password2)){
                $formError[] = 'The Password Is Not Match';
            }
           }
           //check if the email is valid or not 
           if (isset($email)){
            $filterEmail = filter_var($email , FILTER_SANITIZE_EMAIL);
            $emailStatus =  filter_var($filterEmail,FILTER_VALIDATE_EMAIL);
            if ($emailStatus != true){
                $formError[] = 'The Email Is Not Valid';
            }
           }
           //check if the full name is not empty and  filter it to remove all bad script
           if (isset($fullName)){
            if (empty($fullName)){
                $formError[] = 'You Cant Leave User Name Empty';
            }   
        }
        if (! empty($avatar_name) && ! in_array($avatar_type,$allowed_type)){
            $formError[] = 'Your Avatar Type Is Not Allowed';
        }
        if ($avatar_size > 4194304){
            $formError[] = 'Your Avatar Most Be Less Than 4MB';
        }
        //insert the user if the form errors is empty
        if(empty($formError)){
            $avatar = rand(0,100000). '_'. $avatar_name;
            move_uploaded_file($avatar_tmp,"upload/avatar/".$avatar);
      
            //check if the user name is not exsit in DB
            $check = checkItem('userName' ,'users' ,$username);
            if ($check == 1){
                $formError[] = 'user name is exsit';
            }else{
                $stmt = $con->prepare("INSERT INTO users 
                                                    (userName,password,fullName,email,gruopId,date,avatar)
                                                VALUES
                                                    (:user , :pass ,:full ,:email ,0,now(),:avatar)");
                $stmt->execute(array(
                    'user' => $filterUser ,
                    'pass' =>sha1($password),
                    'full' => $fullName,
                    'email' =>$filterEmail,
                    'avatar' => $avatar
                ));
                $formError[] = 'You Are Member Now Plz Login';
            }
               
        }
                 
    }
  
    }
    ?>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="signup" enctype="multipart/form-data">
        <input class="form-control"
                type="text" 
                name="username"
                autocomplete="off"
                placeholder=" Valid User Nmae..."
                required >
       <input class="form-control"
                type="text" 
                name="fullName"
                autocomplete="off"
                placeholder=" Type Your Full Name..."
                required >
        <input class="form-control" 
                type="text" name="email" 
                placeholder="Type a Valid Email@..."  
                required>
        <input minlength="{8,}" 
               class="form-control" 
               type="password" 
               name="password" 
               placeholder="Type a Complex Password..." 
               autocomplete="new-password" 
               required >
        <input  class="form-control" 
                type="password" 
                name="password2" 
                placeholder="Confirm Your Password..."
                autocomplete="new-password" 
                required>
        <input  class="form-control"
                type="file"
                name="avatar">
        <input class="btn btn-success w-100" type="submit" value="Sign Up" name="signup">
    </form>
    <div class="errors text-center">
        <?php
        //check is the formError are not empty to show the errors
        if (!empty($formError)){
            foreach ($formError as $error){
                echo '<span>'. $error . '</span>';
            }
        }
        ?>
    </div>
</div>

<?php include 'logic/template/footer.php'?>
