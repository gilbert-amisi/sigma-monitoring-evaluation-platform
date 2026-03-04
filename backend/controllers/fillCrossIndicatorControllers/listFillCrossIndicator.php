<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$executions = array();
$assignId = $_GET['assignId'];

$data = MealConnection::connect()->query("SELECT fil.*
                                            FROM fillcrossindicator fil LEFT JOIN assigncrossindicator ass ON fil.assigncrossindicator_id = ass.id
                                            WHERE ass.id = '{$assignId}'");
while ($res=$data->fetch()) {
    $executions=array_merge($executions, array(['ID'=>$res['id'], 'Target'=>$res['value'], 'Date'=>$res['date'], 'Datasource'=>$res['datasource'], 
                    'Comment'=>$res['comment'], 'Evidence'=>'http://192.168.55.72/backendsigmaa/controllers/files/'.$res['evidence'], 
                    'FileName'=>$res['evidence'], 'Status'=>$res['status']]));
}
print(json_encode($executions));
