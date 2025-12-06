<?php include 'dashboard-header.php'; ?>

<h2>🎬 Manage Tutorials</h2>

<?php
// ADD
if (isset($_POST['add_tutorial'])) {
    $title = $_POST['title'];
    $cat = $_POST['category'];
    $url = $_POST['youtube_url'];
    $conn->query("INSERT INTO tutorials (title, category, youtube_url) VALUES ('$title','$cat','$url')");
    echo "<div class='alert alert-success'>✅ Tutorial added!</div>";
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM tutorials WHERE id=$id");
    echo "<div class='alert alert-danger'>🗑 Tutorial deleted!</div>";
}

// EDIT
if (isset($_POST['edit_tutorial'])) {
    $id = (int)$_POST['id'];
    $title = $_POST['title'];
    $cat = $_POST['category'];
    $url = $_POST['youtube_url'];
    $conn->query("UPDATE tutorials SET title='$title', category='$cat', youtube_url='$url' WHERE id=$id");
    echo "<div class='alert alert-info'>✏ Tutorial updated!</div>";
}
?>

<!-- Add Form -->
<div class="card mb-3">
  <div class="card-header">➕ Add Tutorial</div>
  <div class="card-body">
    <form method="post">
      <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
      <input type="text" name="category" class="form-control mb-2" placeholder="Category">
      <input type="url" name="youtube_url" class="form-control mb-2" placeholder="YouTube URL" required>
      <button type="submit" name="add_tutorial" class="btn btn-success">Add Tutorial</button>
    </form>
  </div>
</div>

<!-- List -->
<table class="table table-bordered">
  <tr><th>ID</th><th>Title</th><th>Category</th><th>URL</th><th>Action</th></tr>
  <?php $res=$conn->query("SELECT * FROM tutorials ORDER BY created_at DESC");
  while($row=$res->fetch_assoc()): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['category'] ?></td>
    <td><a href="<?= $row['youtube_url'] ?>" target="_blank">View</a></td>
    <td>
      <button class="btn btn-warning btn-sm" data-bs-toggle="collapse" data-bs-target="#editTut<?= $row['id'] ?>">Edit</button>
      <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
      <div id="editTut<?= $row['id'] ?>" class="collapse mt-2">
        <form method="post">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <input type="text" name="title" value="<?= $row['title'] ?>" class="form-control mb-2">
          <input type="text" name="category" value="<?= $row['category'] ?>" class="form-control mb-2">
          <input type="url" name="youtube_url" value="<?= $row['youtube_url'] ?>" class="form-control mb-2">
          <button type="submit" name="edit_tutorial" class="btn btn-info">Update</button>
        </form>
      </div>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php include 'dashboard-footer.php'; ?>
