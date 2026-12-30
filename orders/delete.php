<?php
require __DIR__ . '/../includes/bootstrap.php';
require_post_request();
$orderId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$orderId) exit('Invalid order ID.');
$pdo->prepare('DELETE FROM orders WHERE order_id = :order_id')->execute(['order_id' => $orderId]);
header('Location: index.php?message=Order deleted successfully.');
exit;
