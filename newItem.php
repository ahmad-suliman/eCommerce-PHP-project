<?php
session_start();
if (isset($_SESSION['username'])) {
    $pageTitle = 'Add New Item';
    include 'init.php';
?>
    <h1 class="title"><?php echo pageTiltle($pageTitle); ?></h1>
    <div class="add-item">
        <div class="container">
            <div class="card">
                <div class="card-header"><?php echo pageTiltle($pageTitle); ?></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-md-6">
                            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
                                <input class="form-control  mt-3 live-name" data-class="live" type="text" Name="name" placeholder="Type A Name For Your Item...">
                                <input class="form-control  mt-3 live-desc" data-class="live" type="text" Name="description" placeholder="Type A Description For Your Item...">
                                <input class="form-control  mt-3 live-price" data-class="live" type="text" Name="price" placeholder="Set A Price For Your Item....">
                                <input class="form-control  mt-3" data-class="live" type="text" Name="country" placeholder="Type Country Made Your Item...">
                                <select name="status" class="form-control w-50 mt-3">
                                    <option value="0">Select Status For Item</option>
                                    <option value="1">New</option>
                                    <option value="2">Old</option>
                                    <option value="3">Very Old</option>
                                </select>
                                <select name="category" class="form-control w-50 mt-3">
                                    <option value="0">Select Category For Item</option>
                                    <?php
                                    $cats = getAllFrom('*', 'categories', 'where parent =0', '', 'id');
                                    $child = getAllFrom('*', 'categories', '', '', 'id');
                                    foreach ($cats as $cat) {

                                        echo '<option value="' . $cat['id'] . '">' . $cat['name'] . '</option>';
                                        foreach ($child as $c) {
                                            if ($cat['id'] == $c['parent']) {
                                                echo '<option value="' . $c['id'] . '">-- ' . $c['name'] . '</option>';
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                                <input id="tags" name="tags" type="text" class="form-control  mt-3" placeholder="Type Your Tags Here Put (,) Between Them..." />
                                <input class="form-control  mt-3" type="file" name="avatar">
                                <input type="submit" class="btn btn-sm btn-primary mt-3" value="Add">
                            </form>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="card">
                                <div class="thumbnail item-box live-veiw">
                                    <img class="card-img-top" src="img/a.jpg" alt="this photo for item">
                                    <span>$0</span>
                                    <div class="card-body">
                                        <h3 class="card-title live">Title</h3>
                                        <p class="card-tex live">Description</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                if (!empty($formError)) {
                    foreach ($formError as $error) {
                        echo '<div class="alert alert-danger w-50 ms-3">' . $error . '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <?php
    $checkStat = checkUserStatus($_SESSION['username']);
    if ($checkStat == 0) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
            $desc = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
            $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_INT);
            $country = filter_var($_POST['country'], FILTER_SANITIZE_STRING);
            $status = filter_var($_POST['status'], FILTER_SANITIZE_NUMBER_INT);
            $tags = filter_var($_POST['tags'], FILTER_SANITIZE_STRING);
            $category = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
            file_get_contents($_FILES['avatar']);
            $image      = $_FILES['image'];
            $image_name = $_FILES['image']['name'];
            $image_size = $_FILES['image']['size'];
            $image_type = $_FILES['image']['type'];
            $image_tmp  = $_FILES['image']['tmp_name'];
            $image_extention = array("jpg", "jpeg", "png", "gif");

            $formError = array();
            if (empty($name) || strlen($name) < 5) {
                $formError[] = 'The Name Can\'t Be Empty Or Less Than 5 Char';
            }
            if (empty($desc) || strlen($desc) < 10) {
                $formError[] = 'The Description Can\'t Be Empty OR Less Than 10 Char';
            }
            if (empty($price) || strlen($price) < 1) {
                $formError[] = 'The Price Can\'t Be Empty Or Less Than 1$';
            }
            if ($status == 0) {
                $formError[] = 'You Must Chooes Status';
            }
            if ($category == 0) {
                $formError[] = 'You Must Chooes Category';
            }
            if (empty($image)) {
                $formerror[] = "You Can Not Leave The Image <strong>Empty</strong>";
            }
            if (! empty($image) &&  in_array($image_type, $image_extention)) {
                $formerror[] = "Your Image is Not <strong>Allowed</strong>";
            }
            if ($image_size > 4194304) {
                $formerror[] = "The Image Must Be Less Than <strong>4 MB</strong>";
            }

            if (empty($formError)) {
                $image_rename    = rand(0, 999999) . '_' . $image_name;
                move_uploaded_file($image_tmp, "upload/avatar/" . $image_rename);
                $stmt = $con->prepare("INSERT INTO 
                                                      items 
                                                        (name , description , price , add_date , country_made,image, status , cat_id , member_id , tags)
                                                    VALUES  
                                                        (:name , :desc ,:price,now() ,:country :imag, :stat ,:cat , :member , :tags)");
                $stmt->execute(array(
                    'name'      => $name,
                    'desc'      => $desc,
                    'price'     => $price,
                    'country'   => $country,
                    'imag'      => $image_rename,
                    'stat'      => $status,
                    'cat'       => $category,
                    'member'    => $_SESSION['userId'],
                    'tags'      => $tags
                ));
                if ($stmt) {
                    echo 'New Item Added';
                }
            }
        }
    ?>
<?php
    } else {
        echo '<div class="alert alert-danger container mt-3 text-center p-5">You Can\'t Add Item If Your Account Is Not Approve Yet</div>';
    }
} else {
    header("location: index.php");
    exit();
}
include 'logic\template\footer.php';
?>