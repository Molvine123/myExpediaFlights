<?php
require_once '../models/FlightBookingModel.php';

$model = new FlightBookingModel();

$action = $_GET['action'] ?? '';

switch($action) {
    case 'all':
        echo $model->getAll();
        break;
    case 'get':
        echo $model->getById($_GET['id']);
        break;
    case 'insert':
        echo $model->insert($_POST['flightId'], $_POST['passengerId'], $_POST['bookingDate'], $_POST['status']);
        break;
    case 'update':
        echo $model->update($_POST['id'], $_POST['flightId'], $_POST['passengerId'], $_POST['bookingDate'], $_POST['status']);
        break;
    case 'delete':
        echo $model->delete($_POST['id']);
        break;
    default:
        echo json_encode(["error"=>"Invalid action"]);
}
?>
