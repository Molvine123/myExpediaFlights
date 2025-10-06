<?php
require_once '../models/airportModel.php';
$model = new AirportModel();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        echo isset($_GET['id']) ? $model->getById($_GET['id']) : $model->getAll();
        break;
    case 'POST':
        $model->insert($_POST['airportid'], $_POST['airportname'], $_POST['cityid'], $_POST['countryid']);
        echo json_encode(["message" => "Airport inserted"]);
        break;
    case 'PUT':
        parse_str(file_get_contents("php://input"), $_PUT);
        $model->update($_PUT['airportid'], $_PUT['airportname'], $_PUT['cityid'], $_PUT['countryid']);
        echo json_encode(["message" => "Airport updated"]);
        break;
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $model->delete($_DELETE['airportid']);
        echo json_encode(["message" => "Airport deleted"]);
        break;
}
?>
