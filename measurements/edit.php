<?php
require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Edit Measurement';
$basePath = '../';
$error = '';

$measurementId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$measurementId) {
    exit('Invalid measurement ID.');
}

$customers = $pdo->query(
    'SELECT customer_id, full_name, gender
     FROM customers
     ORDER BY full_name ASC'
)->fetchAll();

$statement = $pdo->prepare(
    'SELECT * FROM measurements WHERE measurement_id = :measurement_id'
);
$statement->execute(['measurement_id' => $measurementId]);
$measurement = $statement->fetch();

if (!$measurement) {
    exit('Measurement record not found.');
}

$measurementFields = [
    'neck' => 'Neck',
    'chest' => 'Chest',
    'bust' => 'Bust',
    'under_bust' => 'Under Bust',
    'bust_span' => 'Bust Span',
    'shoulder_to_bust' => 'Shoulder to Bust',
    'shoulder' => 'Shoulder',
    'sleeve_length' => 'Sleeve Length',
    'armhole' => 'Armhole',
    'bicep' => 'Bicep',
    'wrist' => 'Wrist or Cuff',
    'shirt_length' => 'Shirt or Kaftan Length',
    'blouse_length' => 'Blouse Length',
    'dress_length' => 'Dress Length',
    'skirt_length' => 'Skirt Length',
    'waist_to_knee' => 'Waist to Knee',
    'waist' => 'Waist',
    'hip' => 'Hip or Seat',
    'thigh' => 'Thigh',
    'knee' => 'Knee',
    'trouser_length' => 'Trouser Length',
    'trouser_bottom' => 'Trouser Bottom'
];

$customerId = $measurement['customer_id'];
$garmentType = $measurement['garment_type'];
$notes = $measurement['notes'] ?? '';
$values = [];

foreach ($measurementFields as $field => $label) {
    $values[$field] = $measurement[$field] ?? '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerId = filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT);
    $garmentType = trim($_POST['garment_type'] ?? '');

    foreach ($measurementFields as $field => $label) {
        $values[$field] = trim($_POST[$field] ?? '');
    }

    $notes = trim($_POST['notes'] ?? '');

    if (!$customerId || $garmentType === '') {
        $error = 'Please select a customer and garment type.';
    } else {
        $assignments = [
            'customer_id = :customer_id',
            'garment_type = :garment_type'
        ];

        foreach ($measurementFields as $field => $label) {
            $assignments[] = $field . ' = :' . $field;
        }

        $assignments[] = 'notes = :notes';

        $update = $pdo->prepare(
            'UPDATE measurements
             SET ' . implode(', ', $assignments) . '
             WHERE measurement_id = :measurement_id'
        );

        $data = [
            'customer_id' => $customerId,
            'garment_type' => $garmentType,
            'notes' => $notes !== '' ? $notes : null,
            'measurement_id' => $measurementId
        ];

        foreach ($measurementFields as $field => $label) {
            $data[$field] = $values[$field] !== '' ? $values[$field] : null;
        }

        $update->execute($data);

        header('Location: index.php?message=Measurement updated successfully.');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Edit Measurement</h1>
        <p>Update the customer, garment type, or measurements.</p>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form class="form-card" method="POST">
    <?= csrf_field() ?>
    <div class="form-grid">
        <div class="form-group">
            <label for="customer_id">Customer</label>
            <select id="customer_id" name="customer_id" required>
                <?php foreach ($customers as $customer): ?>
                    <option
                        value="<?= (int) $customer['customer_id'] ?>"
                        data-gender="<?= htmlspecialchars($customer['gender'] ?: 'Other') ?>"
                        <?= (string) $customerId === (string) $customer['customer_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($customer['full_name']) ?>
                        (<?= htmlspecialchars($customer['gender'] ?: 'Other') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="garment_type">Garment Type</label>
            <select id="garment_type" name="garment_type" required>
                <?php foreach (['Shirt', 'Kaftan', 'Suit', 'Dress', 'Blouse', 'Skirt', 'Trousers'] as $type): ?>
                    <option
                        value="<?= $type ?>"
                        <?= $garmentType === $type ? 'selected' : '' ?>
                    >
                        <?= $type ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php foreach ($measurementFields as $field => $label): ?>
            <div
                class="form-group"
                data-field-name="<?= $field ?>"
                hidden
            >
                <label for="<?= $field ?>"><?= $label ?> (inches)</label>
                <input
                    id="<?= $field ?>"
                    name="<?= $field ?>"
                    type="number"
                    min="0"
                    step="0.01"
                    value="<?= htmlspecialchars((string) $values[$field]) ?>"
                >
            </div>
        <?php endforeach; ?>

        <div class="form-group full-width">
            <label for="notes">Additional Notes</label>
            <textarea id="notes" name="notes"><?= htmlspecialchars($notes) ?></textarea>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Update Measurement</button>
        <a class="btn btn-secondary" href="index.php">Cancel</a>
    </div>
</form>

<script src="../assets/js/measurements.js"></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
