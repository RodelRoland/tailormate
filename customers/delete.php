<?php
require __DIR__ . '/../includes/bootstrap.php';
require_post_request();

$customerId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$customerId) {
    exit('Invalid customer ID.');
}

$statement = $pdo->prepare(
    'DELETE FROM customers WHERE customer_id = :customer_id'
);
$statement->execute(['customer_id' => $customerId]);

header('Location: index.php?message=Customer deleted successfully.');
exit;
