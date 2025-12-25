<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo pageTiltle($pageTitle); ?></title>
    <link rel="stylesheet" type="text/css" href="<?php echo 'layout/css/jquery.tagit.css' ;?>"  />
    <link rel="stylesheet" type="text/css" href="<?php echo 'layout/css/bootstrap.min.css' ;?>">
    <link rel="stylesheet" type="text/css" href="<?php echo 'layout/css/front.css' ;?>">
</head>
<body>
  <div class=" upper-bar">
    <div class="container">
      <?php
        if (isset($_SESSION['username'])){
          $stmtUser = $con->prepare("SELECT avatar FROM users WHERE userName = ?");
          $stmtUser->execute(array($_SESSION['username']));
          $user = $stmtUser->fetchObject();
          $stat = checkUserStatus($_SESSION['username']);
          if ($stat == 1){
            echo ' [Your Account is Not Approve Yet]' ;
          }?>          
          <div class="dropdown">
           <img class="rounded-circle profile-image"  src=<?php echo "upload/avatar/$user->avatar" ?> alt="this photo for item">        
              <button class="btn  dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $_SESSION['username'] ?>
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                <li><a class="dropdown-item" href="newItem.php">New Item</a></li>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </div>  
          <?php       
        }else{      
      ?>
          <a  href="login.php" class="navbar-brand" ">
          <span style="align-content: end;" class="nav navbar-nav navbar-right">Log In | Sign Up</span>
        </a>
        <?php }?>    
      </div>
  </div>
<nav class="navbar navbar-expand-lg bg-body">
  <div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#app-nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="app-nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active " aria-current="page" href="index.php">Home</a>
        </li>
        </ul>
        <ul class="nav navbar-nav navbar-right">
            <?php     
                $cats = getAllFrom('*' , 'categories' ,'where parent = 0','','id');
                foreach ($cats as $cat){
               /* echo '<li class="nav-items"><a class="nav-link" 
                href="categories.php?pageId='.$cat['id'].'&pageName='.str_replace(' ','-',$cat['name']) .'">
                '.$cat['name'].'</a></li>';*/
                echo '<li class="nav-items"><a class="nav-link" 
                href="categories.php?pageId='.$cat['id'] .'">'.$cat['name'].'</a></li>';
                }
            ?>
      </ul>
    </div>
  </div>
</nav>
