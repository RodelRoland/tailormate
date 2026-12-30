<?php
// create.php handles both adding and editing; it edits when an id is supplied.
if (!isset($_GET['id'])) {
    exit('Invalid order ID.');
}

require __DIR__ . '/create.php';
