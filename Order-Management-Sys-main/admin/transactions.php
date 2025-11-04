<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all transactions (orders joined with products)
$query = "
    SELECT o.id, o.customer_name, p.name AS product_name, p.price, o.quantity, 
           (o.quantity * p.price) AS total, o.order_date
    FROM orders o
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_date DESC
";
$transactions = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Transaction History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Transaction History</a>
    <div>
      <a href="products.php" class="btn btn-outline-light btn-sm me-2">Products</a>
      <a href="orders.php" class="btn btn-outline-light btn-sm me-2">Orders</a>
      <a href="transactions.php" class="btn btn-outline-light btn-sm me-2">Transactions</a>
      <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h4>Transaction History</h4>
  <a href="generate_pdf.php" class="btn btn-danger mb-3">Download PDF Report</a>

  <table class="table table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total (₱)</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($transactions as $t): ?>
        <tr>
          <td><?= $t['id'] ?></td>
          <td><?= htmlspecialchars($t['customer_name']) ?></td>
          <td><?= htmlspecialchars($t['product_name']) ?></td>
          <td><?= number_format($t['price'], 2) ?></td>
          <td><?= $t['quantity'] ?></td>
          <td><?= number_format($t['total'], 2) ?></td>
          <td><?= $t['order_date'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
