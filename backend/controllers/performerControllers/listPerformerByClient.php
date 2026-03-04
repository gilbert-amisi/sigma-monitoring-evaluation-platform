<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$clientId = $_GET['clientId'];
$performer = array();

$data = MealConnection::connect()->query("SELECT per.id, per.name
                                            FROM performer per LEFT JOIN user us ON per.user_id = us.id
                                                                        LEFT JOIN client cl ON us.client_id = cl.id
                                            WHERE cl.id = '{$clientId}'");

while ($res = $data->fetch()) {
    $performer = array_merge($performer, array(['value'=>$res['id'], 'label'=>$res['name']]));
}

print(json_encode($performer));