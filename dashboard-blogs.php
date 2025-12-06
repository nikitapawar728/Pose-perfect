<?php include 'dashboard-header.php'; ?>

<h2>📰 Manage Blogs</h2>

<?php
// --- ADD BLOG ---
if (isset($_POST['add_blog'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['image']['name'];
    if ($image) {
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }
    $conn->query("INSERT INTO blog_posts (title, content, image) VALUES ('$title','$content','$image')");
    echo "<div class='alert alert-success'>Blog added successfully!</div>";
}

// --- DELETE BLOG ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM blog_posts WHERE id=$id");
    echo "<div class='alert alert-danger'>Blog deleted!</div>";
}

// --- EDIT BLOG ---
if (isset($_POST['edit_blog'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['image']['name'];

    if ($image) {
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
        $conn->query("UPDATE blog_posts SET title='$title', content='$content', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE blog_posts SET title='$title', content='$content' WHERE id=$id");
    }
    echo "<div class='alert alert-info'>Blog updated!</div>";
}
?>

<!-- Add Blog Form -->
<div class="card mb-3">
  <div class="card-header">➕ Add Blog</div>
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="title" class="form-control mb-2" placeholder="Blog Title" required>
      <textarea name="content" class="form-control mb-2" placeholder="Content" required></textarea>
      <input type="file" name="image" class="form-control mb-2">
      <button type="submit" name="add_blog" class="btn btn-success">Add Blog</button>
    </form>
  </div>
</div>

<!-- Show Blogs -->
<table class="table table-bordered">
  <tr><th>ID</th><th>Title</th><th>Image</th><th>Created</th><th>Action</th></tr>
  <?php
  $result = $conn->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
  while ($row = $result->fetch_assoc()):
  ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><img src="uploads/<?= $row['image'] ?>" width="60"></td>
    <td><?= $row['created_at'] ?></td>
    <td>
      <!-- Edit Button (inline form in modal style) -->
      <button class="btn btn-warning btn-sm" data-bs-toggle="collapse" data-bs-target="#edit<?= $row['id'] ?>">Edit</button>
      <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this blog?');">Delete</a>

      <!-- Edit Form -->
      <div id="edit<?= $row['id'] ?>" class="collapse mt-2">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <input type="text" name="title" class="form-control mb-2" value="<?= htmlspecialchars($row['title']) ?>">
          <textarea name="content" class="form-control mb-2"><?= htmlspecialchars($row['content']) ?></textarea>
          <input type="file" name="image" class="form-control mb-2">
          <button type="submit" name="edit_blog" class="btn btn-info">Update</button>
        </form>
      </div>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php include 'dashboard-footer.php'; ?>
