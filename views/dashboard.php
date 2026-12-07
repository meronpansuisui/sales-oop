<?php
    session_start();

    require_once __DIR__ . "/../classes/User.php";
    $product = new User();

    if (isset($_POST['btn_delete'], $_POST['product_id'])) {
        $product->DeleteProduct((int) $_POST['product_id']);
    }

    $products = $product->GetAllProducts();

    if(!$products){
        die("product not found.");
    }
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Dashboard</title>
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

        <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
>
    </head>

    <body>
        <?php
            include "menu.php";
        ?>
        <div class="container">
            <div class="productlist mx-auto w-75 mt-5">
                <div class="row">
                    <div class="col-11">
                        <h1>Products List</h1>
                    </div>
                    <div class="col-1">
                        <h1 class="ms-auto">
                            <button class="btn" data-bs-toggle="modal" data-bs-target="#accountModal">
                                <i class="fs-1 fa-solid fa-plus text-info"></i>
                            </button>
                        </h1>
                    </div>
                </div>
                <table class="table text-center align-middle">
                    <thead>
                        <tr>
                            <th class="bg-dark text-white">Id</th>
                            <th class="bg-dark text-white">Product Name</th>
                            <th class="bg-dark text-white">Price</th>
                            <th class="bg-dark text-white">Quantity</th>
                            <th class="bg-dark text-white"></th>
                            <th class="bg-dark text-white"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while($row = $products->fetch_assoc()){
                        ?>
                                <tr>
                                    <td><?= $row['id']?></td>
                                    <td><?= $row['product_name']?></td>
                                    <td><?= $row['price']?></td>
                                    <td><?= $row['quantity']?></td>
                                    <td>
                                        <form action="" method="post">
                                            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                            <a href="update-product.php?id=<?= $row['id'] ?>"
                                            class="btn bg-warning">
                                            <i class="fa-solid fa-pencil text-dark"></i>
                                            </a>
                                            <button type="submit" name="btn_delete" class="btn bg-danger">
                                            <i class="fa-solid fa-trash text-white"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="buy-product.php?id=<?= $row['id'] ?>" class="btn bg-success">
                                            <i class="fa-solid fa-cash-register text-white"></i>
                                        </a>
                                    </td>
                                </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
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
                    <div class="w-100 mx-auto">
                        <form action="../actions/add-product.php" method="post">
                            <h1 class="text-center text-info mb-3"><i class="fa-solid fa-box"></i></i>Add Product</h1>

                            <div class="mb-3">
                                <label for="product-name" class="form-label">Product Name</label>
                                <input type="text" name="product_name" id="product-name" class="form-control fw-bold" maxlength="15" required autofocus>
                            </div>
                            <div class="row  mb-3">
                                <div class="col-6">
                                    <label for="price" class="form-label">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="price" class="form-control" maxlength="50" >
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" name="btn-add" class="btn btn-info w-100">Add</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>å
    </div>
    </body>
</html>
