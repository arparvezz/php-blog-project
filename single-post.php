<?php
require("db.php");
require("functions.php");
if(isset($_GET["post-id"])){
    $postId = $_GET["post-id"];
    $q = "SELECT * FROM blogs WHERE id = $postId";
    $res = mysqli_query($conn,$q);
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

    </style>
  </head>
  <body>
    <div class="container">
        <?php include("./views/nav-bar.php"); ?>
        <?php while($row = mysqli_fetch_assoc($res)){; ?>
        <div class="featured-image">
          <?php if ($row["thumbnail"] != ""){; ?>
              <img src="img/<?php echo $row["thumbnail"]; ?>" class="img-thumbnail"  />
              <?php }else { ; ?>
                <img src="https://placehold.co/600x400" class="img-thumbnail"  />
              <?php } ; ?>
        </div>
        <div class="blog-content">
            <h3><?php echo $row["title"]; ?></h3>
            <p><?php echo $row["description"]; ?></p>
        </div>
        <?php };?>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script src="./js/script.js"></script>
  </body>
</html>
