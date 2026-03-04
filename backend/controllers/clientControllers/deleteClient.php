<?php

include '../../models/database/connection.php';
include '../../models/client/client.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$clientId = $_GET['clientId'];

if (isset($clientId)) {
    $dbClient = new Client();
    $dbClient->deleteClient($clientId);
}