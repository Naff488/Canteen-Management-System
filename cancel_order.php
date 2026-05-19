<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo "Please login first.";
    exit;
}

// Check if order_id is set in POST
if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Get the logged-in user's ID
    $username = $_SESSION['username'];
    $user_result = $conn->query("SELECT id FROM users WHERE username='$username'");

    if ($user_result->num_rows === 1) {
        $user = $user_result->fetch_assoc();
        $user_id = $user['id'];

        // Check if the order belongs to the logged-in user and is still pending
        $check_order = $conn->query("SELECT * FROM orders WHERE id=$order_id AND user_id=$user_id AND status='Pending'");

        if ($check_order->num_rows === 1) {
            // Update order status to 'Cancelled'
            $update = $conn->query("UPDATE orders SET status='Cancelled' WHERE id=$order_id");

            if ($update) {
                header("Location: view_orders.php?msg=cancelled");
                exit;
            } else {
                echo "❌ Failed to cancel the order.";
            }
        } else {
            echo "⚠️ Invalid request or the order is already processed.";
        }
    } else {
        echo "User not found.";
    }
} else {
    echo "Invalid access.";
}
?>
