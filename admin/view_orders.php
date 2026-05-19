<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "Access denied.";
    exit;
}

include '../db.php';

// Fetch orders with user info
$orders_sql = "SELECT orders.*, users.username 
               FROM orders 
               JOIN users ON orders.user_id = users.id 
               ORDER BY orders.order_date DESC";
$orders_result = $conn->query($orders_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - All Orders</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f6f8fa;
            font-size: 14px;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #222;
            margin-bottom: 25px;
            font-size: 24px;
        }
        .order-box {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.07);
            border-left: 5px solid transparent;
        }
        .status-pending {
            border-left-color: #f1c40f;
            background-color: #fff9e6;
        }
        .status-cancelled {
            border-left-color: #e74c3c;
            background-color: #ffecec;
        }
        .status-delivered {
            border-left-color: #2ecc71;
            background-color: #eaffea;
        }
        .order-header {
            margin-bottom: 10px;
            font-weight: 500;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 13px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
        p {
            margin-top: 10px;
            font-style: italic;
            color: #888;
        }
        .btn-deliver {
            margin-top: 10px;
            display: inline-block;
            background-color: #2ecc71;
            color: white;
            border: none;
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>📋 All Orders Overview</h2>

<?php if ($orders_result->num_rows > 0): ?>
    <?php while ($order = $orders_result->fetch_assoc()): ?>
        <?php
            $status = strtolower($order['status']);
            $status_class = $status === 'pending' ? 'status-pending' : ($status === 'cancelled' ? 'status-cancelled' : 'status-delivered');
        ?>
        <div class="order-box <?= $status_class ?>">
            <div class="order-header">
                <strong>Order #<?= $order['id'] ?></strong> | 
                <strong>User:</strong> <?= htmlspecialchars($order['username']) ?> | 
                <strong>Date:</strong> <?= $order['order_date'] ?> | 
                <strong>Total:</strong> ₹<?= $order['total'] ?> | 
                <strong>Status:</strong> <?= ucfirst($status) ?>
            </div>

            <?php
            $order_id = $order['id'];
            $items_sql = "SELECT fi.name, od.quantity, od.price
                          FROM order_details od
                          JOIN food_items fi ON od.food_id = fi.id
                          WHERE od.order_id = $order_id";
            $items_result = $conn->query($items_sql);
            ?>

            <?php if ($items_result->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>Food Item</th>
                        <th>Quantity</th>
                        <th>Price (₹)</th>
                    </tr>
                    <?php while ($item = $items_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= $item['price'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>No food items in this order.</p>
            <?php endif; ?>

            <?php if ($status === 'pending'): ?>
                <form action="update_status.php" method="POST">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <button type="submit" class="btn-deliver">✅ Mark as Delivered</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No orders found.</p>
<?php endif; ?>

</body>
</html>
