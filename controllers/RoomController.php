<?php
require_once __DIR__ . '/../models/RoomModel.php';

class RoomController {
    private $roomModel;

    public function __construct($db) {
        $this->roomModel = new RoomModel($db);
    }

    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';

        if ($action == 'detail' && isset($_GET['id'])) {
            $this->detail($_GET['id']);
        } else {
            $this->index();
        }
    }

    public function index() {
        $rooms = $this->roomModel->getAllRooms();
        require_once __DIR__ . '/../views/client/home.php';
    }

    public function detail($id) {
        $room = $this->roomModel->getRoomById($id);
        if ($room) {
            require_once __DIR__ . '/../views/client/room_detail.php';
        } else {
            echo "Phòng không tồn tại!";
        }
    }
}
?>