<?php
require_once 'config/database.php';
require_once 'controllers/RoomController.php';
require_once 'controllers/BookingController.php'; // 1. Nhớ thêm dòng này

$database = new Database();
$db = $database->getConnection();

$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'room';

if ($controllerName === 'room') {
    $controller = new RoomController($db);
    $controller->handleRequest();
} 
// 2. THÊM ĐOẠN ELSEIF NÀY VÀO:
elseif ($controllerName === 'booking') {
    $controller = new BookingController($db);
    $controller->create();
}
else {
    echo "<h1>Lỗi 404 - Controller không tồn tại.</h1>";
}
?>