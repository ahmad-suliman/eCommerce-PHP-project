<?php
$nonavbar = '';
include 'init.php' ?>
<form class="login" method="post">
    <h4>Admin Login</h4>
    <input class="form-control" type="text" name="username" placeholder="Username">
    <input class="form-control" type="password" name="pass" placeholder="password">
    <input class="btn btn-primary w-100 " type="submit" value="login">
</form>
<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['pass'];
    $stat = $con->prepare("SELECT userId,userName,password FROM users WHERE userName = :username AND password = :password AND gruopId = 1");
    $stat->bindParam("username", $username);
    $stat->bindParam("password", $password);
    $stat->execute();
    $userid = $stat->fetch();
    $count = $stat->rowCount();
    if ($count > 0) {
        $_SESSION['user'] = $username;
        $_SESSION['id'] = $userid['userId'];
        header("location: dashbord.php");
        exit();
    } else {
        echo 'user not found';
    }
}
?>
<?php include 'logic/template/footer.php';?>