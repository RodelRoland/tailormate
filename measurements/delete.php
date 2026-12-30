<?php
require __DIR__ . '/../includes/bootstrap.php';
require_post_request();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); if(!$id) exit('Invalid measurement ID.');
$stmt=$pdo->prepare('DELETE FROM measurements WHERE measurement_id=:id'); $stmt->execute(['id'=>$id]);
header('Location: index.php?message=Measurement deleted successfully.'); exit;
