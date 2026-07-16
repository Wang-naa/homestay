<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết phòng</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($room['room_name']); ?></h1>
    <p>Giá: <?php echo number_format($room['price']); ?> VNĐ/đêm</p>
    <p>Mô tả: <?php echo htmlspecialchars($room['description']); ?></p>
    
    <a href="index.php?controller=booking&action=create&room_id=<?php echo $room['room_id']; ?>">
        <button>Đặt phòng ngay</button>
    </a>
    <br><br>
    <a href="index.php">Quay lại trang chủ</a>
</body>
</html>