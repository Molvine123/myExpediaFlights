<?php
require_once '../models/passengerModel.php';
$model = new PassengerModel();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        echo isset($_GET['id']) ? $model->getById($_GET['id']) : $model->getAll();
        break;
    case 'POST':
        $model->insert($_POST['passengerid'], $_POST['passengername'], $_POST['email'], $_POST['phone']);
        echo json_encode(["message" => "Passenger inserted"]);
        break;
    case 'PUT':
        parse_str(file_get_contents("php://input"), $_PUT);
        $model->update($_PUT['passengerid'], $_PUT['passengername'], $_PUT['email'], $_PUT['phone']);
        echo json_encode(["message" => "Passenger updated"]);
        break;
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $model->delete($_DELETE['passengerid']);
        echo json_encode(["message" => "Passenger deleted"]);
        break;
}
?>
