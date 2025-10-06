<?php

?>
<h5>Edit POST</h5>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="post-type" value="add-new-post">
  <div class="mb-3">
    <label for="title" class="form-label">Thumbnail</label>
    <input type="file" class="form-control" name="thumbnail" id="thumbnail">
  </div>
  <div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" class="form-control" id="title"name="title">
  </div>
  <div class="mb-3">
    <label for="description" class="form-label">description</label>
    <textarea type="text" class="form-control" id="description"name="description">
    </textarea>
  </div>
  <button type="submit" class="btn btn-primary">Add Post</button>
</form>
