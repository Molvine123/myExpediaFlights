<?php
require_once '../db.php';

class PaymentMethodModel {
    private $db;

    function __construct() {
        $this->db = new db();
    }

    function getAll() {
        return $this->db->getJSON("CALL GetAllPaymentMethods()");
    }

    function getById($id) {
        return $this->db->getJSON("CALL GetPaymentMethodById($id)");
    }

    function insert($name) {
        return $this->db->getJSON("CALL InsertPaymentMethod('$name')");
    }

    function update($id, $name) {
        return $this->db->getJSON("CALL UpdatePaymentMethod($id, '$name')");
    }

    function delete($id) {
        return $this->db->getJSON("CALL DeletePaymentMethod($id)");
    }
}
?>
