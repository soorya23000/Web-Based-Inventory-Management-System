<?php
include "config.php";

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Get statistics from database
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_stock = $conn->query("SELECT SUM(stock) as total FROM products")->fetch_assoc()['total'];
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 10")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Inventory System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }
        .header {
            background: #007bff;
            color: white;
            padding: 20px;
        }
        .header h1 {
            margin: 0;
        }
        nav {
            background: #0056b3;
            padding: 15px 20px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            padding: 8px 15px;
            border-radius: 4px;
        }
        nav a:hover {
            background: #003d82;
        }
        .container {
            padding: 20px;
        }
        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 200px;
        }
        .card h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
        }
        .card p {
            margin: 0;
            font-size: 36px;
            font-weight: bold;
            color: #007bff;
        }
        .low-stock-card p {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📦 Inventory Management System</h1>
        <p>Welcome, <strong><?php echo $_SESSION['user']; ?></strong>!</p>
    </div>
    
    
    <nav>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="products.php">📋 Products</a>
        <a href="add_product.php">➕ Add Product</a>
        <a href="transaction.php">💰 Transactions</a>
        <a href="reports.php">📊 Reports</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>

    <div class="container">
        <h2>Dashboard Overview</h2>
        
        <div class="cards">
            <div class="card">
                <h3>Total Products</h3>
                <p><?php echo $total_products; ?></p>
            </div>

            <div class="card">
                <h3>Total Stock</h3>
                <p><?php echo $total_stock ? $total_stock : 0; ?></p>
            </div>

            <div class="card low-stock-card">
                <h3>Low Stock Items</h3>
                <p><?php echo $low_stock; ?></p>
            </div>
        </div>
    </div>
</body>
</html>
