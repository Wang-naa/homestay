<?php
class BookingModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function saveBooking($data) {
        $query = "INSERT INTO booking (room_id, guest_name, guest_phone, check_in_date, check_out_date) 
                  VALUES (:room_id, :guest_name, :guest_phone, :check_in, :check_out)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }
}
?>