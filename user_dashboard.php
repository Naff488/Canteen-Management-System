<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login_form.php");
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Smart Canteen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        header {
            background-color:rgb(253, 29, 167);
            padding: 20px;
            color: white;
            text-align: center;
        }

        .dashboard {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            padding: 25px 40px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 12px;
        }

        h2, h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .btn {
            background-color:rgb(244, 11, 139);
            color: white;
            padding: 8px 16px;
            border: none;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }

        .btn:hover {
            background-color:rgb(255, 3, 167);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #f5f5f5;
        }

        input[type="number"] {
            width: 60px;
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .logout {
            float: right;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

    </style>
</head>
<body>
<header>
    <div class="top-bar">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?> 🍽️</h2>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</header>

<div class="dashboard">
    <h3>Available Food Items</h3>
    <a href="view_orders.php" class="btn">📋 View My Orders</a>

    <table>
        <tr>
            <th>Food Name</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
        <?php
        $sql = "SELECT * FROM food_items WHERE availability = 'available'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['price']}</td>
                        <td>
                            <form action='order_item.php' method='POST' style='display: flex; justify-content: center; gap: 10px;'>
                                <input type='hidden' name='item_id' value='{$row['id']}'>
                                <input type='number' name='quantity' value='1' min='1' required>
                        </td>
                        <td>
                                <button type='submit' class='btn'>🛒 Order Now</button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No items available.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
