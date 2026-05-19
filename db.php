<?php
$host = "localhost";
$user = "nafida";
$pass = "naf123";
$dbname = "canteendb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>