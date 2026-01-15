<?php
include 'connect.php';
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$data = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {
    $name = $_POST['p_name'];
    $price = $_POST['p_price'];
    $qty = $_POST['p_qty'];

    if ($price >= 0 && $qty >= 0) {
        $sql = "UPDATE products SET p_name='$name', p_price='$price', p_qty='$qty' WHERE id=$id";
        mysqli_query($conn, $sql);
        header("Location: index.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>แก้ไขสินค้า</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>แก้ไขข้อมูลสินค้า</h3>
    <form method="POST">
        <input type="text" name="p_name" class="form-control mb-2" value="<?php echo $data['p_name']; ?>">
        <input type="number" step="0.01" name="p_price" class="form-control mb-2" value="<?php echo $data['p_price']; ?>">
        <input type="number" name="p_qty" class="form-control mb-2" value="<?php echo $data['p_qty']; ?>">
        <button type="submit" name="update" class="btn btn-primary">อัปเดตข้อมูล</button>
        <a href="index.php" class="btn btn-secondary">กลับหน้าแรก</a>
    </form>
</body>
</html>