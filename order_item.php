<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login_form.php");
    exit;
}

function showMessage($type, $message) {
    $color = $type === 'success' ? '#2e7d32' : '#c62828';
    $bg = $type === 'success' ? '#e8f5e9' : '#ffebee';
    echo "<div style='
        margin: 50px auto;
        width: 400px;
        padding: 30px;
        text-align: center;
        background: $bg;
        border-radius: 10px;
        font-family: Segoe UI, sans-serif;
        color: $color;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    '>
        $message<br><br>
        <a href='user_dashboard.php' style='color: #1e88e5;'>👉 Go back to Dashboard</a>
    </div>";
    exit;
}

if (isset($_POST['item_id']) && isset($_POST['quantity'])) {
    $item_id = $_POST['item_id'];
    $quantity = (int) $_POST['quantity'];

    if ($quantity < 1) {
        showMessage('error', '⚠️ Quantity must be at least 1.');
    }

    $username = $_SESSION['username'];

    // Get user ID
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user_result = $stmt->get_result();
    $user = $user_result->fetch_assoc();
    $user_id = $user['id'];
    $stmt->close();

    // Get food price
    $stmt = $conn->prepare("SELECT price FROM food_items WHERE id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $food_result = $stmt->get_result();

    if ($food_result->num_rows == 0) {
        showMessage('error', '⚠️ Invalid food item.');
    }

    $food = $food_result->fetch_assoc();
    $price = $food['price'];
    $total = $price * $quantity;
    $order_date = date('Y-m-d H:i:s');
    $status = 'pending'; // match your ENUM lowercase

    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_date, total, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $user_id, $order_date, $total, $status);
    
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;
        $stmt->close();

        // Insert into order_details table
        $stmt = $conn->prepare("INSERT INTO order_details (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item_id, $quantity, $price);

        if ($stmt->execute()) {
            showMessage('success', '✅ Order placed successfully!');
        } else {
            showMessage('error', '❌ Failed to insert order details.');
        }

        $stmt->close();
    } else {
        showMessage('error', '❌ Error placing order.');
    }

} else {
    showMessage('error', '⚠️ Invalid order data.');
}
?>
