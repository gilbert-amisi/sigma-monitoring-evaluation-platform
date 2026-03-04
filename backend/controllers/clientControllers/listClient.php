<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$clients = array();

$data = MealConnection::connect()->query("SELECT u.*, cl.name AS nameclient, cl.website, cl.logo, cl.id AS clientId
                                            FROM user u LEFT JOIN client cl ON u.client_id = cl.id
                                            WHERE u.`type` = 'Meal Manager'");
while ($res = $data->fetch()) {
    $clients = array_merge($clients, array(['value'=>$res['clientId'], 'label'=>$res['nameclient'], 'Website'=>$res['website'],
                            'Username'=>$res['username'], 'Email'=>$res['email'], 'Type'=>$res['type'], 'Phone'=>$res['phone'],
                            'Logo'=>'http://192.168.55.72/backendsigmaa/controllers/files/'.$res['logo'], 'FileName'=>$res['logo'], 'ID'=>$res['id']]));
}
print(json_encode($clients));