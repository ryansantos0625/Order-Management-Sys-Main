<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Super Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      letter-spacing: 1px;
    }
    .dashboard-card {
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07);
      background: #fff;
      padding: 2rem;
      margin-top: 2rem;
    }
    .dashboard-actions .btn {
      min-width: 160px;
      margin-bottom: 1rem;
      font-size: 1.05rem;
    }
    .welcome-text {
      font-size: 1.2rem;
      color: #343a40;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand">Super Admin Panel</a>
    <div>
      <a href="manage_admins.php" class="btn btn-outline-light btn-sm me-2">Manage Admins</a>
      <a href="add_product.php" class="btn btn-outline-light btn-sm me-2">Manage Products</a>
      <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="dashboard-card mx-auto mt-5" style="max-width: 600px;">
    <h3 class="mb-4 text-center">Dashboard</h3>
    <p class="welcome-text text-center mb-4">
      Welcome, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>!
    </p>
    <div class="dashboard-actions d-flex flex-column align-items-center">
      <a href="manage_admins.php" class="btn btn-primary mb-2 w-100">Manage Admins</a>
      <a href="add_product.php" class="btn btn-success mb-2 w-100">Manage Products</a>
      <a href="../auth/logout.php" class="btn btn-outline-danger w-100">Logout</a>
    </div>
    <hr>
    <p class="text-muted text-center mt-3">Use the dashboard to manage admins, products, and view reports.</p>
  </div>
</div>
</body>
</html>
