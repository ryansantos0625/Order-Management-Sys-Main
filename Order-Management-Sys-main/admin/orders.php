<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all orders with product info
$query = "
    SELECT o.id, o.customer_name, p.name AS product_name, o.quantity, 
           (o.quantity * p.price) AS total, o.order_date
    FROM orders o
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_date DESC
";
$orders = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receive Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Receive Orders</a>
    <div>
      <a href="add_product.php" class="btn btn-outline-light btn-sm me-2">Manage Products</a>
      <a href="orders.php" class="btn btn-outline-light btn-sm me-2">Orders</a>
      <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h4>Add New Order</h4>
  <form method="POST" action="process_order.php">
    <div class="row g-2">
      <div class="col-md-4">
        <input type="text" name="customer_name" class="form-control" placeholder="Customer Name" required>
      </div>
      <div class="col-md-4">
        <select name="product_id" class="form-select" required>
          <option value="">Select Product</option>
          <?php foreach ($products as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (₱<?= $p['price'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <input type="number" name="quantity" class="form-control" placeholder="Qty" min="1" required>
      </div>
      <div class="col-md-2">
        <button type="submit" name="place_order" class="btn btn-success w-100">Add Order</button>
      </div>
    </div>
  </form>

  <hr>

  <h4>Order History</h4>
  <table class="table table-striped mt-3">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Product</th>
        <th>Quantity</th>
        <th>Total (₱)</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $order): ?>
        <tr>
          <td><?= $order['id'] ?></td>
          <td><?= htmlspecialchars($order['customer_name']) ?></td>
          <td><?= htmlspecialchars($order['product_name']) ?></td>
          <td><?= $order['quantity'] ?></td>
          <td><?= number_format($order['total'], 2) ?></td>
          <td><?= $order['order_date'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
