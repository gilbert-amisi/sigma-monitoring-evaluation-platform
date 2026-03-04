<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$managers = array();
$clientId = $_GET['clientId'];

$data = MealConnection::connect()->query("SELECT pm.*
                                            FROM programmanager pm LEFT JOIN user u ON pm.user_id = u.id
                                            WHERE u.client_id = '{$clientId}'");

while ($res = $data->fetch()) {
    $managers = array_merge($managers, array(['value'=>$res['id'], 'label'=>$res['name']]));
}

print(json_encode($managers));