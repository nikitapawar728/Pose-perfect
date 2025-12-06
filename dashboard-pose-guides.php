<?php include 'dashboard-header.php'; ?>

<h2>📸 Manage Pose Guides</h2>

<?php
// ADD
if (isset($_POST['add_pose'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $category = $_POST['category'];
    $image = $_FILES['image']['name'] ?? '';

    if ($image) move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");

    $conn->query("INSERT INTO pose_guides (title, description, category, image) VALUES ('$title','$desc','$category','$image')");
    echo "<div class='alert alert-success'>✅ Pose Guide added!</div>";
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM pose_guides WHERE id=$id");
    echo "<div class='alert alert-danger'>🗑 Pose Guide deleted!</div>";
}

// EDIT
if (isset($_POST['edit_pose'])) {
    $id = (int)$_POST['id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $category = $_POST['category'];
    $image = $_FILES['image']['name'] ?? '';

    if ($image) {
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");
        $conn->query("UPDATE pose_guides SET title='$title', description='$desc', category='$category', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE pose_guides SET title='$title', description='$desc', category='$category' WHERE id=$id");
    }
    echo "<div class='alert alert-info'>✏ Pose Guide updated!</div>";
}
?>

<!-- Add Form -->
<div class="card mb-3">
  <div class="card-header">➕ Add Pose Guide</div>
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
      <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
      <input type="text" name="category" class="form-control mb-2" placeholder="Category">
      <input type="file" name="image" class="form-control mb-2">
      <button type="submit" name="add_pose" class="btn btn-success">Add Pose Guide</button>
    </form>
  </div>
</div>

<!-- List -->
<table class="table table-bordered">
  <tr><th>ID</th><th>Title</th><th>Category</th><th>Image</th><th>Action</th></tr>
  <?php $res=$conn->query("SELECT * FROM pose_guides ORDER BY created_at DESC");
  while($row=$res->fetch_assoc()): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['category'] ?></td>
    <td><img src="uploads/<?= $row['image'] ?>" width="60"></td>
    <td>
      <button class="btn btn-warning btn-sm" data-bs-toggle="collapse" data-bs-target="#editPose<?= $row['id'] ?>">Edit</button>
      <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
      <div id="editPose<?= $row['id'] ?>" class="collapse mt-2">
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <input type="text" name="title" value="<?= $row['title'] ?>" class="form-control mb-2">
          <textarea name="description" class="form-control mb-2"><?= $row['description'] ?></textarea>
          <input type="text" name="category" value="<?= $row['category'] ?>" class="form-control mb-2">
          <input type="file" name="image" class="form-control mb-2">
          <button type="submit" name="edit_pose" class="btn btn-info">Update</button>
        </form>
      </div>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php include 'dashboard-footer.php'; ?>
