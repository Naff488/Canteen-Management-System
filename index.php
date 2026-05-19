<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Smart Canteen Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Quicksand', sans-serif;
      background: linear-gradient(to right, #ffe4ec, #e0f7fa);
      color: #444;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .header {
      background: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }

    .header h1 {
      font-size: 24px;
      color: #ff69b4;
    }

    .header nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #666;
      font-weight: 600;
      transition: 0.3s;
    }

    .header nav a:hover {
      color: #ff69b4;
    }

    .home-section {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 60px 20px;
      text-align: center;
    }

    .home-section h1 {
      font-size: 36px;
      font-weight: 600;
      color: #333;
      margin-bottom: 10px;
    }

    .home-section span {
      color: #ff69b4;
    }

    .home-section p {
      font-size: 18px;
      color: #666;
      margin-bottom: 30px;
    }

    .btn-login {
      background-color: #ff69b4;
      color: white;
      padding: 12px 30px;
      font-size: 16px;
      border: none;
      border-radius: 20px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      transition: background 0.3s;
    }

    .btn-login:hover {
      background-color: #ff3e9e;
    }

    .footer {
      background: white;
      text-align: center;
      padding: 12px;
      font-size: 14px;
      color: #999;
      box-shadow: 0 -2px 4px rgba(0,0,0,0.04);
    }
  </style>
</head>
<body>

<div class="header">
  <h1>Eats On Campus</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
  </nav>
</div>


  <section class="home-section">
    <h1>Welcome to Our <br><span>Smart Canteen</span> 🍰</h1>
    <p>Order fast. Eat smart. Skip the queue with a smile 😄</p>
    <a href="login_form.php" class="btn-login">Login to Order</a>
  </section>

  <div class="footer">
    © 2025 Smart Canteen. All sweetness reserved 💖
  </div>

</body>
</html>
