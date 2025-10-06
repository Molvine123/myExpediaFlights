<?php
require_once '../db.php';

class BookingModel {
    private $db;
    public function __construct() { $this->db = new db(); }

    public function getAll() { return $this->db->getJSON("CALL GetAllBookings()"); }
    public function getById($id) { return $this->db->getJSON("CALL GetBookingByID($id)"); }
    public function insert($id, $flightId, $passengerId, $date, $status) { 
        return $this->db->getdata("CALL InsertBooking($id, $flightId, $passengerId, '$date', '$status')"); 
    }
    public function update($id, $flightId, $passengerId, $date, $status) { 
        return $this->db->getdata("CALL UpdateBooking($id, $flightId, $passengerId, '$date', '$status')"); 
    }
    public function delete($id) { return $this->db->getdata("CALL DeleteBooking($id)"); }
}
?>
