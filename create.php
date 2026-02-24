<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
</head>
<body>
    <div>
                <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Create User</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body>
            <div>
                <h2 class="mb-3">Create User</h2>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="username" class =></label>
                    </div>
                ></form>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>        <?php
        <?php
        include 'db.php';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
        
            if ($username === '' || $email === '' || $password === '') {
                $error = "All fields are required.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $connection->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param('sss', $username, $email, $hash);
                if ($stmt->execute()) {
                    $stmt->close();
                    header('Location: read.php?msg=created');
                    exit;
                } else {
                    $error = "Error: " . $connection->error;
                }
            }
        }
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width,initial-scale=1">
          <title>Create User</title>
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light">
          <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2>Create User</h2>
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
                    <input name="username" class="form-control" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" required>
                  </div>
                  <button class="btn btn-primary" type="submit">Create</button>
                </form>
              </div>
            </div>
          </div>
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>
    </div>
    
</body>
</html>