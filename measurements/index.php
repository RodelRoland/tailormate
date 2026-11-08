<?php
require __DIR__ . '/../config/database.php';

$pageTitle = 'Measurements';
$basePath = '../';

$statement = $pdo->query(
    'SELECT measurements.*, customers.full_name, customers.gender
     FROM measurements
     INNER JOIN customers
         ON measurements.customer_id = customers.customer_id
     ORDER BY measurements.measurement_id DESC'
);

$measurements = $statement->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Measurements</h1>
        <p>Manage garment-specific measurement profiles.</p>
    </div>

    <a class="btn btn-primary" href="create.php">Add Measurement</a>
</div>

<?php if (isset($_GET['message'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_GET['message']) ?>
    </div>
<?php endif; ?>

<div class="table-card">
    <?php if (!$measurements): ?>
        <div class="empty-state">No measurement records have been added yet.</div>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Gender</th>
                        <th>Garment</th>
                        <th>Waist</th>
                        <th>Hip</th>
                        <th>Chest/Bust</th>
                        <th>Length</th>
                        <th>Recorded</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($measurements as $measurement): ?>
                        <?php
                        $chestOrBust = $measurement['bust']
                            ?? $measurement['chest']
                            ?? '';

                        $mainLength = $measurement['dress_length']
                            ?? $measurement['skirt_length']
                            ?? $measurement['blouse_length']
                            ?? $measurement['shirt_length']
                            ?? $measurement['trouser_length']
                            ?? '';
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($measurement['full_name']) ?></td>
                            <td><?= htmlspecialchars($measurement['gender'] ?: 'Other') ?></td>
                            <td><?= htmlspecialchars($measurement['garment_type']) ?></td>
                            <td><?= htmlspecialchars((string) ($measurement['waist'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($measurement['hip'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) $chestOrBust) ?></td>
                            <td><?= htmlspecialchars((string) $mainLength) ?></td>
                            <td><?= date('d M Y', strtotime($measurement['recorded_at'])) ?></td>
                            <td>
                                <div class="actions">
                                    <a
                                        class="btn btn-secondary btn-small"
                                        href="edit.php?id=<?= (int) $measurement['measurement_id'] ?>"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        class="btn btn-danger btn-small"
                                        href="delete.php?id=<?= (int) $measurement['measurement_id'] ?>"
                                        onclick="return confirm('Delete this measurement record?');"
                                    >
                                        Delete
                                    </a>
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
