<?php

include '../../models/database/connection.php';
include '../../models/assignCrossIndicator/assignCrossIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicatorId = $_POST['indicatorId'];
$performerId = $_POST['performerId'];
$projectId = $_POST['projectId'];
$start = $_POST['start'];
$end = $_POST['end'];
$target = $_POST['target'];
$instruction = $_POST['instruction'];
$assignCrossId = $_POST['assignId'];

if(isset($indicatorId) && isset($performerId) && isset($performerId) && isset($assignCrossId)){
    $dbAssignCross = new AssignCrossIndicator();
    $dbAssignCross->updateAssignCross($assignCrossId, $performerId, $projectId, $start, $end, $instruction, $target);
}