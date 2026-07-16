<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt phòng</title>
</head>
<body>
    <h2>Form Đặt Phòng</h2>
    <form action="index.php?controller=booking&action=create" method="POST">
        <input type="hidden" name="room_id" value="<?php echo isset($_GET['room_id']) ? htmlspecialchars($_GET['room_id']) : ''; ?>">
        
        Họ tên: <input type="text" name="guest_name" required><br><br>
        Số ĐT: <input type="text" name="guest_phone" required><br><br>
        Ngày nhận: <input type="date" name="check_in" required><br><br>
        Ngày trả: <input type="date" name="check_out" required><br><br>
        
        <button type="submit">Gửi yêu cầu</button>
    </form>
    <br>
    <a href="index.php">Quay lại trang chủ</a>
</body>
</html>