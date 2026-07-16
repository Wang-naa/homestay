<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách phòng</title>
</head>
<body>
    <h1>Danh sách các phòng hiện có</h1>
    <ul>
        <?php foreach ($rooms as $room): ?>
            <li><?php echo $room['room_name']; ?> - <?php echo $room['price']; ?> VNĐ</li>
        <?php endforeach; ?>
    </ul>
</body>
</html>