<?php
require_once '../models/countryModel.php';
$model = new CountryModel();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        echo isset($_GET['id']) ? $model->getById($_GET['id']) : $model->getAll();
        break;
    case 'POST':
        $model->insert($_POST['countryid'], $_POST['countryname'], $_POST['countrycode']);
        echo json_encode(["message" => "Country inserted"]);
        break;
    case 'PUT':
        parse_str(file_get_contents("php://input"), $_PUT);
        $model->update($_PUT['countryid'], $_PUT['countryname'], $_PUT['countrycode']);
        echo json_encode(["message" => "Country updated"]);
        break;
    case 'DELETE':
        parse_str(file_get_contents("php://input"), $_DELETE);
        $model->delete($_DELETE['countryid']);
        echo json_encode(["message" => "Country deleted"]);
        break;
}
?>
