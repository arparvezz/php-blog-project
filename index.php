<?php
session_start();
$_SESSION["user"] = "visitor";

require("db.php");
require("functions.php");




// Database query
$q = "SELECT * FROM blogs";
$res = mysqli_query($conn,$q);


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Blog</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <div class="container">
      <?php include("./views/nav-bar.php"); ?>
    </div>
    <main>
      <div class="container mt-5">
        <div class="row gap-4">


        <?php while($row = mysqli_fetch_assoc($res)){; ?>
            <div class="card" style="width: 18rem">
              <?php if ($row["thumbnail"] != ""){; ?>
              <img src="img/<?php echo $row["thumbnail"]; ?>" class="card-img-top"  />
              <?php }else { ; ?>
                <img src="https://placehold.co/600x400" class="card-img-top"  />
              <?php } ; ?>
              <div class="card-body">
                <h5 class="card-title"><?php echo $row["title"]; ?></h5>
                <p class="card-text">
                  <?php echo truncateSentences($row["description"], 20); ?>
                </p>
                <a href="/blog/single-post.php?post-id=<?php echo $row["id"]; ?>" class="btn btn-primary">View Full Post</a>
              </div>
            </div>
        <?php }; ?>

          
        </div>
      </div>
    </main>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script src="./js/script.js"></script>
  </body>
</html>
