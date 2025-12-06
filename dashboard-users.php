<?php include 'dashboard-header.php'; ?>

<h2>👤 Manage Users</h2>

<?php
// ADD
if (isset($_POST['add_user'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role  = $_POST['role']; // role_id (1=admin, 2=user)

    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)");
    $stmt->bind_param("sssi", $name, $email, $pass, $role);
    $stmt->execute();

    echo "<div class='alert alert-success'>✅ User added!</div>";
}

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    echo "<div class='alert alert-danger'>🗑 User deleted!</div>";
}

// EDIT
if (isset($_POST['edit_user'])) {
    $id    = (int)$_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role']; // role_id

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role_id=? WHERE id=?");
    $stmt->bind_param("ssii", $name, $email, $role, $id);
    $stmt->execute();

    echo "<div class='alert alert-info'>✏ User updated!</div>";
}
?>

<!-- Add -->
<div class="card mb-3">
  <div class="card-header">➕ Add User</div>
  <div class="card-body">
    <form method="post">
      <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
      <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
      <select name="role" class="form-control mb-2">
        <option value="2">User</option>
        <option value="1">Admin</option>
      </select>
      <button type="submit" name="add_user" class="btn btn-success">Add User</button>
    </form>
  </div>
</div>

<!-- List -->
<table class="table table-bordered">
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
  <?php
  $res = $conn->query("
      SELECT u.id, u.name, u.email, r.role_name 
      FROM users u
      INNER JOIN roles r ON u.role_id = r.id
      ORDER BY u.created_at DESC
  ");
  while ($row = $res->fetch_assoc()): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
    <td><?= ucfirst($row['role_name']); ?></td>
    <td>
      <button class="btn btn-warning btn-sm" data-bs-toggle="collapse" data-bs-target="#editUser<?= $row['id'] ?>">Edit</button>
      <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
      <div id="editUser<?= $row['id'] ?>" class="collapse mt-2">
        <form method="post">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <input type="text" name="name" value="<?= htmlspecialchars($row['name']); ?>" class="form-control mb-2">
          <input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" class="form-control mb-2">
          <select name="role" class="form-control mb-2">
            <option value="2" <?= $row['role_name']=="user"?"selected":"" ?>>User</option>
            <option value="1" <?= $row['role_name']=="admin"?"selected":"" ?>>Admin</option>
          </select>
          <button type="submit" name="edit_user" class="btn btn-info">Update</button>
        </form>
      </div>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php include 'dashboard-footer.php'; ?>
