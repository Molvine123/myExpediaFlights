<?php
require_once '../models/airlineModel.php';

$airlineModel = new AirlineModel();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        echo $airlineModel->getAirlineById($_GET['id']);
    } else {
        echo $airlineModel->getAllAirlines();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['airlineid'];
    $name = $_POST['airlinename'];
    $logo = $_POST['airlinelogo'];
    $airlineModel->insertAirline($id, $name, $logo);
    echo json_encode(["message" => "Airline inserted successfully"]);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents("php://input"), $_PUT);
    $id = $_PUT['airlineid'];
    $name = $_PUT['airlinename'];
    $logo = $_PUT['airlinelogo'];
    $airlineModel->updateAirline($id, $name, $logo);
    echo json_encode(["message" => "Airline updated successfully"]);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents("php://input"), $_DELETE);
    $id = $_DELETE['airlineid'];
    $airlineModel->deleteAirline($id);
    echo json_encode(["message" => "Airline deleted successfully"]);
}
?>
