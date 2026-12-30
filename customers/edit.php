<?php
require __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Edit Customer';
$basePath = '../';
$error = '';

$customerId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$customerId) {
    exit('Invalid customer ID.');
}

$statement = $pdo->prepare(
    'SELECT * FROM customers WHERE customer_id = :customer_id'
);
$statement->execute(['customer_id' => $customerId]);
$customer = $statement->fetch();

if (!$customer) {
    exit('Customer not found.');
}

$fullName = $customer['full_name'];
$phone = $customer['phone'];
$gender = $customer['gender'] ?? '';
$address = $customer['address'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($fullName === '' || $phone === '') {
        $error = 'Full name and phone number are required.';
    } else {
        $update = $pdo->prepare(
            'UPDATE customers
             SET full_name = :full_name,
                 phone = :phone,
                 gender = :gender,
                 address = :address
             WHERE customer_id = :customer_id'
        );

        $update->execute([
            'full_name' => $fullName,
            'phone' => $phone,
            'gender' => $gender !== '' ? $gender : null,
            'address' => $address !== '' ? $address : null,
            'customer_id' => $customerId,
        ]);

        header('Location: index.php?message=Customer updated successfully.');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Edit Customer</h1>
        <p>Update the selected customer's information.</p>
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
        <button class="btn btn-primary" type="submit">Update Customer</button>
        <a class="btn btn-secondary" href="index.php">Cancel</a>
    </div>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>
