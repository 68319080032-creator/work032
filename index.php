<?php 
include 'connect.php'; 
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>ระบบหลังบ้านร้าน IT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>รายการสินค้าในสต็อก</h2>
    <a href="add_product.php" class="btn btn-success mb-3">+ เพิ่มสินค้าใหม่</a>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ชื่อสินค้า</th>
                <th>ราคาต่อชิ้น</th>
                <th>จำนวนคงเหลือ</th>
                <th>ราคารวม</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { 
                // Special Logic: ตรวจสอบจำนวน < 5 เพื่อใส่สีแดง
                $bg_color = ($row['p_qty'] < 5) ? 'table-danger' : '';
                $total_price = $row['p_price'] * $row['p_qty'];
            ?>
            <tr class="<?php echo $bg_color; ?>">
                <td><?php echo $row['p_name']; ?></td>
                <td><?php echo number_format($row['p_price'], 2); ?></td>
                <td><?php echo $row['p_qty']; ?></td>
                <td><?php echo number_format($total_price, 2); ?></td>
                <td>
                    <a href="update_stock.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">ลดสต็อก (-1)</a>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">แก้ไข</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>