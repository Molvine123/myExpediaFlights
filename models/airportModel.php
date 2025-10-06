<?php
require_once '../db.php';

class AirportModel {
    private $db;
    public function __construct() { $this->db = new db(); }

    public function getAll() { return $this->db->getJSON("CALL GetAllAirports()"); }
    public function getById($id) { return $this->db->getJSON("CALL GetAirportByID($id)"); }
    public function insert($id, $name, $cityId, $countryId) { 
        return $this->db->getdata("CALL InsertAirport($id, '$name', $cityId, $countryId)"); 
    }
    public function update($id, $name, $cityId, $countryId) { 
        return $this->db->getdata("CALL UpdateAirport($id, '$name', $cityId, $countryId)"); 
    }
    public function delete($id) { return $this->db->getdata("CALL DeleteAirport($id)"); }
}
?>
