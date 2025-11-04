<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
      min-height: 100vh;
    }
    .dashboard-card {
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
      border-radius: 1rem;
      transition: transform 0.2s;
    }
    .dashboard-card:hover {
      transform: translateY(-4px) scale(1.02);
      box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    }
    .navbar-brand {
      font-weight: bold;
      letter-spacing: 1px;
      font-size: 1.5rem;
    }
    .welcome-text {
      font-size: 1.1rem;
      font-weight: 500;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      </ul>
      <div class="d-flex align-items-center gap-3">
        <span class="welcome-text text-light">Welcome, <?= htmlspecialchars($user['username']) ?></span>
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="dashboard-card p-4 bg-white">
        <h5 class="mb-3"><i class="bi bi-box-seam text-primary"></i> Products</h5>
        <p>View, add, edit, or remove products from your store.</p>
        <a href="add_product.php" class="btn btn-primary">Go to Products</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4 bg-white">
        <h5 class="mb-3"><i class="bi bi-receipt text-success"></i> Orders</h5>
        <p>Manage customer orders and track order status.</p>
        <a href="orders.php" class="btn btn-success">Go to Orders</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card p-4 bg-white">
        <h5 class="mb-3"><i class="bi bi-clock-history text-warning"></i> Transactions</h5>
        <p>View transaction history and sales analytics.</p>
        <a href="transactions.php" class="btn btn-warning text-white">View Transactions</a>
      </div>
    </div>
  </div>
  <div class="mt-5">
    <h3>Dashboard Overview</h3>
    <p class="lead">Quickly manage products, orders, and view your store's performance.</p>
  </div>
</div>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
