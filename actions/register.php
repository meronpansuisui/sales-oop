<?php

require_once __DIR__ . '/../classes/User.php';
$user = new User();

$user->register($_POST);
?>