<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo "Access denied.";
    exit;
}

include '../db.php';
$result = $conn->query("SELECT * FROM food_items");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Menu Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f0f0f0;
        }
        h2 {
            text-align: center;
        }
        .actions {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            background-color: white;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        a.button {
            padding: 6px 12px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 5px;
        }
        a.button.delete {
            background-color: #e74c3c;
        }
        a.button.orders {
            background-color: #3498db;
        }
    </style>
</head>
<body>

<h2>🍽️ Admin Panel - Menu Management</h2>

<div class="actions">
    <a href="add_item.php" class="button">➕ Add New Item</a>
    <a href="view_orders.php" class="button orders">📋 View All Orders</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Food Name</th>
        <th>Price (₹)</th>
        <th>Availability</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['availability']; ?></td>
            <td>
                <a href="edit_item.php?id=<?php echo $row['id']; ?>" class="button">✏️ Edit</a>
                <a href="delete_item.php?id=<?php echo $row['id']; ?>" class="button delete" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
