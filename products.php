<?php
include "config.php";
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Check for messages from other pages (delete, edit, etc.)
$message = "";
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// Get all products from database
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products List - Inventory System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }
        
        .message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }
        
        th {
            background: #007bff;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        /* Button Styles */
        .edit-btn {
            background: #ffc107;
            color: #333;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            margin-right: 8px;
            display: inline-block;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .edit-btn:hover {
            background: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(255, 193, 7, 0.3);
        }
        
        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            display: inline-block;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .delete-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.3);
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background: #e7f3ff;
            color: #007bff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            background: #cce5ff;
            transform: translateX(-5px);
        }
        
        .no-products {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .no-products h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #999;
        }
        
        .no-products p {
            font-size: 16px;
            color: #aaa;
        }
        
        .add-product-btn {
            display: inline-block;
            margin: 20px 0;
            padding: 12px 24px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .add-product-btn:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }
        
        .table-wrapper {
            overflow-x: auto;
        }
        
        /* Stock level indicators */
        .stock-low {
            color: #dc3545;
            font-weight: bold;
        }
        
        .stock-medium {
            color: #0a0a0aff;
            font-weight: bold;
        }
        
        .stock-good {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Products List</h2>
        
        <!-- Success/Error Messages -->
        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
        
        <!-- Add Product Button -->
        <a href="add_product.php" class="add-product-btn">➕ Add New Product</a>
        
        <!-- Products Table -->
        <?php if ($result->num_rows > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                            <td>$<?= number_format($row['price'], 2) ?></td>
                            <td>
                                <?php
                                $stock = $row['stock'];
                                if ($stock == 0) {
                                    echo '<span class="stock-low">OUT OF STOCK</span>';
                                } elseif ($stock < 10) {
                                    echo '<span class="stock-low">' . $stock . ' (Low)</span>';
                                } elseif ($stock < 50) {
                                    echo '<span class="stock-medium">' . $stock . '</span>';
                                } else {
                                    echo '<span class="stock-good">' . $stock . '</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="edit_product.php?id=<?= $row['id'] ?>" class="edit-btn">
                                    ✏️ Edit
                                </a>
                                <a href="delete.php?id=<?= $row['id'] ?>" 
                                   class="delete-btn" 
                                   onclick="return confirm('⚠️ Are you sure you want to delete:\n\n<?= htmlspecialchars($row['name']) ?>?\n\nThis action cannot be undone!')">
                                    🗑️ Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <p style="margin-top: 15px; color: #666;">
                <strong>Total Products:</strong> <?= $result->num_rows ?>
            </p>
            
        <?php else: ?>
            <div class="no-products">
                <h3>📦 No Products Found</h3>
                <p>Your inventory is empty. Start by adding your first product!</p>
                <br>
                <a href="add_product.php" class="add-product-btn">➕ Add Your First Product</a>
            </div>
        <?php endif; ?>
        
        <!-- Back to Dashboard Link -->
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>
```

---