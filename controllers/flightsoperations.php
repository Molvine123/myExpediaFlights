<?php
require_once '../models/flightModel.php';
$model = new FlightModel();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        echo isset($_GET['id']) ? $model->getById($_GET['id']) : $model->getAll();
        break;
    case 'POST':
        $model->insert($_POST['flightid'], $_POST['airlineid'], $_POST['fromairportid'], $_POST['toairportid'], $_POST['departuretime'], $_POST['arrivaltime'], $_POST['price']);
        echo json_encode(["message" => "Flight inserted"]);
        break;
    case 'PUT':
        parse_str(file_get_contents("php://input"), $_PUT);
        $model->update($_PUT['flightid'], $_PUT['airlineid'], $_PUT['fromairportid'], $_PUT['toairportid'], $_PUT['departuretime'], $_PUT['arrivaltime'], $_PUT['price']);
        echo json_encode(["message" => "Flight updated"]);
        break;
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $model->delete($_DELETE['flightid']);
        echo json_encode(["message" => "Flight deleted"]);
        break;
}
?>
