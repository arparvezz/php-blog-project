<?php
require("db.php");



$q = "SELECT * FROM blogs";
$res = mysqli_query($conn,$q);




?>

    <h5>All POST</h5>
    <table class="table">
    <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">title</th>
            <th scope="col">description</th>
            <th scope="col">thumbnail</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td scope="col"><?php echo $row["id"];?></td>
            <td scope="col"><?php echo $row["title"];?></td>
            <td scope="col"><?php echo substr($row["description"],0,100) . "...";?></td>
            <td scope="col" width="10%">
                <img class="img-thumbnail" src="img/<?php echo $row["thumbnail"];?>" alt="">
            </td>
            <td scope="col" width="25%">
                <a class="btn btn-info" href="/blog/dashboard.php?page=edit-post&id=<?php echo $row["id"]; ?>">Edit Post</a> | <a class="btn btn-danger" href="/blog/dashboard.php?type=delete-post&id=<?php echo $row["id"]; ?>">Delete Post</a>
            </td>
        </tr>
        <?php }; ?>
    </tbody>
    </table>




