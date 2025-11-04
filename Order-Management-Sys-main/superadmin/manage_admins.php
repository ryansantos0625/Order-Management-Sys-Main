<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all admins
$stmt = $pdo->query("SELECT * FROM users WHERE role='admin'");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Admins</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Manage Admins</a>
    <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-4">
  <h4>Register New Admin</h4>
  <form method="POST" action="process_admin.php">
    <div class="row g-2">
      <div class="col-md-4">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>
      <div class="col-md-4">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="col-md-4">
        <button type="submit" name="register" class="btn btn-success w-100">Register Admin</button>
      </div>
    </div>
  </form>

  <hr>

  <h4>Existing Admins</h4>
  <table class="table table-striped mt-3">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Status</th>
        <th>Date Added</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($admins as $admin): ?>
        <tr>
          <td><?= $admin['id'] ?></td>
          <td><?= htmlspecialchars($admin['username']) ?></td>
          <td>
            <span class="badge bg-<?= $admin['status'] === 'active' ? 'success' : 'secondary' ?>">
              <?= ucfirst($admin['status']) ?>
            </span>
          </td>
          <td><?= $admin['date_added'] ?></td>
          <td>
            <form method="POST" action="process_admin.php" class="d-inline">
              <input type="hidden" name="id" value="<?= $admin['id'] ?>">
              <?php if ($admin['status'] === 'active'): ?>
                <button type="submit" name="suspend" class="btn btn-warning btn-sm">Suspend</button>
              <?php else: ?>
                <button type="submit" name="activate" class="btn btn-success btn-sm">Activate</button>
              <?php endif; ?>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
