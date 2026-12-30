<?php
require __DIR__ . '/../includes/bootstrap.php';

$isEdit = isset($_GET['id']);
$pageTitle = $isEdit ? 'Edit Order' : 'Add Order';
$basePath = '../';
$error = '';

$customers = $pdo->query(
    'SELECT customer_id, full_name, phone FROM customers ORDER BY full_name ASC'
)->fetchAll();

$orderId = $isEdit ? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) : null;

$data = [
    'customer_id' => filter_input(INPUT_GET, 'customer_id', FILTER_VALIDATE_INT) ?: '',
    'clothing_type' => '',
    'fabric' => '',
    'colour' => '',
    'order_date' => date('Y-m-d'),
    'delivery_date' => '',
    'total_cost' => '',
    'amount_paid' => '',
    'status' => 'Pending',
    'notes' => ''
];

if ($isEdit) {
    if (!$orderId) exit('Invalid order ID.');
    $statement = $pdo->prepare('SELECT * FROM orders WHERE order_id = :order_id');
    $statement->execute(['order_id' => $orderId]);
    $order = $statement->fetch();
    if (!$order) exit('Order not found.');
    $data = $order;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) {
        if ($key !== 'order_id' && array_key_exists($key, $_POST)) {
            $data[$key] = trim($_POST[$key]);
        }
    }

    $customerId = filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT);
    $total = is_numeric($data['total_cost']) ? (float)$data['total_cost'] : 0;
    $paid = is_numeric($data['amount_paid']) ? (float)$data['amount_paid'] : 0;
    $balance = $total - $paid;

    if (!$customerId || $data['clothing_type'] === '' || $data['order_date'] === '' || $data['delivery_date'] === '') {
        $error = 'Customer, garment type, order date and delivery date are required.';
    } elseif ($total < 0 || $paid < 0) {
        $error = 'Cost and payment values cannot be negative.';
    } elseif ($paid > $total) {
        $error = 'Amount paid cannot be greater than total cost.';
    } else {
        $params = [
            'customer_id' => $customerId,
            'clothing_type' => $data['clothing_type'],
            'fabric' => $data['fabric'] !== '' ? $data['fabric'] : null,
            'colour' => $data['colour'] !== '' ? $data['colour'] : null,
            'order_date' => $data['order_date'],
            'delivery_date' => $data['delivery_date'],
            'total_cost' => $total,
            'amount_paid' => $paid,
            'balance' => $balance,
            'status' => $data['status'],
            'notes' => $data['notes'] !== '' ? $data['notes'] : null,
        ];

        if ($isEdit) {
            $params['order_id'] = $orderId;
            $sql = 'UPDATE orders SET customer_id=:customer_id, clothing_type=:clothing_type,
                    fabric=:fabric, colour=:colour, order_date=:order_date,
                    delivery_date=:delivery_date, total_cost=:total_cost,
                    amount_paid=:amount_paid, balance=:balance, status=:status,
                    notes=:notes WHERE order_id=:order_id';
            $message = 'Order updated successfully.';
        } else {
            $sql = 'INSERT INTO orders (customer_id, clothing_type, fabric, colour,
                    order_date, delivery_date, total_cost, amount_paid, balance, status, notes)
                    VALUES (:customer_id, :clothing_type, :fabric, :colour, :order_date,
                    :delivery_date, :total_cost, :amount_paid, :balance, :status, :notes)';
            $message = 'Order added successfully.';
        }

        $pdo->prepare($sql)->execute($params);
        header('Location: index.php?message=' . urlencode($message));
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><?= $isEdit ? 'Edit Order' : 'Add Order' ?></h1>
        <p><?= $isEdit ? 'Update the selected sewing order.' : 'Record a new sewing order.' ?></p>
    </div>
</div>

<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if (!$customers): ?>
<div class="alert alert-error">Add at least one customer before creating an order.</div>
<?php else: ?>
<form class="form-card" method="POST">
    <?= csrf_field() ?>
<div class="form-grid">
    <div class="form-group full-width">
        <label for="customer_id">Customer</label>
        <select id="customer_id" name="customer_id" required>
            <option value="">Select customer</option>
            <?php foreach ($customers as $customer): ?>
            <option value="<?= (int)$customer['customer_id'] ?>" <?= (string)$data['customer_id'] === (string)$customer['customer_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($customer['full_name']) ?> - <?= htmlspecialchars($customer['phone']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="clothing_type">Garment Type</label>
        <input id="clothing_type" name="clothing_type" value="<?= htmlspecialchars($data['clothing_type']) ?>" required>
    </div>

    <div class="form-group">
        <label for="fabric">Fabric Description</label>
        <input id="fabric" name="fabric" value="<?= htmlspecialchars($data['fabric'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="colour">Colour</label>
        <input id="colour" name="colour" value="<?= htmlspecialchars($data['colour'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
        <?php foreach (['Pending','In Progress','Ready','Delivered'] as $status): ?>
            <option value="<?= $status ?>" <?= $data['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
        <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="order_date">Order Date</label>
        <input id="order_date" name="order_date" type="date" value="<?= htmlspecialchars($data['order_date']) ?>" required>
    </div>

    <div class="form-group">
        <label for="delivery_date">Delivery Date</label>
        <input id="delivery_date" name="delivery_date" type="date" value="<?= htmlspecialchars($data['delivery_date']) ?>" required>
    </div>

    <div class="form-group">
        <label for="total_cost">Total Cost (GH₵)</label>
        <input id="total_cost" name="total_cost" type="number" min="0" step="0.01" value="<?= htmlspecialchars((string)$data['total_cost']) ?>" required>
    </div>

    <div class="form-group">
        <label for="amount_paid">Amount Paid (GH₵)</label>
        <input id="amount_paid" name="amount_paid" type="number" min="0" step="0.01" value="<?= htmlspecialchars((string)$data['amount_paid']) ?>" required>
    </div>

    <div class="form-group full-width">
        <label for="notes">Additional Notes</label>
        <textarea id="notes" name="notes"><?= htmlspecialchars($data['notes'] ?? '') ?></textarea>
    </div>
</div>

<div class="form-actions">
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Update Order' : 'Save Order' ?></button>
    <a class="btn btn-secondary" href="index.php">Cancel</a>
</div>
</form>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
