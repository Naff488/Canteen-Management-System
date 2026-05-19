<?php
include '../db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$availability = $_POST['availability'];

$sql = "UPDATE food_items SET name='$name', price='$price', availability='$availability' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: admin_panel.php");
} else {
    echo "Error updating record: " . $conn->error;
}
?>
