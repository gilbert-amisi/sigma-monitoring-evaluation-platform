<?php

include '../../models/database/connection.php';
include '../../models/library/library.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$title = $_POST['title'];
$type = $_POST['type'];
$date = date('Y-m-d');
$projectId = $_POST['projectId'];
$comment = $_POST['comment'];

$urlPiece = $_FILES['file']['tmp_name'];
$file = $_FILES['file']['name'];
$filedestination = '../files/'.$file;

if(isset($_FILES['file']['name']) && isset($title) && isset($type)) {
    $dbLibrary = new Library();
    move_uploaded_file($urlPiece,$filedestination);
    $dbLibrary->addLibrary($title, $type, $date, $file, $comment, $projectId);
}