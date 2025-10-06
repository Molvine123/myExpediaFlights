<?php
require_once '../db.php';

class BookingClassModel {
    private $db;

    function __construct() {
        $this->db = new db();
    }

    function getAll() {
        return $this->db->getJSON("CALL GetAllBookingClasses()");
    }

    function getById($id) {
        return $this->db->getJSON("CALL GetBookingClassById($id)");
    }

    function insert($name) {
        return $this->db->getJSON("CALL InsertBookingClass('$name')");
    }

    function update($id, $name) {
        return $this->db->getJSON("CALL UpdateBookingClass($id, '$name')");
    }

    function delete($id) {
        return $this->db->getJSON("CALL DeleteBookingClass($id)");
    }
}
?>
