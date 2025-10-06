<?php
require_once '../db.php';

class FlightModel {
    private $db;
    public function __construct() { $this->db = new db(); }

    public function getAll() { return $this->db->getJSON("CALL GetAllFlights()"); }
    public function getById($id) { return $this->db->getJSON("CALL GetFlightByID($id)"); }
    public function insert($id, $airlineId, $fromAirport, $toAirport, $departure, $arrival, $price) { 
        return $this->db->getdata("CALL InsertFlight($id, $airlineId, $fromAirport, $toAirport, '$departure', '$arrival', $price)"); 
    }
    public function update($id, $airlineId, $fromAirport, $toAirport, $departure, $arrival, $price) { 
        return $this->db->getdata("CALL UpdateFlight($id, $airlineId, $fromAirport, $toAirport, '$departure', '$arrival', $price)"); 
    }
    public function delete($id) { return $this->db->getdata("CALL DeleteFlight($id)"); }
}
?>
