<?php
require __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Customers';
$basePath = '../';
$customers = $pdo->query('SELECT * FROM customers ORDER BY customer_id DESC')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div><h1>Customers</h1><p>View and manage registered customers.</p></div>
    <a class="btn btn-primary" href="create.php">Add Customer</a>
</div>
<?php if (isset($_GET['message'])): ?>
<div class="alert alert-success"><?= htmlspecialchars($_GET['message']) ?></div>
<?php endif; ?>
<div class="table-card">
<?php if (!$customers): ?>
<div class="empty-state">No customers have been registered yet.</div>
<?php else: ?>
<div class="table-wrapper"><table>
<thead><tr><th>ID</th><th>Full Name</th><th>Phone</th><th>Gender</th><th>Address</th><th>Date Registered</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($customers as $customer): ?>
<tr>
<td><?= (int)$customer['customer_id'] ?></td>
<td><?= htmlspecialchars($customer['full_name']) ?></td>
<td><?= htmlspecialchars($customer['phone']) ?></td>
<td><?= htmlspecialchars($customer['gender'] ?? '') ?></td>
<td><?= htmlspecialchars($customer['address'] ?? '') ?></td>
<td><?= date('d M Y', strtotime($customer['date_registered'])) ?></td>
<td><div class="actions">
<a class="btn btn-primary btn-small" href="../measurements/create.php?customer_id=<?= (int)$customer['customer_id'] ?>">Add Measurement</a>
<a class="btn btn-secondary btn-small" href="edit.php?id=<?= (int)$customer['customer_id'] ?>">Edit</a>
<form method="POST" action="delete.php" onsubmit="return confirm('Delete this customer and all connected records?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$customer['customer_id'] ?>"><button class="btn btn-danger btn-small" type="submit">Delete</button></form>
</div></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
