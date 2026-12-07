<?php
    session_start();

    require_once __DIR__ . "/../classes/User.php";
    $product = new User();

    $id = $_GET['id'];
    $buy_quantity = $_GET['buy_quantity'];
    $_SESSION['buy_quantity'] = $buy_quantity;

    $products = $product->GetProduct($id);

    if(!$products){
        die("product not found.");
    }

    $totalprice = $products['price'] * $buy_quantity;
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Pay Product</title>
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
                <h1 class="text-success mb-4"><i class="fa-solid fa-hand-holding-dollar"></i>Payment</h1>

                    <form action="../actions/pay-product.php" method="post">
                    <input type="hidden" name="product_id" value="<?= $id ?>">
                    <input type="hidden" name="buy_quantity" value="<?= $buy_quantity ?>">
                    <!-- payment input -->
                    <label for="product-name" class="form-label">Product Name</label>
                    <h2 class="text-bold mb-3">
                        <?= $products['product_name'] ?>
                    </h2>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="totalprice" class="form-label">Total Price</label>
                            <h2 class="text-bold">
                                $<?= $totalprice ?>
                            </h2>
                        </div>
                        <div class="col">
                            <label for="stocks" class="form-label">Pay Quantity</label>
                            <h2 class="text-bold">
                                <?= $buy_quantity ?>
                            </h2>
                            <span class="text-danger fs-6">
                                Maximum of <?= $products['quantity']?>
                            </span>
                        </div>
                    </div>
                
                    <label for="payment" class="form-label">Payment</label>
                    <div class="input-group mb-2 w-75 mx-auto">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" name="payment" id="payment"
                               min="<?= number_format((float) $totalprice, 2, '.', '') ?>"
                               step="0.01" required>
                    </div>

                    <button type="submit" name="btn_buy" class="btn btn-success text-white w-100 mx-auto">Pay</button>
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
