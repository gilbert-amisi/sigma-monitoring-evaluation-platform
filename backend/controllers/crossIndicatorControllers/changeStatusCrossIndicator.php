<?php

include '../../models/database/connection.php';
include '../../models/crossIndicator/crossIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$status = $_GET['status'];
$indicatorId = $_GET['indicatorId'];

if (isset($status) && isset($indicatorId)) {
    $dbCrossIndicator = new CrossIndicator();
    $dbCrossIndicator->statusCrossIndicator($indicatorId, $status);
}