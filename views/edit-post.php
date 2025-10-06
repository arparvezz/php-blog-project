<?php
  $postId = $_GET["id"];
  $q = "SELECT * FROM blogs WHERE id = $postId";
  $res = mysqli_query($conn,$q);
?>
<h5>Edit POST</h5>
<?php while($row = mysqli_fetch_assoc($res)){;  ?>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="post-type" value="edit-post">
  <div class="mb-3">
    <label for="title" class="form-label">Thumbnail</label>
    <input type="file" class="form-control" name="thumbnail" id="thumbnail" value="<?php echo $row["thumbnail"];?>">
  </div>
  <div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" class="form-control" id="title"name="title" value="<?php echo $row["title"];?>" >
  </div>
  <div class="mb-3">
    <label for="description" class="form-label">description</label>
    <textarea type="text" class="form-control" id="description" name="description">
      <?php echo $row["description"];?>
    </textarea>
  </div>
  <button type="submit" class="btn btn-primary">Update Post</button>
  <?php  }; ?>
</form>
