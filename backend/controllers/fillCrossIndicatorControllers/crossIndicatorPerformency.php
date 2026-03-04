<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$assignId = $_GET['assignId'];

$data = MealConnection::connect()->query("SELECT DATEDIFF(ass.end, ass.start) AS duration, DATEDIFF(CURRENT_DATE, ass.`start`) AS consumed, ass.id, 
                                                ass.target, SUM(fil.value) AS valuetarget
                                            FROM fillcrossindicator fil LEFT JOIN assigncrossindicator ass ON fil.assigncrossindicator_id = ass.id
                                            WHERE ass.id = '{$assignId}'
                                            GROUP BY ass.id");
while ($res = $data->fetch()) {
    $indicators = array_merge($indicators, array(['value'=>$res['id'], 'Target'=>$res['target'], 'Valuetarget'=>$res['valuetarget'],
    'Duration'=>$res['duration'], 'Timing'=>round($res['consumed']/$res['duration']*100, 2), 'Achievement'=>round($res['valuetarget']/$res['target']*100, 2) ]));
}
print(json_encode($indicators));