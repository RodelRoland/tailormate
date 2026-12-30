<?php
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Dashboard';
$basePath = '';

$totalCustomers = (int) $pdo->query(
    'SELECT COUNT(*) FROM customers'
)->fetchColumn();

$totalMeasurements = (int) $pdo->query(
    'SELECT COUNT(*) FROM measurements'
)->fetchColumn();

$totalOrders = (int) $pdo->query(
    'SELECT COUNT(*) FROM orders'
)->fetchColumn();

require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Manage customer records, measurements, and sewing orders.</p>
    </div>

    <a class="btn btn-primary" href="customers/create.php">Add Customer</a>
</div>

<div class="card-grid">
    <section class="card">
        <h3>Total Customers</h3>
        <div class="number"><?= $totalCustomers ?></div>
    </section>

    <section class="card">
        <h3>Measurement Records</h3>
        <div class="number"><?= $totalMeasurements ?></div>
    </section>

    <section class="card">
        <h3>Total Orders</h3>
        <div class="number"><?= $totalOrders ?></div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
