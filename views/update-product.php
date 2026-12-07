<?php
    session_start();

    require_once __DIR__ . "/../classes/User.php";
    $product = new User();

    $id = $_GET['id'];

    $products = $product->GetProduct($id);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Update Product</title>

 <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

        <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <div class="container p-0 m-0 mx-auto" style="max-width: 120%;">
        <div class="back-page w-50 mt-3 mx-auto">
            <a href="dashboard.php" class="text-decoration-none text-dark"><i class="fa-solid fa-angle-left"></i></a>
        </div>
        <div class="form-container mx-auto">
            <!-- form -->
            <div class="form-container mx-auto my-5 d-flex justify-content-center">
                <form action="../actions/update-product.php?id=<?= $id ?>" method="post">
                    <h1 class="display-4 text-warning mb-4 text-center"><i class="fa-solid fa-pen-to-square"></i>Edit Product</h1>
                    <input type="hidden" name="id" value="<?= (int) $products['id'] ?>">
                    <div class="mb-4">
                        <label for="product-name" class="form-label">Product Name</label>
                        <input type="text" name="product_name" id="product-name" class="form-control" value="<?= $products['product_name'] ?>">
                    </div>
                    <div class="row">
                        <div class="col mb-4">
                            <label for="price" class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price" class="form-control" maxlength="50" value="<?= $products['price'] ?>">
                            </div>
                        </div>
                        <div class="col mb-4">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" maxlength="50" value="<?= $products['quantity'] ?>">
                        </div>      
                    </div>
                    <button type="submit" class="btn btn-warning w-100 mb-4 text-white" name="btn_update">Edit</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>