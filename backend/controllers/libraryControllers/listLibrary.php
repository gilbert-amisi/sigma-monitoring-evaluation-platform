<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$libraries = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT lib.*
FROM library lib LEFT JOIN project proj ON lib.project_id = proj.id
WHERE proj.id = '{$projectId}'");
while ($res = $data->fetch()) {
    $libraries = array_merge($libraries, array(['value'=>$res['id'], 'name'=>$res['title'],
            'Type'=>$res['type'], 'File'=>'http://192.168.55.72/backendsigmaa/controllers/files/'.$res['file'], 
            'FileName'=>$res['file'], 'Comment'=>$res['comment'], 'Date'=>$res['date']]));
}
print(json_encode($libraries));