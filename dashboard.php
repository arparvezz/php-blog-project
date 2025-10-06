<?php
require("db.php");
if($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["post-type"] == "add-new-post"){
  $title = $_POST["title"];
  $description = $_POST["description"];
  $thumbSrc = $_FILES["thumbnail"]["tmp_name"];
  $thumbName = $_FILES["thumbnail"]["name"];
  $targetFolder = "C:\\xampp\htdocs\\blog\\img\\" . $thumbName;

  if($title != "" && $description != ""){
    $q = "INSERT INTO blogs(`title`,`description`,`thumbnail`) VALUES('$title','$description','$thumbName')";
    mysqli_query($conn,$q);
    move_uploaded_file($thumbSrc, $targetFolder);
    echo "Post added";
  }
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      .navbar-part {
        background-color: #efefef;
        padding: 10px 12px;
        height: 100vh;
      }
      .logout-btn {
        position: absolute;
        bottom: 20px;
        text-decoration: none;
        color: red;
      }
    </style>
  </head>
  <body>
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-4 col-md-3 col-lg-2">
          <div class="navbar-part">
            <h6 class="bg-dark text-light p-2 rounded">User Dashboard</h6>
            <div class="d-flex flex-column align-left pt-2">
              <a class=" mb-1" href="/blog/index.php">Home</a>
              <a class=" mb-1" href="/blog/dashboard.php?page=all-post">All Post</a>
              <a class=" mb-1" href="/blog/dashboard.php?page=add-post">Add New Post</a>
              <a class=" mb-1" href="#">Info</a>
            </div>
            <a
              class="logout-btn bg-danger text-white px-4 py-2 rounded"
              href="#"
              >Log Out</a
            >
          </div>
        </div>
        <div class="col-sm-8 col-md-9 col-lg-10 py-4">
          <?php 
          if(isset($_GET["page"]) && $_GET["page"] == "all-post"){
            include("./views/all-post.php"); 
          }else if(isset($_GET["page"]) && $_GET["page"] == "add-post"){
            include("./views/add-post.php"); 
          }
          ?>
          
        </div>
      </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script src="./js/script.js"></script>
  </body>
</html>
