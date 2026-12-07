<?php

require_once __DIR__ . '/Database.php';

class User extends Database {

    public function register($request){
        $first_name = $request['first_name'];
        $last_name  = $request['last_name'];
        $username   = $request['username'];
        $password   = password_hash($request['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, username, password)
                VALUES ('$first_name', '$last_name', '$username', '$password')";
        
        if($this->conn->query($sql)){
            header("Location: ../views/login.php");
            exit;
        }
        else
        {
            echo "Error: " . $sql . "<br>" . $this->conn->error;
        }
    }

    public function login($request){
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $this->conn->query($sql);

        if($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if(password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                header("Location: ../views/dashboard.php");
            }
            else {
                echo "Invalid password.";
            }
        }
        else {
            echo "User not found.";
        }
    }

    public function GetUser($id){
        $sql = "SELECT * FROM users WHERE id= $id";

        if($result = $this->conn->query($sql))
        {
            return $result->fetch_assoc();
        }
        else
        {
            die("Error retrieving user information: " . $this->conn->error);
        }
    }
    
    public function GetAllProducts(){
        $sql = "SELECT * FROM products";

        if($result = $this->conn->query($sql)){
            return $result;
        }
        else{
            die("Error retrieving product information: " . $this->conn->error);
        }
    }

    public function GetProduct($id){
        $sql = "SELECT * FROM products WHERE id= $id";

        if($result = $this->conn->query($sql))
        {
            return $result->fetch_assoc();
        }
        else
        {
            die("Error retrieving product information: " . $this->conn->error);
        }
    }

    public  function DeleteProduct($id)
    {   
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        if (!$stmt) {
            die("Error preparing product deletion: " . $this->conn->error);
        }

        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            die("Error deleting product: " . $stmt->error);
        }

        $stmt->close();
        header("Location: dashboard.php");
        exit;
    }

    public function UpdateProduct($request, $id)
    {   
        $product_name = $request['product_name'];
        $price  = $request['price'];
        $quantity   = $request['quantity'];
        
        $sql = "UPDATE products
                SET product_name = '$product_name',
                    price = '$price',
                    quantity = '$quantity'
                WHERE id = $id";

        if ($this->conn->query($sql))
        {
            header("Location: ../views/dashboard.php");
            exit;
        }
        else
        {
            die("Error updating product: " . $this->conn->error);
        }
    }

    public function AddProduct($request)
    {
        $product_name = $request['product_name'];
        $price  = $request['price'];
        $quantity   = $request['quantity'];
        
        $sql = "INSERT INTO products(product_name, price, quantity) 
                VALUES ('$product_name','$price','$quantity')";

        if ($this->conn->query($sql))
        {
            header("Location: ../views/dashboard.php");
            exit;
        }
        else
        {
            die("Error adding product: " . $this->conn->error);
        }
    }

    public function BuyProduct($request, $id)
    {
        $buy_quantity = $request['buy_quantity'];

        $_SESSION['buy_quantity'] = $buy_quantity;

        header(
            "Location: ../views/pay-product.php?id=" . $id .
            "&buy_quantity=" . $buy_quantity
        );
        exit;
    }

    public function PayProduct($request, $id)
    {
        $product = $this->GetProduct($id);

        $currentStock = $product['quantity'];
        $buyQuantity = $request['buy_quantity'];
        $remainingStock = $currentStock - $buyQuantity;

        $sql = "UPDATE products
                SET quantity = '$remainingStock'
                WHERE id = $id";
        
        if($this->conn->query($sql))
        {
            header("Location: ../views/dashboard.php");
            exit;
        }
        else{
            die("Error payment" . $this->conn->error);
        }
    }
}
?>