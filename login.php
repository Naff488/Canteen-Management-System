<?php
session_start();
include 'db.php';

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    echo "Please login from the form.";
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        if ($row['role'] == 'admin') {
            header("Location: admin/admin_panel.php");
        } else {
            header("Location: user_dashboard.php");
        }
    } else {
        echo "❌ Invalid password.";
    }
} else {
    echo "❌ User not found.";
}
?>