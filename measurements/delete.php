<?php
require __DIR__ . '/../config/database.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); if(!$id) exit('Invalid measurement ID.');
$stmt=$pdo->prepare('DELETE FROM measurements WHERE measurement_id=:id'); $stmt->execute(['id'=>$id]);
header('Location: index.php?message=Measurement deleted successfully.'); exit;
