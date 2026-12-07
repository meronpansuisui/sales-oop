<?php
    require_once '../classes/User.php';

    $user = new User();

    $id = $_SESSION['user_id'];
    $userData = $user->GetUser($id);
?>
<nav class="navbar navbar-expand">
    <div class="container">
        <ul class="navbar-nav w-100 flex-row align-items-center">
            <li class="nav-item flex-fill text-start">
                <i class="fa-solid fa-house fs-4"></i>
            </li>
            <li class="nav-item flex-fill text-center">
                <a href="#" class="nav-link fw-bold">
                    <?= "Welcome, " . $userData['username'] ?>
                </a>
            </li>
            <li class="nav-item flex-fill text-end">
                <a href="logout.php" class="nav-link"><i class="fa-solid fa-user-xmark text-danger  fs-4"></i></a>
            </li>
        </ul>
    </div>
</nav>