<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user';

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        echo "<div style='
                margin: 50px auto;
                width: 400px;
                padding: 30px;
                text-align: center;
                background: #e8f5e9;
                border-radius: 10px;
                font-family: Segoe UI, sans-serif;
                color: #2e7d32;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            '>
            ✅ <strong>Registered successfully!</strong><br><br>
            <a href='login_form.php' style='color: #1e88e5; text-decoration: none;'>👉 Login here</a>
        </div>";
    } else {
        echo "<div style='
                margin: 50px auto;
                width: 400px;
                padding: 30px;
                text-align: center;
                background: #ffebee;
                border-radius: 10px;
                font-family: Segoe UI, sans-serif;
                color: #c62828;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            '>
            ❌ <strong>Username already exists or an error occurred.</strong>
        </div>";
    }

    $stmt->close();
}
?>
