<?php
<?php
include 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: read.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '') {
        $error = "Username and email are required.";
    } else {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $connection->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
            $stmt->bind_param('sssi', $username, $email, $hash, $id);
        } else {
            $stmt = $connection->prepare("UPDATE users SET username=?, email=? WHERE id=?");
            $stmt->bind_param('ssi', $username, $email, $id);
        }
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: read.php?msg=updated');
            exit;
        } else {
            $error = "Error: " . $connection->error;
        }
    }
}

$stmt = $connection->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($username, $email);
if (!$stmt->fetch()) {
    $stmt->close();
    header('Location: read.php');
    exit;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Edit User</h2>
      <a href="read.php" class="btn btn-secondary">Back to List</a>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" required value="<?= htmlspecialchars($username) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required value="<?= htmlspecialchars($email) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">New Password (leave blank to keep current)</label>
            <input name="password" type="password" class="form-control">
          </div>
          <button class="btn btn-primary" type="submit">Update</button>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>