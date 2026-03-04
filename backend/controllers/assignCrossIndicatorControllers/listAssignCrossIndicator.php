<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicatorId = $_GET['indicatorId'];
$assignIndicators = array();

$data = MealConnection::connect()->query("SELECT ass.*, proj.code, proj.title, per.name, per.user_id
                                            FROM assigncrossindicator ass LEFT JOIN crossindicator cros ON ass.crossindicator_id = cros.id
                                                                                        LEFT JOIN project proj ON ass.project_id = proj.id
                                                                                        LEFT JOIN performer per ON ass.performer_id = per.id
                                            WHERE cros.id = '{$indicatorId}'");

while ($res = $data->fetch()) {
    $assignIndicators = array_merge($assignIndicators, array(['value'=>$res['id'], 'Start'=>$res['start'], 'End'=>$res['end'],
                    'Instruction'=>$res['instruction'], 'Target'=>$res['target'], 'Project'=>$res['code'].' ('.$res['title'].')', 
                    'Performer'=>$res['name'], 'User'=>$res['user_id']]));
}

print(json_encode($assignIndicators));