<?php
require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Add Customer';
$basePath = '../';
$error = '';

$fullName = '';
$phone = '';
$gender = '';
$address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($fullName === '' || $phone === '') {
        $error = 'Full name and phone number are required.';
    } else {
        $statement = $pdo->prepare(
            'INSERT INTO customers (full_name, phone, gender, address)
             VALUES (:full_name, :phone, :gender, :address)'
        );

        $statement->execute([
            'full_name' => $fullName,
            'phone' => $phone,
            'gender' => $gender !== '' ? $gender : null,
            'address' => $address !== '' ? $address : null,
        ]);

        header('Location: index.php?message=Customer added successfully.');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Add Customer</h1>
        <p>Enter the customer's basic information.</p>
    </div>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form class="form-card" method="POST">
    <?= csrf_field() ?>
    <div class="form-grid">
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input
                id="full_name"
                name="full_name"
                type="text"
                value="<?= htmlspecialchars($fullName) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input
                id="phone"
                name="phone"
                type="text"
                value="<?= htmlspecialchars($phone) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="gender">Gender</label>
            <select id="gender" name="gender">
                <option value="">Select gender</option>
                <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $gender === 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>

        <div class="form-group full-width">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?= htmlspecialchars($address) ?></textarea>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Save Customer</button>
        <a class="btn btn-secondary" href="index.php">Cancel</a>
    </div>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
