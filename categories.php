<?php 
session_start();
$pageTitle = 'Categories';
include 'init.php';
?>
<?php
    $items = getItem('cat_id' ,$_GET['pageId'] ,1 ); 
    $cat = getCAtName($_GET['pageId']);
    echo '<h1 class="title">'.  $cat .'</h1>';
    echo '<div class="container">';
        echo '<div class="row">';
        foreach($items as $item){  
            echo '<div class="col-sm-6 col-md-3">';
                echo '<div class="card mb-3">';
                    echo '<div class="thumbnail item-box">';
                        echo '<img class="card-img-top"  src="img/a.jpg" alt="this photo for item">';
                        echo '<span>$'.$item['price'].'</span>';
                        echo '<div class="card-body ">';
                            echo '<h3 class="card-title"> <a href=items.php?itemId='.$item['id'].'>'.$item['name'].'</a></h3>';
                            echo '<p class="card-text ">'.$item['description'].'</p>';
                            echo '<p class="date-item">'.$item['add_date'].'</p>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>'; 
        }
        echo '</div>';
    echo '</div>';
?>
<?php include 'logic/template/footer.php'; ?>