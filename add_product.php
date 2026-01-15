<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['p_name']);
    $price = $_POST['p_price'];
    $qty   = $_POST['p_qty'];

    // Challenge: ป้องกันค่าติดลบ
    if ($price < 0 || $qty < 0) {
        echo "<script>alert('ราคาหรือจำนวนห้ามติดลบ!'); window.history.back();</script>";
    } else {
        $sql = "INSERT INTO products (p_name, p_price, p_qty) VALUES ('$name', '$price', '$qty')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>เพิ่มสินค้า</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>เพิ่มสินค้าใหม่</h3>
    <form method="POST">
        <input type="text" name="p_name" class="form-control mb-2" placeholder="ชื่อสินค้า" required>
        <input type="number" step="0.01" name="p_price" class="form-control mb-2" placeholder="ราคา" required>
        <input type="number" name="p_qty" class="form-control mb-2" placeholder="จำนวน" required>
        <button type="submit" name="submit" class="btn btn-success">บันทึก</button>
        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
    </form>
</body>
</html>