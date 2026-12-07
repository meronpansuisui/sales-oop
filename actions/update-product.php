<?php

require_once __DIR__ . '/../classes/User.php';
$user = new User();

$id = $_GET['id'];

$user->UpdateProduct($_POST, $id);
?>