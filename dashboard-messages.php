<?php include 'dashboard-header.php'; ?>

<h2>✉️ Manage Messages</h2>

<?php
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM contact_messages WHERE id=$id");
    echo "<div class='alert alert-danger'>🗑 Message deleted!</div>";
}
?>

<table class="table table-bordered">
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Action</th></tr>
  <?php $res=$conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
  while($row=$res->fetch_assoc()): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['subject'] ?></td>
    <td><?= nl2br($row['message']) ?></td>
    <td><?= $row['created_at'] ?></td>
    <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a></td>
  </tr>
  <?php endwhile; ?>
</table>

<?php include 'dashboard-footer.php'; ?>
