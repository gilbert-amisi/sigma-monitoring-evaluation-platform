<?php

include '../../models/database/connection.php';
include '../../models/fillCrossIndicator/fillCrossIndicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$urlPiece = $_FILES['evidence']['tmp_name'];
$evidence = $_FILES['evidence']['name'];
$filedestination = '../files/'.$evidence;

$value = $_POST['value'];
$datasource = $_POST['datasource'];
$fillCrossId = $_POST['fillCrossId'];
$date = date('Y-m-d');
$comment = $_POST['comment'];

if (isset($_FILES['evidence']['name']) && isset($value)) {
    $dbFill = new FillCrossIndicator();
    move_uploaded_file($urlPiece,$filedestination);
    $dbFill->updateFillCross($fillCrossId, $value, $datasource, $date, $evidence, $comment);
} else {
    $dbFill = new FillCrossIndicator();
    $dbFill->updateFillCrossWithoutEvidence($fillCrossId, $value, $datasource, $date, $comment);
}