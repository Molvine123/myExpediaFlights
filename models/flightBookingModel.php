<?php
require_once '../db.php';

class FlightBookingModel {
    private $db;

    function __construct() {
        $this->db = new db();
    }

    function getAll() {
        return $this->db->getJSON("CALL GetAllFlightBookings()");
    }

    function getById($id) {
        return $this->db->getJSON("CALL GetFlightBookingById($id)");
    }

    function insert($flightId, $passengerId, $bookingDate, $status) {
        return $this->db->getJSON("CALL InsertFlightBooking($flightId, $passengerId, '$bookingDate', '$status')");
    }

    function update($id, $flightId, $passengerId, $bookingDate, $status) {
        return $this->db->getJSON("CALL UpdateFlightBooking($id, $flightId, $passengerId, '$bookingDate', '$status')");
    }

    function delete($id) {
        return $this->db->getJSON("CALL DeleteFlightBooking($id)");
    }
}
?>
