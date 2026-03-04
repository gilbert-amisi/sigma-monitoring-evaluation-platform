<?php

include '../../models/database/connection.php';
include '../../models/crossIndicator/crossIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$baseline = $_POST['baseline'];
$type = $_POST['type'];
$purpose = $_POST['purpose'];
$target = $_POST['target'];
$datasource = $_POST['datasource'];
$indicatorId = $_POST['indicatorId'];

if (isset($name) && isset($target) && isset($indicatorId)) {
    $dbCrossIndicator = new CrossIndicator();
    $dbCrossIndicator->updateCrossIndicator($indicatorId, $name, $baseline, $purpose, $type, $datasource, $target);
}