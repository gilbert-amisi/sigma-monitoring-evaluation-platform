<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$subscriptions = array();

$data = MealConnection::connect()->query("SELECT sub.*, ROUND(DATEDIFF(sub.`end`, sub.`start`)/360, 2) AS duration, cl.name
                                            FROM subscription sub LEFT JOIN client cl ON sub.client_id = cl.id");
while ($res = $data->fetch()) {
    $subscriptions = array_merge($subscriptions, array(['value'=>$res['id'], 'Client'=>$res['name'], 'Start'=>$res['start'], 'End'=>$res['end'],
                            'Duration'=>$res['duration'], 'Maxnumber'=>$res['maxnumber'], 'Status'=>$res['status'], 'Level'=>$res['level']]));
}
print(json_encode($subscriptions));