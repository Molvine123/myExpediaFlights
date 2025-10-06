<?php
require_once '../db.php';

class TravelDocumentsModel {
    private $db;

    function __construct() {
        $this->db = new db();
    }

    function getAll() {
        return $this->db->getJSON("CALL GetAllTravelDocuments()");
    }

    function getById($id) {
        return $this->db->getJSON("CALL GetTravelDocumentById($id)");
    }

    function insert($passengerId, $docType, $docNumber) {
        return $this->db->getJSON("CALL InsertTravelDocument($passengerId, '$docType', '$docNumber')");
    }

    function update($id, $passengerId, $docType, $docNumber) {
        return $this->db->getJSON("CALL UpdateTravelDocument($id, $passengerId, '$docType', '$docNumber')");
    }

    function delete($id) {
        return $this->db->getJSON("CALL DeleteTravelDocument($id)");
    }
}
?>
