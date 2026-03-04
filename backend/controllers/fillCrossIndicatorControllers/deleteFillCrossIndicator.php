<?php

include '../../models/database/connection.php';
include '../../models/fillCrossIndicator/fillCrossIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$fillCrossId = $_GET['fillCrossId'];

if (isset($fillCrossId)) {
    $dbFill = new FillCrossIndicator();
    $dbFill->deleteFillCross($fillCrossId);
}