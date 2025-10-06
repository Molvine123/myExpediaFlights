<?php
require_once __DIR__ . '/../db.php';


class CountryModel {
    private $db;
    public function __construct() { $this->db = new db(); }

    public function getAll() { return $this->db->getJSON("CALL GetAllCountries()"); }
    public function getById($id) { return $this->db->getJSON("CALL GetCountryByID($id)"); }
    public function insert($id, $name, $code) { 
        return $this->db->getdata("CALL InsertCountry($id, '$name', '$code')"); 
    }
    public function update($id, $name, $code) { 
        return $this->db->getdata("CALL UpdateCountry($id, '$name', '$code')"); 
    }
    public function delete($id) { return $this->db->getdata("CALL DeleteCountry($id)"); }
}
?>
