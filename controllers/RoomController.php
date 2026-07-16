<?php
require_once __DIR__ . '/../models/RoomModel.php';

class RoomController {
    private $roomModel;

    public function __construct($db) {
        $this->roomModel = new RoomModel($db);
    }

    // Hiển thị danh sách tất cả các phòng
    public function index() {
        $rooms = $this->roomModel->getAllRooms();
        require_once __DIR__ . '/../views/client/home.php';
    }
}
?>