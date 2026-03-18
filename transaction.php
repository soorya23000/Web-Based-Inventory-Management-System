<?php
include "config.php";
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_POST) {
    $id = $_POST['id'];
    $type = $_POST['type'];
    $qty = $_POST['qty'];

    $p = $conn->query("SELECT stock FROM products WHERE id=$id")->fetch_assoc();

    if ($type == "IN") {
        $new = $p['stock'] + $qty;
    } else {
        $new = $p['stock'] - $qty;
    }

    $conn->query("UPDATE products SET stock=$new WHERE id=$id");
    $date = date("Y-m-d H:i:s");
$user = $_SESSION['user'];

$conn->query("INSERT INTO transactions 
(product_id, type, quantity, date, user) 
VALUES ('$id', '$type', '$qty', '$date', '$user')");

    $message = "✅ Stock updated successfully!";
}

$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Transaction</title>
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
        select, input {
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
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
        }
        .message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📊 Stock In / Out</h2>
        
        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>Select Product:</label>
            <select name="id" required>
                <option value="">-- Choose Product --</option>
                <?php while($p = $products->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>"><?= $p['name'] ?> (Current: <?= $p['stock'] ?>)</option>
                <?php endwhile; ?>
            </select>
            
            <label>Transaction Type:</label>
            <select name="type" required>
                <option value="IN">Stock IN (+)</option>
                <option value="OUT">Stock OUT (-)</option>
            </select>
            
            <label>Quantity:</label>
            <input name="qty" type="number" placeholder="Enter Quantity" required>
            
            <button type="submit">Submit Transaction</button>
        </form>
        
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>