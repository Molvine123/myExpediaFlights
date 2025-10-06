<?php
require_once '../models/FlightClassesModel.php';

$model = new FlightClassesModel();

$action = $_GET['action'] ?? '';

switch($action) {
    case 'all':
        echo $model->getAll();
        break;
    case 'get':
        echo $model->getById($_GET['id']);
        break;
    case 'insert':
        echo $model->insert($_POST['className'], $_POST['description']);
        break;
    case 'update':
        echo $model->update($_POST['id'], $_POST['className'], $_POST['description']);
        break;
    case 'delete':
        echo $model->delete($_POST['id']);
        break;
    default:
        echo json_encode(["error"=>"Invalid action"]);
}
?>
