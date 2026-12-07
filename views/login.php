<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
<title>Sign Up</title>
<!-- Required meta tags -->
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />

<!-- Bootstrap CSS v5.3.8 -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous"
/>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>

<body>
    <div class="bg-light">
        <div style="height: 100vh;">
            <div class="row h-100 m-0">
                <div class="w-50 my-auto mx-auto">
                    <div class="border-0 py-3">
                        <h1 class="text-center text-primary display-1">LOGIN<i class="fa-solid fa-right-to-bracket text-primary"></i></h1>
                    </div>
                    <div class="card-body">
                        <form action="../actions/login.php" method="post">
                            <div class="row">
                                <div class="mb-3 col-3">
                                    <label for="username" class="form-label">Username</label>
                                </div>
                                <div class="mb-3 col-9">
                                    <input type="text" name="username" id="username" class="form-control fw-bold" maxlength="15" placeholder="Username" required>
                                    </div>
                            </div>
                            <div class="row">
                                <div class="mb-5 col-3">
                                    <label for="password" class="form-label">Password</label>
                                </div>
                                <div class="mb-3 col-9">
                                    <input type="password" name="password" id="password" class="form-control" minlength="8" placeholder="Password" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-3"></div>
                                <div class="col-9">
                                    <button type="submit" class="btn btn-primary w-100">Login</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3"></div>
                                <div class="col-9 d-flex justify-content-center">
                                    <button type="button" class="btn btn-danger w-50"
                                            data-bs-toggle="modal" data-bs-target="#accountModal">
                                        Create an Account
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>

    <div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content p-5">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="registration w-100 mx-auto">
                        <form action="../actions/register.php" method="post">
                            <h1 class="text-center text-danger mb-3"><i class="fa-solid fa-user-plus"></i>Registration</h1>
                        <div class="row  mb-3">
                            <div class="col-6">
                                <label for="first-name" class="form-label">First Name</label>
                                <input type="text" name="first_name" id="first-name" class="form-control" required autofocus>
                            </div>
                            <div class="col-6">
                                <label for="last-name" class="form-label">Last Name</label>
                                <input type="text" name="last_name" id="last-name" class="form-control" required autofocus>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control fw-bold" maxlength="15" required>
                        </div>
                        <div class="mb-5">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" minlength="8" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Register</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
