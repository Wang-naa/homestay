<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống Homestay</title>
    <style>
        .menu { background: #f4f4f4; padding: 15px; margin-bottom: 20px; }
        .room-item { border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
  <nav class="menu">
    <a href="index.php?controller=room">🏠 Trang chủ (Danh sách phòng)</a>
</nav>

    <h1>Chào mừng đến với Homestay của chúng mình</h1>
    
    <?php foreach ($rooms as $room): ?>
        <div class="room-item">
            <h3><?php echo htmlspecialchars($room['room_name']); ?></h3>
            <p>Giá: <?php echo number_format($room['price']); ?> VNĐ</p>
            <a href="index.php?controller=room&action=detail&id=<?php echo $room['room_id']; ?>">Xem chi tiết</a>
        </div>
    <?php endforeach; ?>
</body>
</html>