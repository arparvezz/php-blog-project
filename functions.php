<?php
session_start();

require("db.php");

// add new post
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


// Edit post
if($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["post-type"] == "edit-post"){
  $title = $_POST["title"];
  $description = $_POST["description"];
  $id = $_GET["id"];
  $thumbSrc = $_FILES["thumbnail"]["tmp_name"];
  $thumbName = $_FILES["thumbnail"]["name"];
  $targetFolder = "C:\\xampp\htdocs\\blog\\img\\" . $thumbName;

  if($title != "" && $description != ""){
    $q = "UPDATE blogs SET title = '$title', description = '$description', thumbnail='$thumbName' WHERE id = '$id'";
    mysqli_query($conn,$q);
    move_uploaded_file($thumbSrc, $targetFolder);
    echo "Post Updated";
  }
}

// truncate long sentences to short
function truncateSentences($str,$count){
    $strArr = explode(" ", $str);
    $truncateArr = array_slice($strArr,0,$count);
    return implode(" ", $truncateArr) . "...";
}


// delete a post form database with post-id
function deletePost($postId){
    global $conn;
    $q = "DELETE FROM blogs WHERE id = $postId";
    $res = mysqli_query($conn,$q);

    header("location: /blog/index.php");
}


// Admin login form
if($_SERVER["REQUEST_METHOD"] == "POST" && $_POST["post-type"] == "admin-login"){
  $username = $_POST["username"];
  $password = $_POST["password"];

  if($username != "" && $password != ""){
   $_SESSION["user"] = "admin";
   header("location: /blog/dashboard.php");
  }
}
