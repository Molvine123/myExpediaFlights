<?php
require_once '../models/CurrencyModel.php';

$model = new CurrencyModel();

$action = $_GET['action'] ?? '';

switch($action) {
    case 'all':
        echo $model->getAll();
        break;
    case 'get':
        echo $model->getById($_GET['id']);
        break;
    case 'insert':
        echo $model->insert($_POST['code'], $_POST['name'], $_POST['symbol']);
        break;
    case 'update':
        echo $model->update($_POST['id'], $_POST['code'], $_POST['name'], $_POST['symbol']);
        break;
    case 'delete':
        echo $model->delete($_POST['id']);
        break;
    default:
        echo json_encode(["error"=>"Invalid action"]);
}
?>
