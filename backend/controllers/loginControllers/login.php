<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$table = array();
$data = MealConnection::connect()->prepare("SELECT us.*, cl.id AS clientId, cl.logo
                                                FROM user us LEFT JOIN client cl ON us.client_id = cl.id
                                                                    LEFT JOIN subscription sub ON sub.client_id = cl.id
                                                WHERE us.email=? AND us.password=? AND us.status='active' AND sub.`status` = 'Active'");
$data->execute([$_GET['email'], sha1($_GET['password'])]);

if ($res=$data->fetch()) {
    $table = array_merge($table, array(['message'=>1, 'idUser'=>$res['id'], 'nomUser'=>$res['username'],
                            'catUser'=>$res['type'], 'email'=>$res['email'], 'telephone'=>$res['phone'], 
                            'photoPro'=>'http://192.168.55.72/backendsigmaa/controllers/files/'.$res['photo'],
                            'Logo'=>'http://192.168.55.72/backendsigmaa/controllers/files/'.$res['logo'], 
                            'Clientid'=>$res['clientId']]));
} else {
    $table = array_merge($table, array(['message'=>0]));
}
print(json_encode($table));