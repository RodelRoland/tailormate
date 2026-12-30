<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Orders';
$basePath = '../';

$orders = $pdo->query(
    'SELECT orders.*, customers.full_name, customers.phone
     FROM orders
     INNER JOIN customers ON orders.customer_id = customers.customer_id
     ORDER BY orders.order_id DESC'
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Orders</h1>
        <p>View and manage customer sewing orders.</p>
    </div>
    <a class="btn btn-primary" href="create.php">Add Order</a>
</div>

<?php if (isset($_GET['message'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['message']) ?></div>
<?php endif; ?>

<div class="table-card">
<?php if (!$orders): ?>
    <div class="empty-state">No orders have been recorded yet.</div>
<?php else: ?>
<div class="table-wrapper">
<table>
<thead>
<tr>
    <th>Customer</th><th>Phone</th><th>Garment</th><th>Delivery</th>
    <th>Total Cost</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($orders as $order): ?>
<tr>
    <td><?= htmlspecialchars($order['full_name']) ?></td>
    <td><?= htmlspecialchars($order['phone']) ?></td>
    <td><?= htmlspecialchars($order['clothing_type']) ?></td>
    <td><?= $order['delivery_date'] ? date('d M Y', strtotime($order['delivery_date'])) : 'Not set' ?></td>
    <td>GH₵ <?= number_format((float)$order['total_cost'], 2) ?></td>
    <td>GH₵ <?= number_format((float)$order['amount_paid'], 2) ?></td>
    <td>GH₵ <?= number_format((float)$order['balance'], 2) ?></td>
    <td><?= htmlspecialchars($order['status']) ?></td>
    <td>
        <div class="actions">
            <a class="btn btn-secondary btn-small" href="view.php?id=<?= (int)$order['order_id'] ?>">View</a>
            <a class="btn btn-secondary btn-small" href="edit.php?id=<?= (int)$order['order_id'] ?>">Edit</a>
            <form method="POST" action="delete.php" onsubmit="return confirm('Delete this order?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$order['order_id'] ?>"><button class="btn btn-danger btn-small" type="submit">Delete</button></form>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
