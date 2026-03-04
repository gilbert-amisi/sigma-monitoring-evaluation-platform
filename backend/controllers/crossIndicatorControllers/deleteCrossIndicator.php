<?php

include '../../models/database/connection.php';
include '../../models/crossIndicator/crossIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicatorId = $_GET['indicatorId'];

if (isset($indicatorId)) {
    $dbCrossIndicator = new CrossIndicator();
    $dbCrossIndicator->deleteCrossIndicator($indicatorId);
}