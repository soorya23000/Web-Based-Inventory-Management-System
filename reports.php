<?php
include "config.php";
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$results = null;

if ($_POST) {
    $from = $_POST['from'];
    $to = $_POST['to'];

    $results = $conn->query("
        SELECT t.*, p.name 
        FROM transactions t
        JOIN products p ON t.product_id = p.id
        WHERE DATE(t.date) BETWEEN '$from' AND '$to'
        ORDER BY t.date DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; padding:20px; }
        .container { background:#fff; padding:20px; max-width:900px; margin:auto; border-radius:8px; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:10px; border:1px solid #ddd; text-align:left; }
        th { background:#007bff; color:white; }
        button { padding:10px; background:#28a745; color:white; border:none; }
    </style>
</head>
<body>

<div class="container">
<h2>📊 Stock Transaction Report</h2>

<form method="POST">
    From: <input type="date" name="from" required>
    To: <input type="date" name="to" required>
    <button type="submit">Generate Report</button>
</form>

<?php if ($results): ?>
<table>
    <tr>
        <th>Date</th>
        <th>Product</th>
        <th>Type</th>
        <th>Quantity</th>
        <th>User</th>
    </tr>
    <?php while($row = $results->fetch_assoc()): ?>
    <tr>
        <td><?= $row['date'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['type'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= $row['user'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php endif; ?>

<br>
<a href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
