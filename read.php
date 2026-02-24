<?php
<?php
include 'db.php';
$rows = [];
$res = $connection->query("SELECT id, username, email, created_at FROM users ORDER BY id DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) $rows[] = $r;
}
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Users</h2>
      <a href="create.php" class="btn btn-success">Create New</a>
    </div>

    <?php if ($msg === 'created'): ?>
      <div class="alert alert-success">User created.</div>
    <?php elseif ($msg === 'updated'): ?>
      <div class="alert alert-success">User updated.</div>
    <?php elseif ($msg === 'deleted'): ?>
      <div class="alert alert-success">User deleted.</div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Username</th>
              <th>Email</th>
              <th>Created</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($rows) === 0): ?>
              <tr><td colspan="5" class="text-center py-3">No users found.</td></tr>
            <?php else: foreach ($rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['username']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
                <td>
                  <a href="update.php?id=<?= urlencode($r['id']) ?>" class="btn btn-sm btn-primary">Edit</a>
                  <a href="delete.php?id=<?= urlencode($r['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>