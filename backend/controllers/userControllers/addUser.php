<?php

include '../../models/database/connection.php';
include '../../models/user/user.php';
include '../../models/projectManager/projectManager.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$type = $_POST['type'];
$userId = null;
$clientId = $_POST['clientId'];

if (isset($name) && isset($email) && isset($phone) && isset($type)) {
    $dbUser = new User();
    $dbUser->addUser($name, $email, $phone, $type, $clientId);
    if ($type == 'Project Manager') {
        $data = MealConnection::connect()->query("SELECT MAX(id) AS id FROM user");
        if ($res = $data->fetch()){
            $userId = $res['id'];
            $dbProjectManager = new ProjectManager();
            $dbProjectManager -> addProjectManger($name, $email, $phone, $userId);
        }
    }
}