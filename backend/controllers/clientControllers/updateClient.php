<?php

include '../../models/database/connection.php';
include '../../models/client/client.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$website = $_POST['website'];
$urlPiece = $_FILES['logo']['tmp_name'];
$logo = $_FILES['logo']['name'];
$filedestination = '../files/'.$logo;
$clientId = $_POST['clientId'];

if (isset($logo) && isset($name)) {
    $dbClient = new Client();
    move_uploaded_file($urlPiece,$filedestination);
    $dbClient->updateClient($clientId, $name, $website, $logo);
} else {
    $dbClient = new Client();
    $dbClient->updateClientWithoutLogo($clientId, $name, $website);
}