<?php
include '../db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM food_items WHERE id = $id");
$item = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Item</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #d7d2cc, #304352);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background-color: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 350px;
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 25px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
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
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>

  <form action="update_item.php" method="POST">
    <h2>✏️ Edit Food Item</h2>
    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">

    <label>Food Name:</label>
    <input type="text" name="name" value="<?php echo $item['name']; ?>" required>

    <label>Price (₹):</label>
    <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>" required>

    <label>Availability:</label>
    <select name="availability">
      <option value="Available" <?php if($item['availability'] == 'Available') echo 'selected'; ?>>Available</option>
      <option value="Unavailable" <?php if($item['availability'] == 'Unavailable') echo 'selected'; ?>>Unavailable</option>
    </select>

    <button type="submit">Update Item</button>
  </form>

</body>
</html>
