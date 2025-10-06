<?php
require_once '../db.php';

class FlightClassesModel {
    private $db;

    function __construct() {
        $this->db = new db();
    }

    function getAll() {
        return $this->db->getJSON("CALL GetAllFlightClasses()");
    }

    function getById($id) {
        return $this->db->getJSON("CALL GetFlightClassById($id)");
    }

    function insert($className, $description) {
        return $this->db->getJSON("CALL InsertFlightClass('$className', '$description')");
    }

    function update($id, $className, $description) {
        return $this->db->getJSON("CALL UpdateFlightClass($id, '$className', '$description')");
    }

    function delete($id) {
        return $this->db->getJSON("CALL DeleteFlightClass($id)");
    }
}
?>
