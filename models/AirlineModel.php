<?php
require_once '../db.php';   // include your db class

class AirlineModel {
    private $db;

    public function __construct() {
        $this->db = new db();
    }

    public function getAllAirlines() {
        $sql = "CALL GetAllAirlines()";
        return $this->db->getJSON($sql);
    }

    public function getAirlineById($id) {
        $sql = "CALL GetAirlineByID($id)";
        return $this->db->getJSON($sql);
    }

    public function insertAirline($id, $name, $logo) {
        $sql = "CALL InsertAirline($id, '$name', '$logo')";
        return $this->db->getdata($sql);
    }

    public function updateAirline($id, $name, $logo) {
        $sql = "CALL UpdateAirline($id, '$name', '$logo')";
        return $this->db->getdata($sql);
    }

    public function deleteAirline($id) {
        $sql = "CALL DeleteAirline($id)";
        return $this->db->getdata($sql);
    }
}
?>
