<?php
include '../db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $availability = $_POST['availability'];

    $conn->query("INSERT INTO food_items (name, price, availability) VALUES ('$name', '$price', '$availability')");
    header("Location: admin_panel.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Food Item</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #eef2f3, #8e9eab);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background-color: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: 350px;
    }

    h3 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 25px;
    }

    input[type="text"],
    input[type="number"],
    select {
      width: 100%;
      padding: 12px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #388e3c;
    }
  </style>
</head>
<body>

  <form method="POST">
    <h3>➕ Add New Food Item</h3>
    <input type="text" name="name" placeholder="Food Name" required>
    <input type="number" name="price" placeholder="Price ₹" required>
    <select name="availability">
      <option value="Available">Available</option>
      <option value="Unavailable">Unavailable</option>
    </select>
    <button type="submit">Add Item</button>
  </form>

</body>
</html>
