<?php
require_once '../db.php';

class PassengerModel {
    private $db;
    public function __construct() { $this->db = new db(); }

    public function getAll() { return $this->db->getJSON("CALL GetAllPassengers()"); }
    public function getById($id) { return $this->db->getJSON("CALL GetPassengerByID($id)"); }
    public function insert($id, $name, $email, $phone) { 
        return $this->db->getdata("CALL InsertPassenger($id, '$name', '$email', '$phone')"); 
    }
    public function update($id, $name, $email, $phone) { 
        return $this->db->getdata("CALL UpdatePassenger($id, '$name', '$email', '$phone')"); 
    }
    public function delete($id) { return $this->db->getdata("CALL DeletePassenger($id)"); }
}
?>
