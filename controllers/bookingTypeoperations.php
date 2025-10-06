<?php
require_once '../models/bookingModel.php';
$model = new BookingModel();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        echo isset($_GET['id']) ? $model->getById($_GET['id']) : $model->getAll();
        break;
    case 'POST':
        $model->insert($_POST['bookingid'], $_POST['flightid'], $_POST['passengerid'], $_POST['bookingdate'], $_POST['status']);
        echo json_encode(["message" => "Booking inserted"]);
        break;
    case 'PUT':
        parse_str(file_get_contents("php://input"), $_PUT);
        $model->update($_PUT['bookingid'], $_PUT['flightid'], $_PUT['passengerid'], $_PUT['bookingdate'], $_PUT['status']);
        echo json_encode(["message" => "Booking updated"]);
        break;
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $model->delete($_DELETE['bookingid']);
        echo json_encode(["message" => "Booking deleted"]);
        break;
}
?>
