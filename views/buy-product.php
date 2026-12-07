<?php
    session_start();

    require_once __DIR__ . "/../classes/User.php";
    $product = new User();

    $id = $_GET['id'];

    $products = $product->GetProduct($id);

    if(!$products){
        die("product not found.");
    }
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Buy Product</title>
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
        <div class="container mt-5">
            <div class="buy-page w-50 mx-auto">
                <h1 class="text-success mb-4"><i class="fa-solid fa-cash-register"></i>Buy Product</h1>

                    <form action="../actions/buy-product.php" method="post">
                    <label for="product-name" class="form-label">Product Name</label>
                    <h2 class="text-bold mb-3">
                        <?= $products['product_name'] ?>
                    </h2>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="price" class="form-label">Price</label>
                            <h2 class="text-bold">
                                $<?= $products['price'] ?>
                            </h2>
                        </div>
                        <div class="col">
                            <label for="stocks" class="form-label">Stocks Left</label>
                            <h2 class="text-bold">
                                <?= $products['quantity']?>
                            </h2>
                        </div>
                    </div>

                    <input type="hidden" name="product_id" value="<?= (int) $products['id'] ?>">

                    <label for="buy_quantity" class="form-label">Buy Quantity</label>
                    <input type="number" class="form-control mb-2"
                        name="buy_quantity" id="buy_quantity"
                        min="1" max="<?= (int) $products['quantity'] ?>" required>

                    <button type="submit" name="btn_buy"
                            class="btn btn-success text-white w-100">Buy</button>
                </form>
            </div>
    
        </div>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>