<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$clientId = $_GET['clientId'];
$indicators = array();

$data = MealConnection::connect()->query("SELECT cros.*
                                            FROM crossindicator cros LEFT JOIN client cl ON cros.client_id = cl.id
                                            WHERE cl.id = '{$clientId}'");

while ($res = $data->fetch()) {
    $indicators = array_merge($indicators, array(['value'=>$res['id'], 'name'=>$res['name'], 'Baseline'=>$res['baseline'],
                    'Purpose'=>$res['purpose'], 'Type'=>$res['type'], 'Datasource'=>$res['datasource'], 
                    'Target'=>$res['target'], 'Status'=>$res['status']]));
}

print(json_encode($indicators));