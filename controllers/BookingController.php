<?php
require_once __DIR__ . '/../models/BookingModel.php';

class BookingController {
    private $bookingModel;

    public function __construct($db) {
        $this->bookingModel = new BookingModel($db);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                ':room_id' => $_POST['room_id'],
                ':guest_name' => $_POST['guest_name'],
                ':guest_phone' => $_POST['guest_phone'],
                ':check_in' => $_POST['check_in'],
                ':check_out' => $_POST['check_out']
            ];
            $this->bookingModel->saveBooking($data);
            echo "Đặt phòng thành công!";
        } else {
            require_once __DIR__ . '/../views/client/booking_form.php';
        }
    }
}
?>