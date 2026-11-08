<?php
require __DIR__ . '/../config/database.php';
$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$orderId) exit('Invalid order ID.');
$pdo->prepare('DELETE FROM orders WHERE order_id = :order_id')->execute(['order_id' => $orderId]);
header('Location: index.php?message=Order deleted successfully.');
exit;
