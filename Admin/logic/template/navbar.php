<nav class="navbar navbar-expand-lg bg-body">
  <div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#app-nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="app-nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active " aria-current="page" href="dashbord.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="categories.php?do=manage">Categories</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="items.php?do=manage">Items</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="members.php?do=manage">Members</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="comments.php?do=manage">Comments</a>
        </li>
        </ul>
        <div class="dropdown">
              <button class="btn  dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?php echo $_SESSION['user'] ?>
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="..\index.php">Visit Store</a></li>
                <li><a class="dropdown-item" href="members.php?do=edit&id=<?php echo $_SESSION['id']?>">Edit profile</a></li>
                <li><a class="dropdown-item" href="members.php">Settings</a></li>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
  </div>
</nav>