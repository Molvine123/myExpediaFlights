<?php
require_once '../db.php';

class FlightBookingClassesModel {
    private $db;

    function __construct() {
        $this->db = new db();
    }

    function getAll() {
        return $this->db->getJSON("CALL GetAllFlightBookingClasses()");
    }

    function getById($id) {
        return $this->db->getJSON("CALL GetFlightBookingClassById($id)");
    }

    function insert($flightId, $bookingClassId, $seats, $price) {
        return $this->db->getJSON("CALL InsertFlightBookingClass($flightId, $bookingClassId, $seats, $price)");
    }

    function update($id, $flightId, $bookingClassId, $seats, $price) {
        return $this->db->getJSON("CALL UpdateFlightBookingClass($id, $flightId, $bookingClassId, $seats, $price)");
    }

    function delete($id) {
        return $this->db->getJSON("CALL DeleteFlightBookingClass($id)");
    }
}
?>
