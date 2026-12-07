<?php

require_once __DIR__ . '/../classes/User.php';
$user = new User();

$id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);

// if ($id === false || $id === null || $id < 1) {
//     http_response_code(400);
//     exit('商品IDが正しくありません。');
// }

$user->BuyProduct($_POST, $id);
?>