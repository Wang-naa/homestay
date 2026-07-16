<?php
class RoomModel {
    private $conn;
    private $table_name = "room";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy tất cả phòng để hiển thị trang chủ
    public function getAllRooms() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY room_id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin chi tiết một phòng
    public function getRoomById($room_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE room_id = :room_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>