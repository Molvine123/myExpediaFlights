<?php
require_once '../models/cityModel.php';
$model = new CityModel();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        echo isset($_GET['id']) ? $model->getById($_GET['id']) : $model->getAll();
        break;
    case 'POST':
        $model->insert($_POST['cityid'], $_POST['cityname'], $_POST['countryid']);
        echo json_encode(["message" => "City inserted"]);
        break;
    case 'PUT':
        parse_str(file_get_contents("php://input"), $_PUT);
        $model->update($_PUT['cityid'], $_PUT['cityname'], $_PUT['countryid']);
        echo json_encode(["message" => "City updated"]);
        break;
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $model->delete($_DELETE['cityid']);
        echo json_encode(["message" => "City deleted"]);
        break;
}
?>
