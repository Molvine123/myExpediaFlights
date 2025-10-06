<?php
require_once '../db.php';

class CurrencyModel {
    private $db;

    function __construct() {
        $this->db = new db();
    }

    function getAll() {
        return $this->db->getJSON("CALL GetAllCurrencies()");
    }

    function getById($id) {
        return $this->db->getJSON("CALL GetCurrencyById($id)");
    }

    function insert($code, $name, $symbol) {
        return $this->db->getJSON("CALL InsertCurrency('$code', '$name', '$symbol')");
    }

    function update($id, $code, $name, $symbol) {
        return $this->db->getJSON("CALL UpdateCurrency($id, '$code', '$name', '$symbol')");
    }

    function delete($id) {
        return $this->db->getJSON("CALL DeleteCurrency($id)");
    }
}
?>
