<?php
include 'connect.php';
$id = $_GET['id'];

// ลดจำนวนลง 1 แต่ไม่ให้ต่ำกว่า 0
$sql = "UPDATE products SET p_qty = p_qty - 1 WHERE id = $id AND p_qty > 0";
mysqli_query($conn, $sql);
header("Location: index.php");
?>