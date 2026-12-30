<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Order Details';
$basePath = '../';

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$orderId) exit('Invalid order ID.');

$statement = $pdo->prepare(
    'SELECT orders.*, customers.full_name, customers.phone, customers.address
     FROM orders
     INNER JOIN customers ON orders.customer_id = customers.customer_id
     WHERE orders.order_id = :order_id'
);
$statement->execute(['order_id' => $orderId]);
$order = $statement->fetch();
if (!$order) exit('Order not found.');

require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div><h1>Order Details</h1><p>Complete information for the selected order.</p></div>
    <a class="btn btn-secondary" href="index.php">Back to Orders</a>
</div>

<div class="form-card">
<div class="form-grid">
<?php
$details = [
    'Customer' => $order['full_name'],
    'Phone' => $order['phone'],
    'Garment Type' => $order['clothing_type'],
    'Fabric' => $order['fabric'] ?: 'Not specified',
    'Colour' => $order['colour'] ?: 'Not specified',
    'Status' => $order['status'],
    'Order Date' => date('d M Y', strtotime($order['order_date'])),
    'Delivery Date' => date('d M Y', strtotime($order['delivery_date'])),
    'Total Cost' => 'GH₵ ' . number_format((float)$order['total_cost'], 2),
    'Amount Paid' => 'GH₵ ' . number_format((float)$order['amount_paid'], 2),
    'Balance' => 'GH₵ ' . number_format((float)$order['balance'], 2),
];
foreach ($details as $label => $value):
?>
<div class="form-group"><label><?= $label ?></label><p><?= htmlspecialchars($value) ?></p></div>
<?php endforeach; ?>

<div class="form-group full-width">
    <label>Notes</label>
    <p><?= nl2br(htmlspecialchars($order['notes'] ?: 'No additional notes.')) ?></p>
</div>
</div>

<div class="form-actions">
    <a class="btn btn-primary" href="edit.php?id=<?= (int)$order['order_id'] ?>">Edit Order</a>
    <a class="btn btn-secondary" href="index.php">Close</a>
</div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
