<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$users = array();

$data = MealConnection::connect()->query("SELECT * FROM user ORDER BY username");

while($res=$data->fetch()){
    $users = array_merge($users, array(['value'=>$res['id'], 'label' =>$res['username'], 
                    'Telephone' =>$res['phone'], 'Type' =>$res['type'], 'Status' =>$res['status'], 
                    'Email'=>$res['email'], 'Clientid'=>$res['client_id']]));
}
print(json_encode($users));
