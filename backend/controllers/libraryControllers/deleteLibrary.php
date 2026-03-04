<?php

include '../../models/database/connection.php';
include '../../models/library/library.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$libraryId = $_GET['libraryId'];

if(isset($libraryId)) {
    $dbLibrary = new Library();
    $dbLibrary->deleteLibrary($libraryId);
}