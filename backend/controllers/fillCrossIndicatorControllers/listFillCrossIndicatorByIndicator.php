<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$executions = array();
$indicatorId = $_GET['indicatorId'];

$data = MealConnection::connect()->query("SELECT fil.*, per.name, ind.`type`
                                            FROM fillcrossindicator fil LEFT JOIN assigncrossindicator ass ON fil.assigncrossindicator_id = ass.id
                                                                                    LEFT JOIN performer per ON ass.performer_id = per.id
                                                                                    LEFT JOIN crossindicator ind ON ass.crossindicator_id = ind.id
                                            WHERE ind.id = '{$indicatorId}'");
while ($res=$data->fetch()) {
    $executions=array_merge($executions, array(['value'=>$res['id'], 'Performer'=>$res['name'], 'Status'=>$res['status'], 'Achieved'=>$res['value'], 
                    'Type'=>$res['type'], 'Evidence'=>'http://192.168.55.72/backendsigmaa/controllers/files/'.$res['evidence'], 
                    'FileName'=>$res['evidence'], 'Comment'=>$res['comment'], 'Date'=>$res['date']]));
}
print(json_encode($executions));
