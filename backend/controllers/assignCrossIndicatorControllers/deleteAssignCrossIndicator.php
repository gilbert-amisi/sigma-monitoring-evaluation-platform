<?php

include '../../models/database/connection.php';
include '../../models/assignCrossIndicator/assignCrossIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$assignCrossId = $_GET['assignId'];

if(isset($assignCrossId)){
    $dbAssignCross = new AssignCrossIndicator();
    $dbAssignCross->deleteAssignCross($assignCrossId);
}