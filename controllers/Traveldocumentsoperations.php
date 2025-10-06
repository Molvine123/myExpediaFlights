<?php
require_once '../models/TravelDocumentsModel.php';

$model = new TravelDocumentsModel();

$action = $_GET['action'] ?? '';

switch($action) {
    case 'all':
        echo $model->getAll();
        break;
    case 'get':
        echo $model->getById($_GET['id']);
        break;
    case 'insert':
        echo $model->insert($_POST['passengerId'], $_POST['docType'], $_POST['docNumber']);
        break;
    case 'update':
        echo $model->update($_POST['id'], $_POST['passengerId'], $_POST['docType'], $_POST['docNumber']);
        break;
    case 'delete':
        echo $model->delete($_POST['id']);
        break;
    default:
        echo json_encode(["error"=>"Invalid action"]);
}
?>
