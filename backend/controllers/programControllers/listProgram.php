<?php

include '../../models/database/connection.php';
include '../../models/program/program.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$programs = array();
$clientId = $_GET['clientId'];

$data = MealConnection::connect()->query("SELECT prog.*, DATEDIFF(end, start) AS duration, pm.name, pm.user_id
                                            FROM program prog LEFT JOIN programmanager pm ON prog.programManager_id = pm.id
                                            WHERE prog.client_id = '{$clientId}'");

while ($res = $data->fetch()) {
    $programs = array_merge($programs, array(['value'=>$res['id'], 'label'=>$res['code'], 'Title'=>$res['title'], 
                                'Description'=>$res['description'], 'Start'=>$res['start'], 'End'=>$res['end'], 
                                'Duration'=>$res['duration'], 'Donor'=>$res['donor'], 'Status'=>$res['status'],
                                'Manager'=>$res['name'], 'User'=>$res['user_id']]));
}

print(json_encode($programs));