<?php
include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM food_items WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: admin_panel.php");
} else {
    echo "Delete failed.";
}
?>
