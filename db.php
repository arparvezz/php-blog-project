<?php
$conn = mysqli_connect("localhost","root","","blog_db");

if(!$conn){
    echo "DB not connected";
}