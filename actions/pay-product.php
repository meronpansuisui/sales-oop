<?php
session_start();
require_once __DIR__ . '/../classes/User.php';
$user = new User();

$id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);

// if ($id === false || $id === null || $id < 1) {
//     http_response_code(400);
//     exit('Invalid product ID.');
// }

$user->PayProduct($_POST, $id);