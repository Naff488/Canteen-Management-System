<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    echo "Please login first.";
    exit;
}

// Get the logged-in username
$username = $_SESSION['username'];

// Get user ID
$user_result = $conn->query("SELECT id FROM users WHERE username='$username'");
if ($user_result->num_rows == 1) {
    $user = $user_result->fetch_assoc();
    $user_id = $user['id'];

    // Get user orders
    $orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC");
} else {
    echo "User not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Orders</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #f9f9f9;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #008cba;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        a.btn {
            display: inline-block;
            margin: 10px auto;
            padding: 8px 16px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .cancel-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }
        .cancel-btn:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>
    <h2>📋 Your Orders</h2>
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'cancelled') {
    echo "<p style='color:green;text-align:center;'>✅ Order cancelled successfully.</p>";
} ?>

    <div style="text-align:center;"><a href="user_dashboard.php" class="btn">← Back to Dashboard</a></div>

    <table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Date</th>
        <th>Total (₹)</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php
    if ($orders->num_rows > 0) {
        while ($row = $orders->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['order_date'] . "</td>";
            echo "<td>" . $row['total'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            
            // ✅ Show cancel button only if status is 'pending'
            if (strtolower($row['status']) === 'pending') {
                echo "<td>
                        <form action='cancel_order.php' method='POST' onsubmit='return confirm(\"Are you sure you want to cancel this order?\");'>
                            <input type='hidden' name='order_id' value='" . $row['id'] . "' />
                            <button type='submit'>❌ Cancel</button>
                        </form>
                      </td>";
            } else {
                echo "<td>-</td>";
            }

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No orders yet.</td></tr>";
    }
    ?>
</table>

</body>
</html>
