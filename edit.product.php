<?php
include "config.php";
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$message = "";
$id = $_GET['id'];

// Get current product data
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

// Handle form submission
if ($_POST) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    $conn->query("UPDATE products SET name='$name', price='$price', stock='$stock' WHERE id=$id");
    $_SESSION['message'] = "✅ Product updated successfully!";
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #dc7575ff;
            color: #333;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background: #555351ff;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit Product</h2>
        
        <form method="POST">
            <label>Product Name:</label>
            <input name="name" value="<?= $product['name'] ?>" required>
            
            <label>Price:</label>
            <input name="price" type="number" step="0.01" value="<?= $product['price'] ?>" required>
            
            <label>Stock:</label>
            <input name="stock" type="number" value="<?= $product['stock'] ?>" required>
            
            <button type="submit">💾 Update Product</button>
        </form>
        
        <a href="products.php" class="back-link">← Cancel</a>
    </div>
</body>
</html>