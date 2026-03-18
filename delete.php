<?php
include "config.php";
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get product name before deleting (for confirmation message)
    $result = $conn->query("SELECT name FROM products WHERE id=$id");
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $product_name = $product['name'];
        
        // Delete the product
        $conn->query("DELETE FROM products WHERE id=$id");
        
        $_SESSION['message'] = "Product '$product_name' deleted successfully!";
    } else {
        $_SESSION['message'] = "Product not found!";
    }
}

header("Location: products.php");
exit();
?>